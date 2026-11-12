<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KegiatanCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_for_kegiatan_routes(): void
    {
        $this->get('/kegiatan')->assertRedirect('/login');
        $this->get('/kegiatan/create')->assertRedirect('/login');
        $this->post('/kegiatan', [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_index_page(): void
    {
        $user = User::factory()->create();
        $kegiatan = Kegiatan::factory()->create([
            'nama_kegiatan' => 'Posyandu Mawar RT 01',
        ]);

        $this->actingAs($user)
            ->get(route('kegiatan.index'))
            ->assertOk()
            ->assertViewIs('kegiatan.index')
            ->assertSee('Daftar Kegiatan Padukuhan')
            ->assertSee('Posyandu Mawar RT 01');
    }

    public function test_authenticated_user_can_view_create_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('kegiatan.create'))
            ->assertOk()
            ->assertViewIs('kegiatan.create')
            ->assertSee('Tambah Kegiatan Baru')
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_authenticated_user_can_create_kegiatan_with_file_upload(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('poster.jpg');

        $response = $this->actingAs($user)->post(route('kegiatan.store'), [
            'nama_kegiatan' => 'Pentas Seni Padukuhan',
            'deskripsi' => 'Pertunjukan seni warga menyambut hari kemerdekaan.',
            'lokasi' => 'Balai Padukuhan',
            'penyelenggara' => 'Karang Taruna',
            'jenis_kegiatan' => 'Kepemudaan & Olahraga',
            'anggaran' => 1500000,
            'tanggal_kegiatan' => '2026-11-20',
            'foto' => $file,
        ]);

        $response->assertRedirectToRoute('kegiatan.index')
            ->assertSessionHas('success', 'Kegiatan berhasil ditambahkan');

        $kegiatan = Kegiatan::first();
        $this->assertNotNull($kegiatan);
        $this->assertSame('Pentas Seni Padukuhan', $kegiatan->nama_kegiatan);
        $this->assertNotNull($kegiatan->foto);

        Storage::disk('public')->assertExists($kegiatan->foto);
    }

    public function test_authenticated_user_can_view_show_and_edit_page(): void
    {
        $user = User::factory()->create();
        $kegiatan = Kegiatan::factory()->create([
            'nama_kegiatan' => 'Rapat Kerja Warga',
        ]);

        $this->actingAs($user)
            ->get(route('kegiatan.show', $kegiatan))
            ->assertOk()
            ->assertViewIs('kegiatan.show')
            ->assertSee('Rapat Kerja Warga');

        $this->actingAs($user)
            ->get(route('kegiatan.edit', $kegiatan))
            ->assertOk()
            ->assertViewIs('kegiatan.edit')
            ->assertSee('Edit Kegiatan: Rapat Kerja Warga');
    }

    public function test_authenticated_user_can_update_kegiatan(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $kegiatan = Kegiatan::factory()->create();

        $response = $this->actingAs($user)->put(route('kegiatan.update', $kegiatan), [
            'nama_kegiatan' => 'Nama Kegiatan Diperbarui',
            'deskripsi' => 'Deskripsi diperbarui',
            'lokasi' => 'Lokasi Baru',
            'penyelenggara' => 'Panitia Baru',
            'jenis_kegiatan' => 'Sosial & Kemasyarakatan',
            'anggaran' => 200000,
            'tanggal_kegiatan' => '2026-11-25',
        ]);

        $response->assertRedirectToRoute('kegiatan.index')
            ->assertSessionHas('success', 'Kegiatan berhasil diperbarui');

        $this->assertSame('Nama Kegiatan Diperbarui', $kegiatan->fresh()->nama_kegiatan);
    }

    public function test_authenticated_user_can_delete_kegiatan_and_its_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('kegiatan.png');
        $path = $file->store('kegiatan', 'public');

        $kegiatan = Kegiatan::factory()->create(['foto' => $path]);
        Storage::disk('public')->assertExists($path);

        $response = $this->actingAs($user)->delete(route('kegiatan.destroy', $kegiatan));

        $response->assertRedirectToRoute('kegiatan.index')
            ->assertSessionHas('success', 'Kegiatan berhasil dihapus');

        $this->assertModelMissing($kegiatan);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_rejects_empty_fields_and_invalid_file_upload_with_indonesian_messages(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)
            ->from(route('kegiatan.create'))
            ->post(route('kegiatan.store'), [
                'nama_kegiatan' => '',
                'deskripsi' => '',
                'lokasi' => '',
                'penyelenggara' => '',
                'jenis_kegiatan' => '',
                'foto' => $invalidFile,
            ]);

        $response->assertRedirect(route('kegiatan.create'))
            ->assertSessionHasErrors([
                'nama_kegiatan' => 'Nama kegiatan wajib diisi.',
                'deskripsi' => 'Deskripsi kegiatan wajib diisi.',
                'lokasi' => 'Lokasi kegiatan wajib diisi.',
                'penyelenggara' => 'Penyelenggara wajib diisi.',
                'jenis_kegiatan' => 'Jenis kegiatan wajib diisi.',
                'foto' => 'Foto kegiatan harus berupa berkas gambar.',
            ]);

        $this->assertDatabaseCount('kegiatan', 0);
    }
}
