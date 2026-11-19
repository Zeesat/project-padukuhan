<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ArticleSeoTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creating_article_generates_unique_seo_slug_and_renders_detail_page_with_meta_tags(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/article', [
            'title' => 'Kerja Bakti Pembersihan Saluran Air',
            'author' => 'Bagas Pratama',
            'content' => 'Warga bersama pengurus melaksanakan pembersihan drainase menjelang musim hujan.',
            'date_published' => '2026-11-19',
        ])->assertRedirectToRoute('article.index');

        $article = Article::query()->sole();
        $this->assertSame('kerja-bakti-pembersihan-saluran-air', $article->artikel_seo);

        $this->get(route('article.show', $article->artikel_seo))
            ->assertOk()
            ->assertViewIs('article.show')
            ->assertSee('Kerja Bakti Pembersihan Saluran Air')
            ->assertSee('<meta name="description" content="Warga bersama pengurus melaksanakan pembersihan drainase menjelang musim hujan.">', false)
            ->assertSee('<link rel="canonical" href="'.route('article.show', $article->artikel_seo).'">', false);

        $this->assertSame(1, $article->fresh()->jumlah_dibaca);
    }

    public function test_duplicate_titles_generate_distinct_seo_slugs(): void
    {
        $first = Article::factory()->create(['title' => 'Pengumuman Posyandu Melati']);
        $second = Article::factory()->create(['title' => 'Pengumuman Posyandu Melati']);

        $this->assertSame('pengumuman-posyandu-melati', $first->artikel_seo);
        $this->assertSame('pengumuman-posyandu-melati-2', $second->artikel_seo);
    }

    public function test_missing_seo_slug_returns_404(): void
    {
        $this->get('/artikel/artikel-tidak-ditemukan')->assertNotFound();
    }
}
