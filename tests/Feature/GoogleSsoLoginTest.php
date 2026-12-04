<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\LoginDetectedNotification;
use App\Notifications\UserBaruNotification;
use App\Notifications\WelcomeWargaNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleSsoLoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function fakeGoogleUser(array $attributes = []): SocialiteUser
    {
        $verified = $attributes['email_verified'] ?? true;
        unset($attributes['email_verified']);

        $defaults = [
            'id' => 'google-987654321',
            'name' => 'Warga Google Baru',
            'email' => 'wargagoogle@gmail.com',
            'avatar' => 'https://lh3.googleusercontent.com/a/default-user',
        ];

        $merged = array_merge($defaults, $attributes);

        return (new SocialiteUser)
            ->setRaw(array_merge($merged, ['email_verified' => $verified]))
            ->map($merged);
    }

    public function test_google_redirect_sends_user_to_provider(): void
    {
        Socialite::fake('google');

        $this->get(route('google.redirect'))->assertRedirect();
    }

    public function test_new_google_user_with_verified_email_is_created_and_suppresses_duplicate_login_alert(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create(['email' => 'admin@padukuhan.id']);

        Socialite::fake('google', $this->fakeGoogleUser());

        $this->get(route('google.callback'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('success', 'Selamat datang, Warga Google Baru!');

        $user = User::query()->where('email', 'wargagoogle@gmail.com')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-987654321', $user->google_id);
        $this->assertNull($user->getRawOriginal('password'));
        $this->assertSame('user', $user->level);
        $this->assertNotNull($user->email_verified_at);

        Notification::assertSentTo($user, WelcomeWargaNotification::class);
        Notification::assertNotSentTo($user, LoginDetectedNotification::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
    }

    public function test_unverified_google_email_is_rejected_and_cannot_hijack_existing_account(): void
    {
        Notification::fake();

        $existingAdmin = User::factory()->admin()->create([
            'email' => 'admin@padukuhan.id',
            'google_id' => null,
        ]);

        Socialite::fake('google', $this->fakeGoogleUser([
            'id' => 'attacker-google-id',
            'email' => 'admin@padukuhan.id',
            'email_verified' => false,
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertNull($existingAdmin->fresh()->google_id);
        Notification::assertNothingSent();
    }

    public function test_existing_admin_linking_google_account_preserves_role_and_password_and_queues_login_alert(): void
    {
        Notification::fake();

        $originalHash = Hash::make('AdminRahasia99');
        $admin = User::factory()->admin()->create([
            'email' => 'admin@padukuhan.id',
            'google_id' => null,
            'password' => $originalHash,
        ]);

        Socialite::fake('google', $this->fakeGoogleUser([
            'id' => 'google-admin-001',
            'name' => 'Administrator Padukuhan',
            'email' => 'ADMIN@padukuhan.id',
            'avatar' => 'https://lh3.googleusercontent.com/a/admin',
        ]));

        $this->get(route('google.callback'))->assertRedirect(route('home'));

        $freshAdmin = $admin->fresh();
        $this->assertAuthenticatedAs($freshAdmin);
        $this->assertSame('admin', $freshAdmin->level);
        $this->assertSame('google-admin-001', $freshAdmin->google_id);
        $this->assertSame($originalHash, $freshAdmin->getRawOriginal('password'));

        Notification::assertNotSentTo($freshAdmin, WelcomeWargaNotification::class);
        Notification::assertSentTo($freshAdmin, LoginDetectedNotification::class, function (LoginDetectedNotification $notification): bool {
            return $notification->authMethod === 'Google SSO' && $notification->queue === 'high';
        });
    }

    public function test_registration_disabled_blocks_new_google_user_while_allowing_existing_user(): void
    {
        Config::set('fortify.features', [Features::resetPasswords(), Features::emailVerification()]);

        Socialite::fake('google', $this->fakeGoogleUser([
            'id' => 'google-unknown-1',
            'email' => 'baru@example.test',
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Pendaftaran akun baru sedang ditutup. Hubungi Administrator Padukuhan.');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'baru@example.test']);

        $existing = User::factory()->create(['email' => 'lama@example.test']);
        Socialite::fake('google', $this->fakeGoogleUser([
            'id' => 'google-existing-1',
            'email' => 'lama@example.test',
        ]));

        $this->get(route('google.callback'))->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($existing->fresh());
    }

    public function test_oauth_cancellation_and_rate_limit_are_handled_gracefully(): void
    {
        $this->get(route('google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        Socialite::fake('google');
        for ($i = 0; $i < 9; $i++) {
            $this->get(route('google.redirect'))->assertRedirect();
        }
        $this->get(route('google.redirect'))->assertTooManyRequests();
    }
}
