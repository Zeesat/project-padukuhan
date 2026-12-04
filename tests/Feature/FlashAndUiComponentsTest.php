<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Padukuhan;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FlashAndUiComponentsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_flash_notice_renders_all_four_keys_escapes_xss_sets_aria_roles_and_deduplicates(): void
    {
        $xssPayload = '<script>alert("xss")</script>';

        $response = $this->withSession([
            'success' => 'Data berhasil disimpan.',
            'status' => 'Informasi pembaruan sistem.',
            'warning' => 'Periksa jadwal survei Anda.',
            'error' => $xssPayload,
            'pesan' => 'Data berhasil disimpan.', // Duplicate of success — must render once
        ])->get('/');

        $response->assertOk()
            ->assertSee('SUCCESS · BERHASIL')
            ->assertSee('NOTICE · PEMBERITAHUAN')
            ->assertSee('WARNING · PERINGATAN')
            ->assertSee('ERROR · GALAT')
            ->assertSee($xssPayload)
            ->assertDontSee($xssPayload, false)
            ->assertSee('role="alert"', false)
            ->assertSee('aria-live="assertive"', false)
            ->assertSee('data-auto-dismiss="0"', false)
            ->assertSee('role="status"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('data-auto-dismiss="5000"', false);

        // Verify deduplication: "Data berhasil disimpan." appears only once
        $this->assertSame(1, substr_count($response->getContent(), 'Data berhasil disimpan.'));
    }

    public function test_option_b_two_tier_header_has_exact_five_nav_items_and_no_persistent_auth_buttons(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Warta')
            ->assertSee('Kegiatan')
            ->assertSee('Survey')
            ->assertSee('Laporan')
            ->assertDontSee('TAUTAN PEMERINTAHAN')
            ->assertSee('https://alauddin.dev')
            ->assertSee('Kalurahan')
            ->assertSee('Kapanewon')
            ->assertSee('Kabupaten')
            ->assertSee('Layanan Publik')
            ->assertSee('Kontak &amp; Sekretariat', false)
            ->assertSee('images/mancokuto-emblem.png');

        // Confirm exact order inside primary nav and absence of persistent Masuk/Daftar buttons in header
        $html = $response->getContent();
        preg_match('/<nav class="primary-nav"[^>]*>(.*?)<\/nav>/s', $html, $matches);
        $this->assertNotEmpty($matches[1] ?? '');

        $navHtml = $matches[1];
        $positions = [
            strpos($navHtml, 'Beranda'),
            strpos($navHtml, 'Warta'),
            strpos($navHtml, 'Kegiatan'),
            strpos($navHtml, 'Survey'),
            strpos($navHtml, 'Laporan'),
        ];

        $this->assertNotContains(false, $positions);
        $sorted = $positions;
        sort($sorted);
        $this->assertSame($sorted, $positions);
        $this->assertStringNotContainsString('Masuk', $navHtml);
        $this->assertStringNotContainsString('Daftar', $navHtml);
    }

    public function test_public_padukuhan_pages_and_health_check_render_cleanly_without_legacy_scaffolding(): void
    {
        Padukuhan::query()->create([
            'nama_padukuhan' => 'Padukuhan Mancokuto',
            'ringkasan' => 'Ringkasan resmi padukuhan.',
            'jumlah_rt' => 4,
            'jumlah_warga' => 420,
            'struktur_pengurus' => [['jabatan' => 'Dukuh', 'nama' => 'Contoh Dukuh', 'bidang' => 'Pimpinan']],
            'rincian_rt' => [['nama_rt' => 'RT 01', 'jumlah_kk' => 30, 'jumlah_warga' => 105]],
        ]);

        $this->get('/profil')->assertOk()->assertSee('Profil Padukuhan Mancokuto')->assertDontSee('Hai gess');
        $this->get('/struktur')->assertOk()->assertSee('Contoh Dukuh');
        $this->get('/warga')->assertOk()->assertSee('420 Jiwa')->assertSee('RT 01');
        $this->get('/kontak')->assertOk()->assertSee('Kontak &amp; Layanan Sekretariat', false);
        $this->get('/about')->assertNotFound();
        $this->get('/up')->assertOk();
    }

    public function test_article_view_counter_deduplicates_repeat_hits_and_ignores_known_bots(): void
    {
        $article = Article::factory()->create(['jumlah_dibaca' => 0]);

        // Known bot does not increment counter
        $this->withHeader('User-Agent', 'Googlebot/2.1 (+http://www.google.com/bot.html)')
            ->get(route('article.show', $article->artikel_seo))
            ->assertOk();
        $this->assertSame(0, $article->fresh()->jumlah_dibaca);

        // Normal browser increments once, then deduplicates within TTL window
        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)')
            ->get(route('article.show', $article->artikel_seo))
            ->assertOk();
        $this->assertSame(1, $article->fresh()->jumlah_dibaca);

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)')
            ->get(route('article.show', $article->artikel_seo))
            ->assertOk();
        $this->assertSame(1, $article->fresh()->jumlah_dibaca);
    }
}
