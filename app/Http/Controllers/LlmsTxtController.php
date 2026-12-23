<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Era;
use App\Models\Kategori;
use App\Models\Topik;
use App\Support\PublicCache;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        $content = PublicCache::remember('llms.txt', 1800, fn () => $this->renderContent());

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    private function renderContent(): string
    {
        $indexableArticles = fn ($query) => $query->published()->where('noindex', false);

        $kategoris = Kategori::query()
            ->whereHas('artikel', $indexableArticles)
            ->withCount(['artikel' => $indexableArticles])
            ->orderByDesc('artikel_count')
            ->get();

        $eras = Era::query()
            ->whereHas('artikel', $indexableArticles)
            ->orderBy('urutan')
            ->get();

        $topiks = Topik::query()
            ->whereHas('artikel', $indexableArticles)
            ->orderBy('urutan')
            ->get();

        $pillarArtikels = Artikel::query()
            ->published()
            ->where('noindex', false)
            ->pillars()
            ->latest('published_at')
            ->take(20)
            ->get();

        $popularArtikels = Artikel::query()
            ->published()
            ->where('noindex', false)
            ->when(
                $pillarArtikels->isNotEmpty(),
                fn ($query) => $query->whereNotIn('id', $pillarArtikels->pluck('id'))
            )
            ->orderByDesc('views')
            ->latest('published_at')
            ->take(10)
            ->get();

        $siteName = config('app.name', 'Look at History');

        $sections = [
            '# '.$siteName,
            '> Blog sejarah dunia berbahasa Indonesia yang menyajikan peristiwa, tokoh, dan peradaban masa lalu secara ringkas, akurat, dan mudah dipahami.',
            'Look at History adalah media sejarah berbahasa Indonesia yang mengulas sejarah dunia dan Nusantara berdasarkan riset sumber serta pemeriksaan fakta. Konten situs disusun menurut kategori, era sejarah, topik, dan artikel pilar.',
        ];

        $sections[] = $this->formatSection('Halaman Utama', [
            $this->formatLink('Beranda', url('/'), 'Halaman depan berisi artikel terbaru, pilihan populer, kategori sorotan, dan linimasa era sejarah.'),
            $this->formatLink('Semua Artikel', route('artikel.index'), 'Indeks seluruh artikel sejarah yang dapat disaring menurut kategori, era, dan topik.'),
            $this->formatLink('Indeks Kategori', route('kategori.index'), 'Daftar kategori sejarah beserta artikel terbaru di setiap kategori.'),
            $this->formatLink('Tentang Redaksi', route('tentang'), 'Profil Look at History, asal-usul, proses penulisan, dan prinsip editorial.'),
            $this->formatLink('Kontak', route('kontak'), 'Formulir untuk menghubungi redaksi Look at History.'),
        ]);

        if ($kategoris->isNotEmpty()) {
            $sections[] = $this->formatSection(
                'Kategori',
                $kategoris->map(fn (Kategori $kategori) => $this->formatLink(
                    $kategori->nama,
                    route('kategori.show', $kategori),
                    $kategori->deskripsi ?: sprintf('Kumpulan %d artikel dalam kategori %s.', $kategori->artikel_count, $kategori->nama),
                ))->all()
            );
        }

        if ($eras->isNotEmpty()) {
            $sections[] = $this->formatSection(
                'Era Sejarah',
                $eras->map(function (Era $era) {
                    $detail = collect([$era->periode, $this->cleanText($era->deskripsi)])
                        ->filter()
                        ->implode(' — ');

                    return $this->formatLink($era->nama, route('era.show', $era), $detail ?: null);
                })->all()
            );
        }

        if ($topiks->isNotEmpty()) {
            $sections[] = $this->formatSection(
                'Topik',
                $topiks->map(fn (Topik $topik) => $this->formatLink(
                    $topik->nama,
                    route('topik.show', $topik),
                    $topik->deskripsi,
                ))->all()
            );
        }

        if ($pillarArtikels->isNotEmpty()) {
            $sections[] = $this->formatSection(
                'Artikel Pilar',
                $pillarArtikels->map(fn (Artikel $artikel) => $this->formatLink(
                    $artikel->judul,
                    route('artikel.show', $artikel),
                    $artikel->ringkasan ?: $artikel->meta_description,
                ))->all()
            );
        }

        if ($popularArtikels->isNotEmpty()) {
            $sections[] = $this->formatSection(
                'Artikel Populer',
                $popularArtikels->map(fn (Artikel $artikel) => $this->formatLink(
                    $artikel->judul,
                    route('artikel.show', $artikel),
                    $artikel->ringkasan ?: $artikel->meta_description,
                ))->all()
            );
        }

        $sections[] = $this->formatSection('Optional', [
            $this->formatLink('Kebijakan Privasi', route('privasi'), 'Ketentuan pengelolaan privasi dan data pengunjung.'),
            $this->formatLink('RSS Feed', route('feed'), 'Umpan RSS berisi 20 artikel terbaru.'),
            $this->formatLink('Sitemap XML', route('sitemap'), 'Peta situs XML lengkap seluruh halaman publik.'),
            $this->formatLink('Instagram @lookathistory', 'https://www.instagram.com/lookathistory/', 'Kanal Instagram resmi Look at History.'),
        ]);

        return implode("\n\n", $sections)."\n";
    }

    /**
     * @param  array<int, string>  $items
     */
    private function formatSection(string $heading, array $items): string
    {
        return "## {$heading}\n".implode("\n", $items);
    }

    private function formatLink(string $title, string $url, ?string $description = null): string
    {
        $safeTitle = str_replace(['[', ']'], ['\[', '\]'], $this->cleanText($title) ?? $title);
        $cleanDescription = $this->cleanText($description);

        if ($cleanDescription === null) {
            return "- [{$safeTitle}]({$url})";
        }

        return "- [{$safeTitle}]({$url}): ".Str::limit($cleanDescription, 180);
    }

    private function cleanText(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $cleaned = trim((string) preg_replace('/\s+/', ' ', strip_tags($text)));

        return $cleaned === '' ? null : $cleaned;
    }
}
