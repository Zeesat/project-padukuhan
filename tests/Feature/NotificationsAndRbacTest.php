<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\BroadcastPengumumanJob;
use App\Models\User;
use App\Notifications\AdminAccountProvisionedNotification;
use App\Notifications\CommunityAnnouncementNotification;
use App\Notifications\UserRoleUpdatedNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationsAndRbacTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_last_administrator_cannot_be_demoted_or_deleted(): void
    {
        $onlyAdmin = User::factory()->admin()->create();
        $secondAdmin = User::factory()->admin()->create();

        // Can delete second admin while >1 admins exist
        $this->actingAs($onlyAdmin)
            ->delete(route('users.destroy', $secondAdmin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        // Cannot demote the last remaining administrator
        $this->actingAs($onlyAdmin)
            ->put(route('users.update', $onlyAdmin), [
                'name' => $onlyAdmin->name,
                'email' => $onlyAdmin->email,
                'level' => 'user',
            ])
            ->assertSessionHasErrors('level');

        $this->assertTrue($onlyAdmin->fresh()->isAdmin());
    }

    public function test_admin_created_passwordless_user_receives_setup_link_and_role_change_notifies_user(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Warga Undangan',
            'email' => 'undangan@padukuhan.id',
            'level' => 'user',
        ])->assertRedirect(route('users.index'));

        $invited = User::query()->where('email', 'undangan@padukuhan.id')->sole();
        $this->assertNull($invited->getRawOriginal('password'));

        Notification::assertSentTo($invited, AdminAccountProvisionedNotification::class, function (AdminAccountProvisionedNotification $n) use ($invited): bool {
            $html = (string) $n->toMail($invited)->render();

            return $n->queue === 'default' && str_contains($html, 'Atur Kata Sandi Akun');
        });

        $this->actingAs($admin)->put(route('users.update', $invited), [
            'name' => 'Warga Undangan',
            'email' => 'undangan@padukuhan.id',
            'level' => 'admin',
        ])->assertRedirect(route('users.index'));

        Notification::assertSentTo($invited, UserRoleUpdatedNotification::class);
    }

    public function test_notification_mark_read_blocks_open_redirects_and_other_users_notifications(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $maliciousId = Str::uuid()->toString();
        DatabaseNotification::query()->create([
            'id' => $maliciousId,
            'type' => CommunityAnnouncementNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $owner->id,
            'data' => [
                'title' => 'Tautan Eksternal',
                'message' => 'Uji proteksi open redirect',
                'action_url' => 'https://evil.example.com/phish',
            ],
        ]);

        $protocolRelativeId = Str::uuid()->toString();
        DatabaseNotification::query()->create([
            'id' => $protocolRelativeId,
            'type' => CommunityAnnouncementNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $owner->id,
            'data' => [
                'title' => 'Tautan Protocol Relative',
                'message' => 'Uji proteksi //',
                'action_url' => '//evil.example.com',
            ],
        ]);

        // Another user cannot mark owner's notification read
        $this->actingAs($other)
            ->patch(route('notifications.read', $maliciousId))
            ->assertNotFound();

        // Owner marking malicious URL falls back safely to /notifications
        $this->actingAs($owner)
            ->patch(route('notifications.read', $maliciousId))
            ->assertRedirect('/notifications');

        $this->actingAs($owner)
            ->patch(route('notifications.read', $protocolRelativeId))
            ->assertRedirect('/notifications');

        $this->assertSame(0, $owner->fresh()->unreadNotifications()->count());
    }

    public function test_community_broadcast_and_kegiatan_creation_queue_on_broadcasts_and_respect_preferences(): void
    {
        Queue::fake();

        $admin = User::factory()->admin()->create();
        $wargaOptIn = User::factory()->create(['notify_community_email' => true]);
        $wargaOptOut = User::factory()->create(['notify_community_email' => false]);

        $this->actingAs($admin)->post(route('admin.broadcasts.store'), [
            'title' => 'Kerja Bakti Minggu Ini',
            'message' => 'Dimohon kehadiran seluruh warga pukul 07.00 WIB.',
            'action_url' => '/kegiatan',
        ])->assertRedirect(route('admin.padukuhan.edit'))
            ->assertSessionHas('success');

        Queue::assertPushedOn('broadcasts', BroadcastPengumumanJob::class);

        // Execute the job directly with Notification::fake to verify chunked delivery + email preferences
        Notification::fake();
        $job = new BroadcastPengumumanJob('Kerja Bakti Minggu Ini', 'Hadir pukul 07.00 WIB.', '/kegiatan');
        $job->handle();

        Notification::assertSentTo($wargaOptIn, CommunityAnnouncementNotification::class, fn ($n): bool => in_array('mail', $n->via($wargaOptIn), true));
        Notification::assertSentTo($wargaOptOut, CommunityAnnouncementNotification::class, fn ($n): bool => $n->via($wargaOptOut) === ['database']);

        // Creating a Kegiatan also queues a broadcast job on 'broadcasts'
        Queue::fake();
        $this->actingAs($admin)->post(route('kegiatan.store'), [
            'nama_kegiatan' => 'Posyandu Balita',
            'deskripsi' => 'Pemeriksaan rutin balita.',
            'lokasi' => 'Balai Padukuhan',
            'penyelenggara' => 'PKK',
            'jenis_kegiatan' => 'Kesehatan & Posyandu',
        ])->assertRedirect(route('kegiatan.index'));

        Queue::assertPushedOn('broadcasts', BroadcastPengumumanJob::class, fn (BroadcastPengumumanJob $j): bool => $j->kegiatanId !== null);
    }

    public function test_sso_only_user_can_set_first_password_in_profile_while_regular_user_must_supply_current_password(): void
    {
        $ssoUser = User::factory()->create(['password' => null, 'google_id' => 'g-profile-1']);

        $this->actingAs($ssoUser)->put(route('profile.password.update'), [
            'password' => 'SandiBaruAman123',
            'password_confirmation' => 'SandiBaruAman123',
        ])->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('SandiBaruAman123', (string) $ssoUser->fresh()->password));

        // Now that user has a local password, current_password is required
        $this->actingAs($ssoUser->fresh())->put(route('profile.password.update'), [
            'password' => 'SandiBaruLagi123',
            'password_confirmation' => 'SandiBaruLagi123',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_user_can_update_notification_preferences_and_admin_can_access_operational_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('notifications.preferences.update'), [
            'notify_login_email' => '0',
            'notify_report_email' => '1',
            'notify_survey_email' => '0',
            'notify_community_email' => '1',
        ])->assertRedirect();

        $fresh = $admin->fresh();
        $this->assertFalse($fresh->notify_login_email);
        $this->assertTrue($fresh->notify_report_email);
        $this->assertFalse($fresh->notify_survey_email);
        $this->assertTrue($fresh->notify_community_email);

        $this->actingAs($admin)->get(route('admin.overview'))->assertOk()->assertSee('Ringkasan Operasional');
        $this->actingAs($admin)->get(route('admin.warta.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kegiatan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.padukuhan.edit'))->assertOk();
        $this->actingAs($admin)->get(route('notifications.index'))->assertOk();
        $this->actingAs($admin)->get(route('resident.content'))->assertOk();
        $this->actingAs($admin)->get(route('profile.edit'))->assertOk();
    }
}
