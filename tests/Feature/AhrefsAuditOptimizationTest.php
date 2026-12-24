<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\Topik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AhrefsAuditOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_render_meta_description(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $path) {
            $response = $this->get($path);
            $response->assertOk();

            preg_match('/<meta name="description" content="([^"]+)">/', $response->getContent(), $matches);
            $this->assertNotEmpty($matches[1] ?? null, "Missing meta description on {$path}");
            $this->assertGreaterThanOrEqual(100, mb_strlen($matches[1]));
            $this->assertLessThanOrEqual(155, mb_strlen($matches[1]));
        }
    }

    public function test_taxonomy_and_author_pages_normalize_short_meta_descriptions(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Arkeologi & Warisan',
            'slug' => 'arkeologi-warisan',
            'deskripsi' => 'Penemuan arkeologis, situs, dan warisan budaya.',
        ]);

        $topik = Topik::create([
            'nama' => 'Kekaisaran Mongol',
            'slug' => 'kekaisaran-mongol',
            'deskripsi' => 'Ekspansi Genghis Khan dan kekaisaran terluas sepanjang sejarah.',
            'urutan' => 1,
        ]);

        $user = User::factory()->create();
        $penulis = Penulis::create([
            'user_id' => $user->id,
            'nama' => 'Alan',
            'slug' => 'alan',
            'bio' => null,
        ]);

        foreach ([
            route('kategori.show', $kategori),
            route('topik.show', $topik),
            route('penulis.show', $penulis),
        ] as $url) {
            $response = $this->get($url);
            $response->assertOk();

            preg_match('/<meta name="description" content="([^"]+)">/', $response->getContent(), $matches);
            $description = html_entity_decode($matches[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');

            $this->assertGreaterThanOrEqual(110, mb_strlen($description), "Meta description too short on {$url}: {$description}");
            $this->assertLessThanOrEqual(155, mb_strlen($description), "Meta description too long on {$url}: {$description}");
        }
    }

    public function test_navigation_has_no_nofollow_on_internal_links(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertDoesNotMatchRegularExpression('/href="[^"]*\/login"[^>]*rel="nofollow"/', $html);
        $this->assertDoesNotMatchRegularExpression('/href="[^"]*\/cari"[^>]*rel="nofollow"/', $html);
    }

    public function test_public_response_cache_serves_bots_and_invalidates_on_update(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Sejarah Dunia',
            'slug' => 'sejarah-dunia',
            'deskripsi' => 'Kumpulan artikel sejarah dunia dan peristiwa besar.',
        ]);

        $author = User::factory()->create();
        $artikel = Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $author->id,
            'judul' => 'Judul Awal Cache Bot',
            'konten' => '<p>Konten artikel awal untuk pengujian cache bot.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $firstResponse = $this->withHeader('User-Agent', 'AhrefsBot/7.0')
            ->get(route('artikel.show', $artikel));

        $firstResponse->assertOk()
            ->assertSee('Judul Awal Cache Bot');
        $this->assertStringContainsString('public', (string) $firstResponse->headers->get('Cache-Control'));
        $this->assertSame('public, max-age=3600', $firstResponse->headers->get('X-LiteSpeed-Cache-Control'));
        $this->assertSame('public', $firstResponse->headers->get('X-LiteSpeed-Tag'));
        $this->assertEmpty($firstResponse->headers->getCookies());

        $artikel->update(['judul' => 'Judul Baru Setelah Invalidasi']);

        $secondResponse = $this->withHeader('User-Agent', 'ChatGPT-User/1.0')
            ->get(route('artikel.show', $artikel));

        $secondResponse->assertOk()
            ->assertSee('Judul Baru Setelah Invalidasi');
    }

    public function test_serialized_cache_store_handles_repeated_requests_without_incomplete_class_errors(): void
    {
        config([
            'cache.default' => 'file',
            'cache.serializable_classes' => false,
        ]);
        Cache::store('file')->clear();

        $kategori = Kategori::create([
            'nama' => 'Peradaban Kuno',
            'slug' => 'peradaban-kuno',
            'deskripsi' => 'Kumpulan artikel peradaban kuno dunia.',
        ]);

        $author = User::factory()->create();
        $artikel = Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $author->id,
            'judul' => 'Artikel Uji Serialisasi Cache',
            'konten' => '<p>Konten artikel uji serialisasi cache produksi.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $urls = [
            '/',
            route('tentang'),
            route('kategori.index'),
            route('kategori.show', $kategori),
            route('artikel.show', $artikel),
            route('sitemap'),
            route('feed'),
            route('llms'),
        ];

        // First pass populates serialized file cache; second pass reads & unserializes with allowed_classes=false.
        foreach ([1, 2] as $pass) {
            foreach ($urls as $url) {
                $this->get($url)->assertOk();
                $this->withHeader('User-Agent', 'AhrefsBot/7.0')->get($url)->assertOk();
            }
        }
    }
}
