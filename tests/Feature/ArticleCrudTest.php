<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    private User $authorUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->authorUser = User::factory()->create();
        $this->actingAs($this->authorUser);
    }

    private function payload(): array
    {
        return [
            'title' => 'Kerja Bakti Padukuhan',
            'author' => 'Tim Padukuhan',
            'content' => 'Warga membersihkan lingkungan bersama.',
            'date_published' => '2026-10-22',
        ];
    }

    public function test_creates_article_with_database_date_and_one_request_flash(): void
    {
        $this->post('/article', $this->payload() + ['jumlah_dibaca' => 9999])
            ->assertRedirectToRoute('article.index')
            ->assertSessionHas('success', 'Artikel berhasil ditambahkan.');
        $this->assertDatabaseHas('articles', [
            'user_id' => $this->authorUser->id,
            'title' => 'Kerja Bakti Padukuhan',
            'date_published' => '2026-10-22 00:00:00',
            'jumlah_dibaca' => 0,
        ]);
        $this->get('/article')->assertOk()->assertSee('Artikel berhasil ditambahkan.');
        $this->get('/article')->assertOk()->assertDontSee('Artikel berhasil ditambahkan.');
    }

    public function test_empty_payload_is_rejected_with_indonesian_messages(): void
    {
        $this->from('/article/create')->post('/article', [])
            ->assertRedirect('/article/create')
            ->assertSessionHasErrors([
                'title' => 'Judul artikel wajib diisi.',
                'author' => 'Nama penulis wajib diisi.',
                'content' => 'Isi artikel wajib diisi.',
                'date_published' => 'Tanggal terbit wajib diisi.',
            ]);
        $this->assertDatabaseCount('articles', 0);
    }

    public static function invalidInputs(): array
    {
        return [
            'title type' => ['title', ['invalid'], 'Judul artikel harus berupa teks.'],
            'author type' => ['author', ['invalid'], 'Nama penulis harus berupa teks.'],
            'content type' => ['content', ['invalid'], 'Isi artikel harus berupa teks.'],
            'title length' => ['title', str_repeat('a', 256), 'Judul artikel maksimal 255 karakter.'],
            'author length' => ['author', str_repeat('a', 256), 'Nama penulis maksimal 255 karakter.'],
            'content length' => ['content', str_repeat('a', 10001), 'Isi artikel maksimal 10000 karakter.'],
            'invalid date' => ['date_published', '2026-02-30', 'Tanggal terbit harus berupa tanggal yang valid dengan format Y-m-d.'],
            'display date' => ['date_published', '22/10/2026', 'Tanggal terbit harus berupa tanggal yang valid dengan format Y-m-d.'],
        ];
    }

    #[DataProvider('invalidInputs')]
    public function test_rejects_invalid_inputs_without_writing(string $field, mixed $value, string $message): void
    {
        $payload = array_replace($this->payload(), [$field => $value]);

        $this->from('/article/create')->post('/article', $payload)
            ->assertRedirect('/article/create')->assertSessionHasErrors([$field => $message]);
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_invalid_update_preserves_record_and_old_input(): void
    {
        $article = Article::factory()->create([
            'user_id' => $this->authorUser->id,
            'title' => 'Judul Asli',
        ]);

        $this->from(route('article.edit', $article))
            ->put(route('article.update', $article), array_replace($this->payload(), ['author' => '']))
            ->assertSessionHasErrors(['author' => 'Nama penulis wajib diisi.']);
        $this->assertSame('Judul Asli', $article->fresh()->title);
        $this->get(route('article.edit', $article))->assertOk()
            ->assertSee('Kerja Bakti Padukuhan');
    }

    public function test_updates_existing_record_and_preserves_reader_count(): void
    {
        $article = Article::factory()->create([
            'user_id' => $this->authorUser->id,
            'jumlah_dibaca' => 1234,
        ]);

        $this->put(route('article.update', $article), $this->payload() + ['jumlah_dibaca' => 0])
            ->assertRedirectToRoute('article.index')
            ->assertSessionHas('success', 'Artikel berhasil diperbarui.');
        $this->assertDatabaseHas('articles', [
            'id_article' => $article->getKey(), 'title' => 'Kerja Bakti Padukuhan',
            'date_published' => '2026-10-22 00:00:00', 'jumlah_dibaca' => 1234,
        ]);
        $this->get(route('article.edit', $article))->assertOk()->assertSee('2026-10-22');
    }

    public function test_deletes_only_the_selected_article_and_flashes_success(): void
    {
        $article = Article::factory()->create(['user_id' => $this->authorUser->id]);
        $other = Article::factory()->create(['user_id' => $this->authorUser->id]);

        $this->delete(route('article.destroy', $article))->assertRedirectToRoute('article.index')
            ->assertSessionHas('success', 'Artikel berhasil dihapus.');
        $this->assertModelMissing($article);
        $this->assertModelExists($other);
    }

    public function test_resident_cannot_edit_or_delete_another_users_article_while_admin_can(): void
    {
        $owner = User::factory()->create();
        $otherResident = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->create(['user_id' => $owner->id, 'title' => 'Artikel Milik Warga']);

        $this->actingAs($otherResident)->get(route('article.edit', $article))->assertForbidden();
        $this->actingAs($otherResident)->put(route('article.update', $article), $this->payload())->assertForbidden();
        $this->actingAs($otherResident)->delete(route('article.destroy', $article))->assertForbidden();
        $this->assertModelExists($article);

        $this->actingAs($admin)->put(route('article.update', $article), $this->payload())->assertRedirectToRoute('article.index');
        $this->actingAs($admin)->delete(route('article.destroy', $article))->assertRedirectToRoute('article.index');
        $this->assertModelMissing($article);
    }

    public function test_missing_records_return_404_instead_of_false_success(): void
    {
        $this->get('/article/999/edit')->assertNotFound();
        $this->put('/article/999', $this->payload())->assertNotFound();
        $this->delete('/article/999')->assertNotFound()->assertSessionMissing('success');
    }

    public function test_formats_dates_and_numbers_and_paginates_stably(): void
    {
        $articles = Article::factory()->count(6)->create(['jumlah_dibaca' => 1234]);

        $this->get('/article')->assertOk()->assertSee('20/10/2026')->assertSee('1.234 kali dibaca')
            ->assertSee('7.404 kali')->assertViewHas('data_article', function ($data) use ($articles): bool {
                return $data->total() === 6 && $data->count() === 5
                    && $data->first()->getKey() === $articles->last()->getKey();
            });
        $this->get('/article?page=2')->assertOk()
            ->assertViewHas('data_article', fn ($data): bool => $data->count() === 1 && $data->firstItem() === 6);
    }

    public function test_searches_title_or_author_and_combines_author_filter_with_pagination(): void
    {
        Article::factory()->count(6)->create(['title' => 'Warta Gotong Royong', 'author' => 'Budi']);
        Article::factory()->create(['title' => 'Warta Pengajian', 'author' => 'Siti']);
        Article::factory()->create(['title' => 'Pengumuman', 'author' => 'Budi']);

        $this->get('/article/search?search=Warta&author=Budi')->assertOk()
            ->assertSee('Ditemukan 6 artikel')->assertDontSee('Warta Pengajian')
            ->assertSee('search=Warta&amp;author=Budi&amp;page=2', false)
            ->assertViewHas('data_article', fn ($data): bool => $data->total() === 6);
        $this->get('/article/search?search=Warta&author=Budi&page=2')->assertOk()
            ->assertViewHas('data_article', fn ($data): bool => $data->count() === 1 && $data->total() === 6);
        $this->get('/article/search?search=Siti')->assertOk()->assertSee('Warta Pengajian');
        $this->get('/article?search=Pengajian')->assertOk()->assertSee('Warta Pengajian');
    }

    public function test_empty_search_and_out_of_range_pages_offer_recovery(): void
    {
        $this->get('/article')->assertOk()->assertSee('Belum ada artikel Padukuhan.');
        Article::factory()->create(['title' => 'Kegiatan Warga']);

        $this->get('/article/search?search=TidakAda')->assertOk()
            ->assertSee('Data tidak ditemukan!')->assertSee('Ditemukan 0 artikel')
            ->assertSee('tampilkan semua artikel');
        $this->get('/article?page=99')->assertOk()->assertSee('Halaman ini tidak memiliki artikel.');
    }

    public function test_escapes_article_content_and_search_text_and_binds_query_values(): void
    {
        $dangerous = '<script>alert("uji")</script>';
        Article::factory()->create(['title' => $dangerous, 'author' => $dangerous, 'content' => $dangerous]);

        $this->get('/article')->assertOk()->assertSee($dangerous)->assertDontSee($dangerous, false);
        $this->get('/article/search?search='.urlencode($dangerous))
            ->assertOk()->assertSee($dangerous)->assertDontSee($dangerous, false);
        $this->get('/article/search?search='.urlencode("' OR 1=1 --"))
            ->assertOk()->assertSee('Data tidak ditemukan!');
    }

    public function test_invalid_search_parameters_are_rejected_without_server_error(): void
    {
        $this->getJson('/article/search?search[]=x')->assertUnprocessable()
            ->assertJsonValidationErrors(['search']);
        $this->getJson('/article/search?author[]=x')->assertUnprocessable()
            ->assertJsonValidationErrors(['author']);
        $this->getJson('/article?page=0')->assertUnprocessable()->assertJsonValidationErrors(['page']);
    }
}
