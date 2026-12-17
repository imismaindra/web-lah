<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Era;
use App\Models\Kategori;
use App\Models\Topik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LlmsTxtTest extends TestCase
{
    use RefreshDatabase;

    public function test_llms_txt_mengembalikan_markdown_valid_dan_halaman_utama(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('# '.config('app.name', 'Look at History'), false)
            ->assertSee('## Halaman Utama', false)
            ->assertSee(route('artikel.index'), false)
            ->assertSee(route('kategori.index'), false)
            ->assertSee(route('tentang'), false)
            ->assertSee(route('kontak'), false)
            ->assertSee('## Optional', false)
            ->assertSee(route('privasi'), false)
            ->assertSee(route('feed'), false)
            ->assertSee(route('sitemap'), false)
            ->assertDontSee('/admin/', false)
            ->assertDontSee('/login', false)
            ->assertDontSee('/register', false);
    }

    public function test_llms_txt_hanya_mencantumkan_taksonomi_dan_artikel_terbit_yang_terindeks(): void
    {
        $author = User::factory()->create();

        $kategoriAktif = Kategori::create([
            'nama' => 'Peradaban Kuno',
            'slug' => 'peradaban-kuno',
            'deskripsi' => 'Sejarah peradaban awal manusia.',
        ]);
        $kategoriKosong = Kategori::create([
            'nama' => 'Kategori Kosong',
            'slug' => 'kategori-kosong',
        ]);

        $eraAktif = Era::create([
            'nama' => 'Zaman Kuno',
            'slug' => 'zaman-kuno',
            'periode' => '3000 SM - 500 M',
            'deskripsi' => 'Era berdirinya kerajaan awal.',
            'urutan' => 1,
        ]);
        $eraKosong = Era::create([
            'nama' => 'Era Kosong',
            'slug' => 'era-kosong',
            'urutan' => 2,
        ]);

        $topikAktif = Topik::create([
            'nama' => 'Romawi',
            'slug' => 'romawi',
            'deskripsi' => 'Pembahasan sejarah Kekaisaran Romawi.',
            'urutan' => 1,
        ]);
        $topikKosong = Topik::create([
            'nama' => 'Topik Kosong',
            'slug' => 'topik-kosong',
            'urutan' => 2,
        ]);

        $pillar = Artikel::create([
            'kategori_id' => $kategoriAktif->id,
            'era_id' => $eraAktif->id,
            'user_id' => $author->id,
            'judul' => 'Sejarah Kekaisaran Romawi',
            'slug' => 'sejarah-kekaisaran-romawi',
            'ringkasan' => 'Panduan lengkap perjalanan Kekaisaran Romawi.',
            'konten' => '<p>Konten artikel pilar.</p>',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'is_pillar' => true,
            'views' => 500,
        ]);
        $pillar->topiks()->attach($topikAktif);

        $populer = Artikel::create([
            'kategori_id' => $kategoriAktif->id,
            'era_id' => $eraAktif->id,
            'user_id' => $author->id,
            'judul' => 'Misteri Perpustakaan Aleksandria',
            'slug' => 'misteri-perpustakaan-aleksandria',
            'ringkasan' => 'Kisah kebangkitan dan kehancuran Perpustakaan Aleksandria.',
            'konten' => '<p>Konten artikel populer.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_pillar' => false,
            'views' => 300,
        ]);

        Artikel::create([
            'kategori_id' => $kategoriKosong->id,
            'era_id' => $eraKosong->id,
            'user_id' => $author->id,
            'judul' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'konten' => '<p>Belum terbit.</p>',
            'status' => 'draft',
            'is_pillar' => true,
        ]);

        $noindexArtikel = Artikel::create([
            'kategori_id' => $kategoriKosong->id,
            'era_id' => $eraKosong->id,
            'user_id' => $author->id,
            'judul' => 'Artikel Tidak Diindeks',
            'slug' => 'artikel-tidak-diindeks',
            'konten' => '<p>Tidak untuk indeks.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'noindex' => true,
            'is_pillar' => true,
            'views' => 999,
        ]);
        $noindexArtikel->topiks()->attach($topikKosong);

        $response = $this->get(route('llms'));
        $content = $response->getContent();

        $response->assertOk()
            ->assertSee('## Kategori', false)
            ->assertSee(route('kategori.show', $kategoriAktif), false)
            ->assertDontSee(route('kategori.show', $kategoriKosong), false)
            ->assertSee('## Era Sejarah', false)
            ->assertSee(route('era.show', $eraAktif), false)
            ->assertDontSee(route('era.show', $eraKosong), false)
            ->assertSee('## Topik', false)
            ->assertSee(route('topik.show', $topikAktif), false)
            ->assertDontSee(route('topik.show', $topikKosong), false)
            ->assertSee('## Artikel Pilar', false)
            ->assertSee(route('artikel.show', $pillar), false)
            ->assertSee('## Artikel Populer', false)
            ->assertSee(route('artikel.show', $populer), false)
            ->assertDontSee('artikel-draft-rahasia', false)
            ->assertDontSee('artikel-tidak-diindeks', false);

        $this->assertSame(1, substr_count($content, route('artikel.show', $pillar)));
    }
}
