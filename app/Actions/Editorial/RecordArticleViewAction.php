<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class RecordArticleViewAction
{
    /** @var array<int, string> */
    private const BOT_SIGNATURES = [
        'bot',
        'crawl',
        'spider',
        'slurp',
        'mediapartners',
        'headless',
        'curl/',
        'wget/',
        'python-requests',
        'lighthouse',
        'facebookexternalhit',
        'whatsapp',
    ];

    public function handle(Article $article, Request $request): bool
    {
        $userAgent = Str::lower((string) ($request->userAgent() ?? ''));
        if ($this->isKnownBot($userAgent)) {
            return false;
        }

        $ipAddress = (string) ($request->ip() ?? 'unknown');
        $actorKey = $request->user() !== null
            ? 'user:'.$request->user()->id
            : 'ip:'.$ipAddress.'|ua:'.$userAgent;

        $fingerprint = hash('sha256', $actorKey);
        $cacheKey = sprintf('article_viewed:%d:%s', $article->id_article, $fingerprint);
        $ttlHours = max(1, (int) config('padukuhan.article_view_ttl_hours', 2));

        if (! Cache::add($cacheKey, true, now()->addHours($ttlHours))) {
            return false;
        }

        $article->increment('jumlah_dibaca');

        return true;
    }

    private function isKnownBot(string $userAgent): bool
    {
        if ($userAgent === '') {
            return false;
        }

        foreach (self::BOT_SIGNATURES as $signature) {
            if (str_contains($userAgent, $signature)) {
                return true;
            }
        }

        return false;
    }
}
