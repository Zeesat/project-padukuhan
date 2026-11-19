<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiddlewareAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_users_route(): void
    {
        $response = $this->get(route('users.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_is_denied_access_to_users_route_by_admin_middleware(): void
    {
        $user = User::factory()->create([
            'level' => 'user',
        ]);

        $response = $this->actingAs($user)->get(route('users.index'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_admin_user_can_access_users_route(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertSee('Kelola Pengguna');
    }

    public function test_navigation_displays_user_management_link_for_admin_only(): void
    {
        $admin = User::factory()->admin()->create();
        $regularUser = User::factory()->create(['level' => 'user']);

        $adminResponse = $this->actingAs($admin)->get(route('home'));
        $adminResponse->assertSee('Kelola Pengguna');
        $adminResponse->assertSee(route('users.index'));

        $userResponse = $this->actingAs($regularUser)->get(route('home'));
        $userResponse->assertDontSee(route('users.index'));
    }
}
