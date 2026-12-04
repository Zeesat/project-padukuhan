<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\LoginDetectedNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LoginEmailNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_logging_in_queues_login_detected_notification_on_high_queue_and_renders_indonesian_mail(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Bagas Pratama',
            'email' => 'bagas@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'bagas@gmail.com',
            'password' => 'password123',
        ])->assertRedirect('/home');

        $this->assertAuthenticatedAs($user);

        Notification::assertSentTo($user, LoginDetectedNotification::class, function (LoginDetectedNotification $notification) use ($user): bool {
            $rendered = (string) $notification->toMail($user)->render();

            return $notification->queue === 'high'
                && in_array('database', $notification->via($user), true)
                && in_array('mail', $notification->via($user), true)
                && str_contains($rendered, 'Anda baru saja login di');
        });
    }

    public function test_login_notification_respects_user_mail_preference_while_keeping_database_record(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'warga@padukuhan.id',
            'password' => bcrypt('password123'),
            'notify_login_email' => false,
        ]);

        $this->post('/login', [
            'email' => 'warga@padukuhan.id',
            'password' => 'password123',
        ])->assertRedirect('/home');

        Notification::assertSentTo($user, LoginDetectedNotification::class, function (LoginDetectedNotification $notification) use ($user): bool {
            return $notification->via($user) === ['database'];
        });
    }

    public function test_failed_login_attempt_does_not_dispatch_login_notification(): void
    {
        Notification::fake();

        User::factory()->create([
            'email' => 'bagas@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'bagas@gmail.com',
            'password' => 'salah-password',
        ])->assertRedirect('/login');

        Notification::assertNothingSent();
    }
}
