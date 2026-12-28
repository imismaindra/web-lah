<?php

namespace App\Http\Middleware;

use App\Services\BotDetector;
use App\Support\PublicCache;
use App\Support\PublicMarkdown;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachePublicResponse
{
    private const TTL_SECONDS = 3600;

    public function handle(Request $request, Closure $next): Response
    {
        PublicCache::resetRequestState();

        if (! $this->isCacheableRequest($request)) {
            /** @var Response $response */
            $response = $next($request);

            if (PublicCache::wasBumped()) {
                $response->headers->set('X-LiteSpeed-Purge', 'tag=public');
            }

            return $response;
        }

        $cacheKey = PublicCache::key('http:v3:'.sha1($request->getSchemeAndHttpHost().$request->getRequestUri()));
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['body'])) {
            return $this->buildCachedResponse($cached, $request->isMethod('HEAD'));
        }

        /** @var Response $response */
        $response = $next($request);

        if (! $this->isCacheableResponse($request, $response)) {
            return $response;
        }

        $payload = [
            'body' => (string) $response->getContent(),
            'content_type' => $response->headers->get('Content-Type', 'text/html; charset=UTF-8'),
            'x_robots_tag' => $response->headers->get('X-Robots-Tag'),
            'link' => $response->headers->all('Link'),
            'vary' => $response->getVary(),
            'cdn_cache_control' => $response->headers->get('CDN-Cache-Control'),
        ];

        Cache::put($cacheKey, $payload, self::TTL_SECONDS);

        $this->applyPublicCacheHeaders($response);

        return $response;
    }

    private function isCacheableRequest(Request $request): bool
    {
        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return false;
        }

        if ($request->cookies->has((string) config('session.cookie'))) {
            return false;
        }

        if ($request->query->has('signature')) {
            return false;
        }

        if (! BotDetector::isBot($request->userAgent())) {
            return false;
        }

        return $this->isCacheablePath($request->path()) && ! PublicMarkdown::requested($request);
    }

    private function isCacheablePath(string $path): bool
    {
        $normalized = trim($path, '/');

        if (in_array($normalized, ['', 'tentang', 'kebijakan-privasi', 'kategori', 'artikel', 'sitemap.xml', 'feed', 'llms.txt'], true)) {
            return true;
        }

        foreach (['artikel/', 'kategori/', 'era/', 'topik/', 'penulis/'] as $prefix) {
            if (str_starts_with($normalized, $prefix)) {
                return true;
            }
        }

        return false;
    }

    private function isCacheableResponse(Request $request, Response $response): bool
    {
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if (auth()->check()) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));

        return str_contains($contentType, 'text/html')
            || str_contains($contentType, 'application/xml')
            || str_contains($contentType, 'text/plain');
    }

    /**
     * @param  array{body: string, content_type: string, x_robots_tag: ?string, link: list<string>, vary: list<string>, cdn_cache_control: ?string}  $cached
     */
    private function buildCachedResponse(array $cached, bool $isHead): Response
    {
        $response = response($isHead ? '' : $cached['body'], 200);
        $response->headers->set('Content-Type', $cached['content_type']);

        if (! empty($cached['x_robots_tag'])) {
            $response->headers->set('X-Robots-Tag', $cached['x_robots_tag']);
        }

        if ($cached['link'] !== []) {
            $response->headers->set('Link', $cached['link']);
        }
        if ($cached['cdn_cache_control'] !== null) {
            $response->headers->set('CDN-Cache-Control', $cached['cdn_cache_control']);
        }
        $response->setVary($cached['vary']);

        $this->applyPublicCacheHeaders($response);

        return $response;
    }

    private function applyPublicCacheHeaders(Response $response): void
    {
        $response->headers->remove('Set-Cookie');
        $response->headers->set('Cache-Control', 'public, max-age=300, s-maxage=3600, stale-while-revalidate=60');
        $response->headers->set('X-LiteSpeed-Cache-Control', 'public, max-age=3600');
        $response->headers->set('X-LiteSpeed-Tag', 'public');
    }
}
