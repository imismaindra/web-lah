<?php

namespace App\Support;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use League\HTMLToMarkdown\HtmlConverter;
use Symfony\Component\HttpFoundation\AcceptHeader;

class PublicMarkdown
{
    public static function requested(Request $request): bool
    {
        if ($request->server->get('QUERY_STRING') === 'format=markdown') {
            return true;
        }

        $accept = AcceptHeader::fromString($request->headers->get('Accept'));
        if (! $accept->has('text/markdown')) {
            return false;
        }

        $markdown = $accept->get('text/markdown')->getQuality();
        $html = $accept->get('text/html') ?? $accept->get('text/*') ?? $accept->get('*/*');

        return $markdown > 0 && $markdown >= ($html?->getQuality() ?? 0);
    }

    public static function advertise(Response $response, string $url): Response
    {
        $response->setVary('Accept', false);
        $response->headers->set('CDN-Cache-Control', 'no-store');
        $response->headers->set('Link', [
            '<'.route('llms').'>; rel="describedby"; type="text/plain"',
            '<'.$url.'?format=markdown>; rel="alternate"; type="text/markdown"',
        ], false);

        return $response;
    }

    public static function render(string $view, array $data, string $canonicalUrl): Response
    {
        $document = new DOMDocument;
        $document->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>'.view($view, $data)->render().'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//*/@href | //*/@src') as $attribute) {
            $url = trim($attribute->value);
            $scheme = parse_url($url, PHP_URL_SCHEME);
            if (str_contains($url, '\\') || preg_match('/[\x00-\x20\x7f]/', $url)
                || ($scheme !== null && ! in_array(strtolower((string) $scheme), ['http', 'https'], true))) {
                $attribute->ownerElement->removeAttributeNode($attribute);
            }
        }

        $converter = new HtmlConverter([
            'header_style' => 'atx',
            'strip_tags' => true,
            'strip_placeholder_links' => true,
            'remove_nodes' => 'head script style iframe object embed form template',
            'use_autolinks' => false,
        ]);

        $response = response($converter->convert($document->saveHTML())."\n", 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Cache-Control' => 'private, no-store',
            'X-LiteSpeed-Cache-Control' => 'no-cache',
            'Link' => '<'.$canonicalUrl.'>; rel="canonical"',
        ]);
        $response->setVary('Accept', false);

        return $response;
    }
}
