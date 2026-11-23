<?php

namespace App\Services;

use App\Models\Artikel;
use DOMDocument;
use DOMXPath;

class SeoAudit
{
    /**
     * Run SEO audit checks against an article instance.
     *
     * @return array<int, array{level: 'ok'|'warn'|'error'|'info', msg: string}>
     */
    public function run(Artikel $artikel): array
    {
        $checks = [];
        $add = function (bool $ok, string $okMsg, string $badMsg, string $lvl = 'warn') use (&$checks): void {
            $checks[] = [
                'level' => $ok ? 'ok' : $lvl,
                'msg' => $ok ? $okMsg : $badMsg,
            ];
        };

        $title = trim((string) ($artikel->meta_title ?: $artikel->judul));
        $desc = trim((string) ($artikel->meta_description ?: $artikel->ringkasan));
        $keyword = mb_strtolower(trim((string) $artikel->focus_keyword));
        $content = (string) $artikel->konten;

        $titleLen = mb_strlen($title);
        $descLen = mb_strlen($desc);

        $add(
            $titleLen >= 30 && $titleLen <= 60,
            "Panjang title baik ({$titleLen} karakter)",
            "Title sebaiknya 30–60 karakter (saat ini {$titleLen})"
        );

        $add(
            $descLen >= 120 && $descLen <= 160,
            "Panjang meta description baik ({$descLen} karakter)",
            "Meta description sebaiknya 120–160 karakter (saat ini {$descLen})"
        );

        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><body>'.$content.'</body>');
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $bodyText = mb_strtolower(trim($dom->textContent ?? ''));
        preg_match_all('/\p{L}[\p{L}\p{N}\'’-]*/u', $bodyText, $words);
        $wordCount = count($words[0] ?? []);

        $add(
            $wordCount >= 800,
            "Jumlah kata memadai ({$wordCount} kata)",
            "Jumlah kata {$wordCount} (< 800 kata), pertimbangkan menambah isi",
            'info'
        );

        if ($keyword !== '') {
            $firstParagraph = mb_strtolower(trim($xpath->evaluate('string((//p)[1])') ?: ''));
            $titleLower = mb_strtolower($title);
            $slugLower = mb_strtolower((string) $artikel->slug);
            $descLower = mb_strtolower($desc);
            $kwSlug = str_replace(' ', '-', $keyword);

            $add(str_contains($titleLower, $keyword), 'Kata kunci ada di title', 'Kata kunci belum ada di title');
            $add(str_contains($slugLower, $kwSlug), 'Kata kunci ada di slug', 'Kata kunci belum ada di slug', 'info');
            $add(str_contains($descLower, $keyword), 'Kata kunci ada di meta description', 'Kata kunci belum ada di meta description');
            $add(str_contains($firstParagraph, $keyword), 'Kata kunci ada di paragraf pertama', 'Kata kunci belum ada di paragraf pertama');

            $h2Nodes = $xpath->query('//h2');
            $h2Texts = [];
            foreach ($h2Nodes as $node) {
                $h2Texts[] = $node->textContent;
            }
            $allH2 = mb_strtolower(implode(' ', $h2Texts));
            $add(str_contains($allH2, $keyword), 'Kata kunci ada di minimal satu H2', 'Kata kunci belum ada di H2 mana pun', 'info');
        } else {
            $checks[] = [
                'level' => 'info',
                'msg' => 'Isi kata kunci utama agar audit relevansi kata kunci aktif',
            ];
        }

        $add(! str_contains($content, 'data:image/'), 'Tidak ada gambar base64 di konten', 'Ada gambar base64 di isi konten', 'error');
        $add($xpath->query('//h1')->length === 0, 'Tidak ada H1 di dalam isi artikel', 'Ada H1 di dalam isi konten (H1 sudah dipakai judul)', 'error');

        $emptyAltCount = 0;
        foreach ($xpath->query('//img') as $imgNode) {
            $alt = trim($imgNode->getAttribute('alt') ?? '');
            if ($alt === '') {
                $emptyAltCount++;
            }
        }
        $add($emptyAltCount === 0, 'Semua gambar di artikel memiliki alt text', "Terdapat {$emptyAltCount} gambar tanpa alt text", 'error');

        if ($artikel->gambar) {
            $hasCoverAlt = filled($artikel->cover_alt);
            $add($hasCoverAlt, 'Cover memiliki alt text', 'Gambar cover belum memiliki alt text', 'warn');
        }

        $internalLinks = 0;
        $longAnchors = 0;
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        foreach ($xpath->query('//a[@href]') as $linkNode) {
            $href = trim($linkNode->getAttribute('href') ?? '');
            $isInternal = str_starts_with($href, '/')
                || (! empty($appHost) && str_contains($href, (string) $appHost));

            if ($isInternal) {
                $internalLinks++;
                $anchorText = trim($linkNode->textContent ?? '');
                $wordsInAnchor = preg_split('/\s+/u', $anchorText, -1, PREG_SPLIT_NO_EMPTY);
                if (count($wordsInAnchor) > 6) {
                    $longAnchors++;
                }
            }
        }

        $add($internalLinks >= 3, "Internal link memadai ({$internalLinks})", "Internal link baru {$internalLinks} (target minimal 3)");
        $add($longAnchors === 0, 'Anchor internal link ringkas (<= 6 kata)', "Terdapat {$longAnchors} anchor internal terlalu panjang (> 6 kata)");

        $hasReferences = filled($artikel->references) && is_array($artikel->references) && count($artikel->references) > 0;
        $add($hasReferences, 'Referensi terisi', 'Belum ada referensi tercatat di metadata', 'info');

        return $checks;
    }
}
