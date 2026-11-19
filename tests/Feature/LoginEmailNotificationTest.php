<?php

namespace Tests\Feature;

use App\Jobs\SendLoginEmailJob;
use App\Mail\UserLoginMail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LoginEmailNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_logging_in_dispatches_login_email_job_and_sends_mailable_to_user(): void
    {
        Mail::fake();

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

        Mail::assertSent(UserLoginMail::class, function (UserLoginMail $mail) use ($user): bool {
            return $mail->hasTo($user->email)
                && $mail->user->is($user)
                && str_contains($mail->render(), 'Anda baru saja login di');
        });
    }

    public function test_login_notification_is_queued_for_asynchronous_delivery(): void
    {
        Queue::fake();

        $user = User::factory()->create([
            'email' => 'warga@padukuhan.id',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'warga@padukuhan.id',
            'password' => 'password123',
        ])->assertRedirect('/home');

        Queue::assertPushed(SendLoginEmailJob::class, function (SendLoginEmailJob $job) use ($user): bool {
            return $job->user->is($user);
        });
    }

    public function test_failed_login_attempt_does_not_send_login_email(): void
    {
        Mail::fake();
        Queue::fake();

        User::factory()->create([
            'email' => 'bagas@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'bagas@gmail.com',
            'password' => 'salah-password',
        ])->assertRedirect('/login');

        Queue::assertNothingPushed();
        Mail::assertNothingSent();
    }
}
