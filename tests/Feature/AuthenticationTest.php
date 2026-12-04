<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Notifications\QueuedResetPasswordNotification;
use App\Notifications\QueuedVerifyEmailNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_read_articles_but_cannot_see_management_actions(): void
    {
        Article::factory()->create();

        $this->get('/')->assertOk()->assertSee('Baca artikel');
        $this->get('/article')->assertOk()
            ->assertDontSee('Masuk untuk mengelola')
            ->assertDontSee('Tambah Artikel')->assertDontSee('>Hapus<', false);
        $this->get('/article/search?search=tidak-ada')->assertOk()->assertSee('Data tidak ditemukan');
    }

    public function test_guests_cannot_access_home_or_write_articles_even_by_direct_requests(): void
    {
        $article = Article::factory()->create();

        $this->get('/home')->assertRedirectToRoute('login');
        $this->get('/article/create')->assertRedirectToRoute('login');
        $this->get(route('article.edit', $article))->assertRedirectToRoute('login');
        $this->post('/article', ['title' => 'Tidak berhak'])->assertRedirectToRoute('login');
        $this->put(route('article.update', $article), ['title' => 'Diubah'])->assertRedirectToRoute('login');
        $this->delete(route('article.destroy', $article))->assertRedirectToRoute('login');
        $this->assertDatabaseCount('articles', 1);
        $this->assertSame($article->title, $article->fresh()->title);
        $this->assertGuest();
    }

    public function test_registration_stores_hashed_password_dispatches_verification_and_opens_home(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Warga Padukuhan',
            'email' => 'WARGA@example.test',
            'password' => 'KataSandiAman9',
            'password_confirmation' => 'KataSandiAman9',
        ])->assertRedirect('/home');

        $user = User::query()->sole();
        $this->assertSame('warga@example.test', $user->email);
        $this->assertTrue(Hash::check('KataSandiAman9', $user->password));
        $this->assertNotSame('KataSandiAman9', $user->password);
        $this->assertAuthenticatedAs($user);

        Notification::assertSentTo($user, QueuedVerifyEmailNotification::class, function (QueuedVerifyEmailNotification $notification): bool {
            return $notification->queue === 'high';
        });

        $this->get('/home')->assertOk()->assertSee('Selamat datang, Warga Padukuhan.')
            ->assertSee('Keluar')->assertSee('Kelola artikel');
    }

    /** @return array<string, array{string, string, string}> */
    public static function invalidRegistrations(): array
    {
        return [
            'nama kosong' => ['name', '', 'Nama lengkap wajib diisi.'],
            'email tidak valid' => ['email', 'bukan-email', 'Email harus berupa alamat email yang valid.'],
            'kata sandi pendek' => ['password', 'abc', 'Kata sandi minimal 8 karakter.'],
            'konfirmasi berbeda' => ['password_confirmation', 'berbeda123', 'Konfirmasi kata sandi tidak cocok.'],
        ];
    }

    #[DataProvider('invalidRegistrations')]
    public function test_invalid_registration_is_rejected_in_indonesian(string $field, string $value, string $message): void
    {
        $input = [
            'name' => 'Warga Padukuhan',
            'email' => 'warga@example.test',
            'password' => 'KataSandiAman9',
            'password_confirmation' => 'KataSandiAman9',
        ];
        $input[$field] = $value;

        $this->from('/register')->followingRedirects()->post('/register', $input)
            ->assertOk()->assertSee($message)->assertSee($input['name'])
            ->assertSessionMissing('_old_input.password')->assertSessionMissing('_old_input.password_confirmation');
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_duplicate_email_cannot_create_another_user(): void
    {
        User::factory()->create(['email' => 'warga@example.test']);

        $this->post('/register', [
            'name' => 'Nama Lain',
            'email' => 'WARGA@example.test',
            'password' => 'KataSandiAman9',
            'password_confirmation' => 'KataSandiAman9',
        ])->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_valid_login_regenerates_session_and_honors_intended_destination(): void
    {
        $user = User::factory()->create();
        $this->get('/article/create')->assertRedirectToRoute('login');
        $oldSessionId = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/article/create');

        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertAuthenticatedAs($user);
        $this->get('/article/create')->assertOk();
    }

    public function test_incorrect_credentials_are_rejected_without_exposing_account_existence(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'tidak-ada@example.test'] as $email) {
            $this->from('/login')->post('/login', ['email' => $email, 'password' => 'salah'])
                ->assertRedirect('/login')->assertSessionHasErrors([
                    'email' => 'Email atau kata sandi tidak sesuai. Periksa kembali lalu coba masuk.',
                ])->assertSessionHasInput('email', $email)->assertSessionMissing('_old_input.password');
            $this->assertGuest();
        }
    }

    public function test_sso_only_null_password_account_gets_clear_indonesian_message_on_password_login(): void
    {
        $ssoUser = User::factory()->create([
            'email' => 'sso-warga@example.test',
            'google_id' => 'google-sso-only-1',
            'password' => null,
        ]);

        $this->from('/login')->post('/login', [
            'email' => $ssoUser->email,
            'password' => 'sembarang123',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Akun ini terdaftar melalui Google SSO dan belum memiliki kata sandi lokal. Silakan masuk menggunakan tombol Google atau atur kata sandi melalui menu Lupa Kata Sandi.']);

        $this->assertGuest();
    }

    public function test_login_attempts_are_limited_per_email_and_ip(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => 'warga@example.test', 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'warga@example.test', 'password' => 'salah'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_remember_me_sets_a_recaller_cookie(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => '1'])
            ->assertRedirect('/home')->assertCookie(Auth::guard()->getRecallerName());
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_invalidates_session_and_removes_protected_access(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['private-marker' => 'value']);
        $this->get('/home')->assertOk();
        $oldToken = csrf_token();
        $oldSessionId = session()->getId();

        $this->post('/logout')->assertRedirectToRoute('login')
            ->assertSessionHas('status', 'Anda berhasil keluar dari akun.')
            ->assertSessionMissing('private-marker');

        $this->assertGuest();
        $this->assertNotSame($oldToken, csrf_token());
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->get('/login')->assertSee('Anda berhasil keluar dari akun.');
        $this->get('/home')->assertRedirectToRoute('login');
        $this->get('/article/create')->assertRedirectToRoute('login');
    }

    public function test_authenticated_users_are_redirected_away_from_guest_forms(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/login')->assertRedirect('/home');
        $this->get('/register')->assertRedirect('/home');
        $this->get('/user/confirm-password')->assertOk()->assertSee('Konfirmasi kata sandi');
    }

    public function test_password_reset_is_enabled_and_queues_localized_email_while_two_factor_stays_disabled(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'pemulihan@example.test']);

        $this->get('/login')->assertOk()->assertSee('Lupa kata sandi?');
        $this->get('/forgot-password')->assertOk()->assertSee('Atur Ulang Kata Sandi');
        $this->get('/two-factor-challenge')->assertNotFound();

        $this->post('/forgot-password', ['email' => 'pemulihan@example.test'])
            ->assertRedirect();

        Notification::assertSentTo($user, QueuedResetPasswordNotification::class, function (QueuedResetPasswordNotification $notification) use ($user): bool {
            $rendered = $notification->toMail($user)->render();

            return $notification->queue === 'high'
                && str_contains((string) $rendered, 'Atur Ulang Kata Sandi');
        });
    }
}
