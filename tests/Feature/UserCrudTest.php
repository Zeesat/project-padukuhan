<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_users_list(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertViewIs('users.index');
        $response->assertViewHas('users');
    }

    public function test_admin_can_view_create_user_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('users.create'));

        $response->assertOk();
        $response->assertViewIs('users.create');
        $response->assertSee('Tambah Pengguna Baru');
    }

    public function test_admin_can_store_new_user_with_valid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'name' => 'Warga Baru',
            'email' => 'wargabaru@padukuhan.id',
            'level' => 'user',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ];

        $response = $this->actingAs($admin)->post(route('users.store'), $payload);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Warga Baru',
            'email' => 'wargabaru@padukuhan.id',
            'level' => 'user',
        ]);

        $created = User::where('email', 'wargabaru@padukuhan.id')->first();
        $this->assertTrue(Hash::check('secret1234', $created->password));
    }

    public function test_user_creation_validation_fails_for_duplicate_email(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'duplikat@padukuhan.id']);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Warga Baru',
            'email' => 'duplikat@padukuhan.id',
            'level' => 'user',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_view_user_details(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'Warga Spesifik']);

        $response = $this->actingAs($admin)->get(route('users.show', $target));

        $response->assertOk();
        $response->assertViewIs('users.show');
        $response->assertSee('Warga Spesifik');
    }

    public function test_admin_can_update_user_information(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create([
            'name' => 'Nama Lama',
            'level' => 'user',
        ]);

        $response = $this->actingAs($admin)->put(route('users.update', $target), [
            'name' => 'Nama Baru Diperbarui',
            'email' => $target->email,
            'level' => 'admin',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Nama Baru Diperbarui',
            'level' => 'admin',
        ]);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $admin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $target));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }
}
