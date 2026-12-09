<?php

namespace App\Services;

use App\Models\Artikel;
use App\Models\Era;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\Topik;
use Illuminate\Support\Facades\Http;
use Throwable;

class IndexNowService
{
    public function isEnabled(): bool
    {
        return (bool) config('services.indexnow.enabled', false)
            && filled($this->key())
            && filled($this->host());
    }

    public function key(): string
    {
        return trim((string) config('services.indexnow.key', ''));
    }

    public function endpoint(): string
    {
        return trim((string) config('services.indexnow.endpoint', 'https://api.indexnow.org/IndexNow'));
    }

    public function host(): ?string
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($host) && $host !== '' ? $host : null;
    }

    public function keyLocation(): string
    {
        return rtrim((string) config('app.url'), '/').'/'.$this->key().'.txt';
    }

    /**
     * @param  array<int, string>  $urls
     * @return array{ok: bool, submitted: int, status: int|null, message: string}
     */
    public function submitUrls(array $urls, bool $force = false): array
    {
        $key = $this->key();
        $host = $this->host();

        if (! $force && ! $this->isEnabled()) {
            return [
                'ok' => false,
                'submitted' => 0,
                'status' => null,
                'message' => 'IndexNow is disabled for the current environment.',
            ];
        }

        if ($key === '' || $host === null) {
            return [
                'ok' => false,
                'submitted' => 0,
                'status' => null,
                'message' => 'IndexNow key or APP_URL host is missing.',
            ];
        }

        $filteredUrls = collect($urls)
            ->map(fn ($url) => trim((string) $url))
            ->filter(fn ($url) => $url !== '' && parse_url($url, PHP_URL_HOST) === $host)
            ->unique()
            ->values()
            ->all();

        if ($filteredUrls === []) {
            return [
                'ok' => false,
                'submitted' => 0,
                'status' => null,
                'message' => 'No valid URLs matching host '.$host.'.',
            ];
        }

        $endpoint = $this->endpoint();
        $keyLocation = $this->keyLocation();
        $totalSubmitted = 0;
        $lastStatus = null;

        try {
            foreach (array_chunk($filteredUrls, 10000) as $chunk) {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->post($endpoint, [
                        'host' => $host,
                        'key' => $key,
                        'keyLocation' => $keyLocation,
                        'urlList' => $chunk,
                    ]);

                $lastStatus = $response->status();

                if (! in_array($lastStatus, [200, 202], true)) {
                    return [
                        'ok' => false,
                        'submitted' => $totalSubmitted,
                        'status' => $lastStatus,
                        'message' => "IndexNow returned HTTP {$lastStatus}: {$response->body()}",
                    ];
                }

                $totalSubmitted += count($chunk);
            }
        } catch (Throwable $e) {
            report($e);

            return [
                'ok' => false,
                'submitted' => $totalSubmitted,
                'status' => $lastStatus,
                'message' => $e->getMessage(),
            ];
        }

        return [
            'ok' => true,
            'submitted' => $totalSubmitted,
            'status' => $lastStatus,
            'message' => "Submitted {$totalSubmitted} URL(s) to IndexNow.",
        ];
    }

    /**
     * @return array{ok: bool, submitted: int, status: int|null, message: string}
     */
    public function submitArtikel(Artikel $artikel): array
    {
        return $this->submitUrls([
            route('artikel.show', $artikel),
            url('/'),
        ]);
    }

    /**
     * @return array<int, string>
     */
    public function collectSitemapUrls(): array
    {
        $publishedArticles = fn ($query) => $query->published();

        $staticUrls = [
            url('/'),
            route('artikel.index'),
            route('kategori.index'),
            route('tentang'),
            route('kontak'),
            route('privasi'),
        ];

        $articleUrls = Artikel::published()
            ->where('noindex', false)
            ->latest('published_at')
            ->get()
            ->map(fn (Artikel $artikel) => route('artikel.show', $artikel))
            ->all();

        $categoryUrls = Kategori::query()
            ->whereHas('artikel', $publishedArticles)
            ->get()
            ->map(fn (Kategori $kategori) => route('kategori.show', $kategori))
            ->all();

        $eraUrls = Era::query()
            ->whereHas('artikel', $publishedArticles)
            ->get()
            ->map(fn (Era $era) => route('era.show', $era))
            ->all();

        $topicUrls = Topik::query()
            ->whereHas('artikel', $publishedArticles)
            ->get()
            ->map(fn (Topik $topik) => route('topik.show', $topik))
            ->all();

        $authorUrls = Penulis::query()
            ->whereHas('artikel', $publishedArticles)
            ->get()
            ->map(fn (Penulis $penulis) => route('penulis.show', $penulis))
            ->all();

        return array_values(array_unique(array_merge(
            $articleUrls,
            $staticUrls,
            $categoryUrls,
            $eraUrls,
            $topicUrls,
            $authorUrls,
        )));
    }
}
