<?php

namespace Tests\Feature;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\BootProviders;
use Tests\TestCase;

class RegistrationDisabledTest extends TestCase
{
    public function createApplication(): Application
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';
        $this->traitsUsedByTest = class_uses_recursive(static::class);
        $app->beforeBootstrapping(BootProviders::class, function (Application $app): void {
            $app['config']->set('fortify.features', []);
            $app['config']->set('fortify.remember', false);
        });
        $app->make(Kernel::class)->bootstrap();

        return $app;
    }

    public function test_disabled_registration_has_no_get_or_post_route_and_hides_optional_controls(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();
        $this->get('/login')->assertOk()->assertDontSee('Daftar sekarang')
            ->assertDontSee('Ingat saya')->assertDontSee('Lupa kata sandi');
    }
}
