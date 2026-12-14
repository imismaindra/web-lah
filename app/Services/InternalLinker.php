<?php

namespace App\Services;

use App\Models\Artikel;
use App\Models\InternalLink;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class InternalLinker
{
    /**
     * @var array<string, string>
     */
    protected static array $keywordMap = [
        'Perjanjian Giyanti 1755' => 'perjanjian-giyanti-1755-sejarah-lengkap-pecahnya-kerajaan-mataram-islam',
        'Perjanjian Giyanti' => 'perjanjian-giyanti-1755-sejarah-lengkap-pecahnya-kerajaan-mataram-islam',
        'jaringan maritim Majapahit' => 'menelusuri-jaringan-maritim-majapahit-pusat-perdagangan-rempah-nusantara-arsip-1877',
        'maritim Majapahit' => 'menelusuri-jaringan-maritim-majapahit-pusat-perdagangan-rempah-nusantara-arsip-1877',
        'kerajaan Majapahit' => 'menelusuri-jaringan-maritim-majapahit-pusat-perdagangan-rempah-nusantara-arsip-1877',
        'Majapahit' => 'menelusuri-jaringan-maritim-majapahit-pusat-perdagangan-rempah-nusantara-arsip-1877',
        'Kekaisaran Romawi Barat' => 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi',
        'Kekaisaran Romawi' => 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi',
        'Romawi Kuno' => 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi',
        'kejatuhan Romawi' => 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi',
        'Karl Dönitz' => 'pemimpin-terakhir-nazi-jerman-mengapa-hitler-memilih-karl-donitz-saat-semuanya-sudah-berakhir',
        'Karl Donitz' => 'pemimpin-terakhir-nazi-jerman-mengapa-hitler-memilih-karl-donitz-saat-semuanya-sudah-berakhir',
        'ideologi fasis' => 'seberapa-bahayanya-ideologi-fasis-sejarah-dan-dampaknya',
        'fasisme' => 'seberapa-bahayanya-ideologi-fasis-sejarah-dan-dampaknya',
        'penjajah masuk Indonesia' => 'penjajah-masuk-indonesia-siapa-duluan-lewat-mana-dan-ngapain',
        'penjajahan Belanda' => 'penjajah-masuk-indonesia-siapa-duluan-lewat-mana-dan-ngapain',
        'bangsa Eropa ke Nusantara' => 'penjajah-masuk-indonesia-siapa-duluan-lewat-mana-dan-ngapain',
        'kedatangan bangsa Eropa' => 'penjajah-masuk-indonesia-siapa-duluan-lewat-mana-dan-ngapain',
        'Indonesia menjadi negara komunis' => 'bagaimana-jika-indonesia-menjadi-negara-komunis',
        'negara komunis' => 'bagaimana-jika-indonesia-menjadi-negara-komunis',
        'bom atom Hiroshima' => 'mengapa-hiroshima-dipilih-sebagai-target-bom-atom-pertama',
        'Hiroshima' => 'mengapa-hiroshima-dipilih-sebagai-target-bom-atom-pertama',
        'invasi Swiss' => 'mengapa-swiss-tidak-diserang-jerman-nazi',
        'netralitas Swiss' => 'mengapa-swiss-tidak-diserang-jerman-nazi',
        'evakuasi Dunkirk' => 'mengapa-jerman-membiarkan-pasukan-sekutu-melarikan-diri-dari-dunkirk',
        'Dunkirk' => 'mengapa-jerman-membiarkan-pasukan-sekutu-melarikan-diri-dari-dunkirk',
        'invasi Mongol ke Jawa' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'invasi Kekaisaran Mongol' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'Kekaisaran Mongol' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'pasukan Kubilai Khan' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'Kubilai Khan' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'Raden Wijaya' => 'mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan',
        'Perjanjian Sèvres' => 'perjanjian-sevres-pembagian-kekaisaran-ottoman',
        'Perjanjian Sevres' => 'perjanjian-sevres-pembagian-kekaisaran-ottoman',
        'pembagian Kekaisaran Ottoman' => 'perjanjian-sevres-pembagian-kekaisaran-ottoman',
        'Kekaisaran Ottoman' => 'perjanjian-sevres-pembagian-kekaisaran-ottoman',
        'Kesultanan Utsmaniyah' => 'perjanjian-sevres-pembagian-kekaisaran-ottoman',
        'Pax Romana' => 'dua-abad-kedamaian-pax-romana-yang-mengubah-wajah-peradaban-kuno',
        'Kaisar Augustus' => 'dua-abad-kedamaian-pax-romana-yang-mengubah-wajah-peradaban-kuno',
        'makam firaun Mesir Kuno' => 'mengapa-sebagian-besar-makam-firaun-mesir-kuno-ditemukan-kosong',
        'makam firaun' => 'mengapa-sebagian-besar-makam-firaun-mesir-kuno-ditemukan-kosong',
        'Lembah Para Raja' => 'mengapa-sebagian-besar-makam-firaun-mesir-kuno-ditemukan-kosong',
        'Pemberontakan Madiun 1948' => 'babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan',
        'Pemberontakan Madiun' => 'babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan',
        'Peristiwa Madiun 1948' => 'babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan',
        'Peristiwa Madiun' => 'babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan',
        'PKI Madiun' => 'babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan',
        'Krisis Abad Ketiga' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Krisis Abad ke-3' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Kaisar Aurelianus' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Aurelianus' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Kaisar Diokletianus' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Diokletianus' => 'bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran',
        'Papirus Abbott' => 'catatan-kuno-papirus-abbott-yang-mengungkap-komplotan-penjarah-makam-firaun',
        'penjarah makam firaun' => 'catatan-kuno-papirus-abbott-yang-mengungkap-komplotan-penjarah-makam-firaun',
        'penjarahan makam firaun' => 'catatan-kuno-papirus-abbott-yang-mengungkap-komplotan-penjarah-makam-firaun',
        'pasukan elit Janissari' => 'ketika-pasukan-elit-janissari-berubah-menjadi-beban-kerajaan-utsmaniyah',
        'pasukan Janissari' => 'ketika-pasukan-elit-janissari-berubah-menjadi-beban-kerajaan-utsmaniyah',
        'Janissari' => 'ketika-pasukan-elit-janissari-berubah-menjadi-beban-kerajaan-utsmaniyah',
        'Yenisari' => 'ketika-pasukan-elit-janissari-berubah-menjadi-beban-kerajaan-utsmaniyah',
        'makam Tutankhamun' => 'mengapa-hanya-makam-tutankhamun-yang-ditemukan-utuh-oleh-arkeolog',
        'Firaun Tutankhamun' => 'mengapa-hanya-makam-tutankhamun-yang-ditemukan-utuh-oleh-arkeolog',
        'Tutankhamun' => 'mengapa-hanya-makam-tutankhamun-yang-ditemukan-utuh-oleh-arkeolog',
        'Howard Carter' => 'mengapa-hanya-makam-tutankhamun-yang-ditemukan-utuh-oleh-arkeolog',
    ];

    public static function getKeywordMap(): array
    {
        try {
            $dbLinks = Cache::remember('internal_links_map', 3600, function () {
                if (! Schema::hasTable('internal_links')) {
                    return [];
                }

                return InternalLink::where('is_active', true)
                    ->with('artikel:id,slug')
                    ->orderByDesc('priority')
                    ->get()
                    ->filter(fn ($l) => $l->artikel && $l->artikel->slug)
                    ->pluck('artikel.slug', 'keyword')
                    ->toArray();
            });

            if (! empty($dbLinks)) {
                return array_merge(self::$keywordMap, $dbLinks);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return self::$keywordMap;
    }

    public static function link(string $html, ?Artikel $currentArticle = null, int $maxLinks = 4): string
    {
        if (empty(trim($html))) {
            return $html;
        }

        $map = self::getKeywordMap();

        // Only link to articles that are currently public and published.
        // This prevents stale hardcoded slugs, drafts, and deleted targets
        // from producing internal links that lead to unavailable pages.
        if (Schema::hasTable('artikels')) {
            $publishedSlugs = Artikel::published()
                ->whereIn('slug', array_values(array_unique($map)))
                ->pluck('slug')
                ->all();
            $availableTargets = array_fill_keys($publishedSlugs, true);

            $map = array_filter(
                $map,
                fn ($targetSlug) => isset($availableTargets[$targetSlug])
            );
        }

        if (empty($map)) {
            return $html;
        }

        $usedTargets = [];
        if ($currentArticle && $currentArticle->slug) {
            $usedTargets[$currentArticle->slug] = true;
        }

        foreach ($map as $targetSlug) {
            if (str_contains($html, '/artikel/'.$targetSlug)) {
                $usedTargets[$targetSlug] = true;
            }
        }

        $candidates = [];
        foreach ($map as $keyword => $targetSlug) {
            if (! isset($usedTargets[$targetSlug])) {
                $candidates[] = [
                    'keyword' => $keyword,
                    'slug' => $targetSlug,
                ];
            }
        }

        if (empty($candidates)) {
            return $html;
        }

        usort($candidates, fn ($a, $b) => mb_strlen($b['keyword']) <=> mb_strlen($a['keyword']));

        $parts = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $html;
        }

        $forbiddenTags = ['a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'figcaption', 'script', 'style', 'button'];
        $forbiddenStack = [];
        $addedCount = 0;

        for ($i = 0; $i < count($parts); $i++) {
            $part = $parts[$i];

            if ($i % 2 === 1) {
                if (preg_match('/^<\s*(\/)?\s*([a-zA-Z0-9]+)/u', $part, $match)) {
                    $isClosing = ! empty($match[1]);
                    $tagName = strtolower($match[2]);

                    if (in_array($tagName, $forbiddenTags, true)) {
                        if ($isClosing) {
                            if (! empty($forbiddenStack) && end($forbiddenStack) === $tagName) {
                                array_pop($forbiddenStack);
                            }
                        } else {
                            $forbiddenStack[] = $tagName;
                        }
                    }
                }
            } else {
                if (empty($forbiddenStack) && $addedCount < $maxLinks) {
                    foreach ($candidates as $candidate) {
                        $slug = $candidate['slug'];
                        if (isset($usedTargets[$slug])) {
                            continue;
                        }

                        $kw = preg_quote($candidate['keyword'], '/');
                        $pattern = '/(?<!\p{L})('.$kw.')(?!\p{L})/ui';

                        $subParts = preg_split('/(<a\b[^>]*>.*?<\/a>)/isu', $part, -1, PREG_SPLIT_DELIM_CAPTURE);
                        if ($subParts === false) {
                            continue;
                        }

                        $replaced = false;
                        for ($j = 0; $j < count($subParts); $j += 2) {
                            if (preg_match($pattern, $subParts[$j])) {
                                $url = url('/artikel/'.$slug);
                                $class = 'font-medium text-[#1e3a5f] underline decoration-[#1e3a5f]/40 underline-offset-4 transition hover:decoration-[#1e3a5f] dark:text-stone-200 dark:decoration-stone-400/40 dark:hover:text-white dark:hover:decoration-white';
                                $replacement = '<a href="'.$url.'" class="'.$class.'">$1</a>';

                                $subParts[$j] = preg_replace($pattern, $replacement, $subParts[$j], 1);
                                $replaced = true;
                                break;
                            }
                        }

                        if ($replaced) {
                            $part = implode('', $subParts);
                            $usedTargets[$slug] = true;
                            $addedCount++;

                            if ($addedCount >= $maxLinks) {
                                break;
                            }
                        }
                    }
                    $parts[$i] = $part;
                }
            }
        }

        return implode('', $parts);
    }
}
