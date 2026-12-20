<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Pageview;
use App\Models\Topik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class P2FiturTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'penulis']);
    }

    private function makeUser(string $role = 'penulis'): User
    {
        $user = User::factory()->create([
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function createArtikel(array $attributes = []): Artikel
    {
        $kategori = Kategori::firstOrCreate(
            ['slug' => 'sejarah-dunia'],
            ['nama' => 'Sejarah Dunia', 'deskripsi' => 'Deskripsi']
        );
        $author = $this->makeUser('penulis');

        return Artikel::create(array_merge([
            'kategori_id' => $kategori->id,
            'user_id' => $author->id,
            'judul' => 'Revolusi Industri dan Peradaban',
            'konten' => str_repeat('kata ', 450),
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $attributes));
    }

    public function test_ga4_tag_dirender_dengan_measurement_id_dari_konfigurasi(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-1TZSDZL104']);

        $html = view('partials.seo', [
            'title' => 'Pengujian GA4',
            'url' => 'https://lookathistory.web.id/pengujian',
        ])->render();

        $this->assertStringContainsString('googletagmanager.com/gtag/js?id=G-1TZSDZL104', $html);
        $this->assertStringContainsString('gtag(\'config\', "G-1TZSDZL104")', $html);
    }

    public function test_ga4_tetap_dirender_pada_halaman_publik_noindex(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-1TZSDZL104']);

        $html = view('partials.seo', [
            'title' => 'Hasil Pencarian',
            'url' => 'https://lookathistory.web.id/cari',
            'noindex' => true,
        ])->render();

        $this->assertStringContainsString('googletagmanager.com/gtag/js?id=G-1TZSDZL104', $html);
    }

    public function test_ga4_tidak_dirender_pada_halaman_pratinjau(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-1TZSDZL104']);

        $html = view('partials.seo', [
            'title' => 'Pratinjau',
            'url' => 'https://lookathistory.web.id/pratinjau',
            'noindex' => true,
            'isPreview' => true,
        ])->render();

        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $html);
    }

    public function test_ga4_event_tracking_disediakan_untuk_event_interaksi(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-1TZSDZL104']);

        $html = view('partials.seo', [
            'title' => 'Pengujian event',
            'url' => 'https://lookathistory.web.id/pengujian',
        ])->render();

        $this->assertStringContainsString('window.trackGa4Event', $html);
        $this->assertStringContainsString("window.gtag('event', 'search',", $html);
        $this->assertStringContainsString('search_term: searchTerm', $html);
        $this->assertStringContainsString('event.preventDefault()', $html);
        $this->assertStringContainsString('event_callback: continueSearch', $html);
        $this->assertStringContainsString('event_timeout: 800', $html);
        $this->assertStringContainsString('window.setTimeout(continueSearch, 1000)', $html);
    }

    public function test_halaman_pencarian_mengaktifkan_atribut_tracking_ga4(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-1TZSDZL104']);

        $response = $this->get(route('search', ['q' => 'sejarah']));

        $response->assertOk()
            ->assertSee('data-ga4-search', false)
            ->assertSee('googletagmanager.com/gtag/js?id=G-1TZSDZL104', false);
    }

    public function test_ga4_tidak_dirender_jika_measurement_id_tidak_dikonfigurasi(): void
    {
        config(['services.google_analytics.measurement_id' => null]);

        $html = view('partials.seo', [
            'title' => 'Halaman tanpa GA4',
            'url' => 'https://lookathistory.web.id/tanpa-ga4',
        ])->render();

        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $html);
        $this->assertStringNotContainsString("gtag('config'", $html);
    }

    public function test_reading_time_dihitung_otomatis_dan_tersimpan_di_database(): void
    {
        $artikel = $this->createArtikel([
            'konten' => str_repeat('sejarah masa lalu bangsa ', 100), // 400 kata => 2 menit
        ]);

        $this->assertSame(2, $artikel->fresh()->reading_time);

        $artikel->update([
            'konten' => str_repeat('kata pendek ', 30), // 60 kata => 1 menit
        ]);

        $this->assertSame(1, $artikel->fresh()->reading_time);
    }

    public function test_heading_komponen_ui_tidak_mengganggu_hierarki_heading_artikel(): void
    {
        $artikel = $this->createArtikel([
            'konten' => '<h2>Pertahanan Swiss</h2><p>Isi pembahasan pertama.</p><h2>Rencana Invasi</h2><p>Isi pembahasan kedua.</p>',
        ]);

        $response = $this->get(route('artikel.show', $artikel));

        $response->assertOk()
            ->assertSee('<h2>Pertahanan Swiss</h2>', false)
            ->assertSee('<h2>Rencana Invasi</h2>', false)
            ->assertSee('<span class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">Daftar Isi</span>', false)
            ->assertSee('<p class="font-serif text-base font-bold">Tidak Ketinggalan Cerita</p>', false)
            ->assertDontSee('<h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">Daftar Isi</h2>', false)
            ->assertDontSee('<h2 class="font-serif text-base font-bold">Tidak Ketinggalan Cerita</h2>', false);
    }

    public function test_pengunjung_valid_menambah_views_dan_tercatat_di_tabel_pageviews(): void
    {
        $artikel = $this->createArtikel();
        $originalUpdatedAt = $artikel->updated_at->copy();

        $response = $this->withServerVariables([
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36',
        ])->get(route('artikel.show', $artikel));

        $response->assertOk();
        $this->assertSame(1, $artikel->fresh()->views);
        $this->assertTrue($originalUpdatedAt->equalTo($artikel->fresh()->updated_at));
        $this->assertDatabaseHas('pageviews', [
            'artikel_id' => $artikel->id,
        ]);
    }

    public function test_sitemap_hanya_memuat_kategori_dengan_artikel_publikasi(): void
    {
        $artikel = $this->createArtikel();
        $emptyCategory = Kategori::create([
            'nama' => 'Kategori Kosong',
            'deskripsi' => 'Kategori tanpa artikel publik.',
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('kategori.show', $artikel->kategori), false)
            ->assertDontSee(route('kategori.show', $emptyCategory), false);

        $xmlContent = $response->getContent();
        $aboutLoc = preg_quote(route('tentang'), '/');
        $articleLoc = preg_quote(route('artikel.show', $artikel), '/');

        $this->assertMatchesRegularExpression(
            '/<loc>'.$aboutLoc.'<\\/loc>\\s*<changefreq>/',
            $xmlContent
        );
        $this->assertMatchesRegularExpression(
            '/<loc>'.$articleLoc.'<\\/loc>\\s*<lastmod>/',
            $xmlContent
        );
    }

    public function test_bot_crawler_tidak_menambah_views_dan_tidak_dicatat_di_pageviews(): void
    {
        $artikel = $this->createArtikel();

        $botUserAgents = [
            'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
            'curl/7.88.1',
            'python-requests/2.31.0',
            'Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)',
        ];

        foreach ($botUserAgents as $botAgent) {
            $response = $this->withServerVariables([
                'HTTP_USER_AGENT' => $botAgent,
            ])->get(route('artikel.show', $artikel));

            $response->assertOk();
        }

        $this->assertSame(0, $artikel->fresh()->views);
        $this->assertSame(0, Pageview::count());
    }

    public function test_refresh_berulang_dalam_sesi_tidak_menggandakan_view(): void
    {
        $artikel = $this->createArtikel();

        $session = [];

        for ($i = 0; $i < 3; $i++) {
            $response = $this->withSession($session)
                ->withServerVariables([
                    'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36',
                ])
                ->get(route('artikel.show', $artikel));

            $response->assertOk();
            $session = session()->all();
        }

        $this->assertSame(1, $artikel->fresh()->views);
        $this->assertSame(1, Pageview::where('artikel_id', $artikel->id)->count());
    }

    public function test_artikel_terjadwal_dan_draft_tidak_dapat_diakses_publik(): void
    {
        $scheduled = $this->createArtikel([
            'judul' => 'Artikel Masa Depan',
            'status' => 'scheduled',
            'published_at' => now()->addDays(3),
        ]);

        $draft = $this->createArtikel([
            'judul' => 'Artikel Masih Konsep',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('artikel.show', $scheduled))->assertNotFound();
        $this->get(route('artikel.show', $draft))->assertNotFound();
    }

    public function test_penulis_dan_admin_dapat_melihat_pratinjau_draft_dan_scheduled_tanpa_menaikkan_view(): void
    {
        $author = $this->makeUser('penulis');
        $artikel = $this->createArtikel([
            'user_id' => $author->id,
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->actingAs($author)->get(route('artikel.show', $artikel));

        $response->assertOk();
        $response->assertSee('Mode Pratinjau');
        $this->assertSame(0, $artikel->fresh()->views);
        $this->assertSame(0, Pageview::count());

        $previewResponse = $this->actingAs($author)->get(route('admin.artikel.preview', $artikel));
        $previewResponse->assertOk();
        $previewResponse->assertSee('Mode Pratinjau');
    }

    public function test_command_publish_scheduled_menerbitkan_artikel_yang_waktunya_tiba(): void
    {
        Carbon::setTestNow('2026-10-29 10:00:00');

        $artikelAkanTerbit = $this->createArtikel([
            'judul' => 'Artikel Terbit Sekarang',
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
        ]);

        $artikelBelumWaktunya = $this->createArtikel([
            'judul' => 'Artikel Terbit Nanti',
            'status' => 'scheduled',
            'published_at' => now()->addHour(),
        ]);

        $this->artisan('artikel:publish-scheduled')
            ->assertSuccessful();

        $this->assertSame('published', $artikelAkanTerbit->fresh()->status);
        $this->assertSame('scheduled', $artikelBelumWaktunya->fresh()->status);
        $this->assertTrue(Artikel::published()->where('id', $artikelAkanTerbit->id)->exists());
        $this->assertFalse(Artikel::published()->where('id', $artikelBelumWaktunya->id)->exists());

        Carbon::setTestNow();
    }

    public function test_admin_bisa_membuat_artikel_terjadwal(): void
    {
        $admin = $this->makeUser('admin');
        $kategori = Kategori::firstOrCreate(
            ['slug' => 'sejarah-kuno'],
            ['nama' => 'Sejarah Kuno', 'deskripsi' => 'Deskripsi']
        );

        $waktuJadwal = now()->addDays(2)->format('Y-m-d\TH:i');

        $response = $this->actingAs($admin)->post(route('admin.artikel.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Penemuan Kota Kuno',
            'konten' => '<p>Konten sejarah kota kuno yang sangat panjang.</p>',
            'status' => 'scheduled',
            'published_at' => $waktuJadwal,
        ]);

        $response->assertRedirect(route('admin.artikel.index'));

        $artikel = Artikel::where('judul', 'Penemuan Kota Kuno')->firstOrFail();
        $this->assertSame('scheduled', $artikel->status);
        $this->assertNotNull($artikel->published_at);
        $this->assertSame(1, $artikel->reading_time);
    }

    public function test_pengunjung_bisa_berkomentar_di_artikel_terjadwal_yang_sudah_tayang(): void
    {
        $artikel = $this->createArtikel([
            'judul' => 'Artikel Terjadwal Sudah Tayang',
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
        ]);

        $this->post('/artikel/'.$artikel->slug.'/komentar', [
            'nama' => 'Budi',
            'isi' => 'Komentar pada artikel terjadwal.',
        ])->assertRedirect();

        $this->assertDatabaseHas('komentars', [
            'artikel_id' => $artikel->id,
            'nama' => 'Budi',
            'isi' => 'Komentar pada artikel terjadwal.',
        ]);
    }

    public function test_admin_index_mengubah_status_artikel_terjadwal_yang_sudah_waktunya(): void
    {
        $admin = $this->makeUser('admin');
        $artikel = $this->createArtikel([
            'judul' => 'Artikel Terjadwal Belum Diconvert',
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
        ]);

        $this->actingAs($admin)->get(route('admin.artikel.index'))->assertOk();

        $this->assertSame('published', $artikel->fresh()->status);
    }

    public function test_artikel_diurutkan_berdasarkan_published_at(): void
    {
        $artikelLamaTapiBaruTerbit = $this->createArtikel([
            'judul' => 'Artikel Dibuat Dulu Terbit Terkini',
            'created_at' => now()->subDays(10),
            'published_at' => now(),
            'status' => 'published',
        ]);

        $artikelBaruTapiTerbitDulu = $this->createArtikel([
            'judul' => 'Artikel Dibuat Kemarin Terbit Kemarin',
            'created_at' => now()->subDay(),
            'published_at' => now()->subDay(),
            'status' => 'published',
        ]);

        $response = $this->get(route('artikel.index'));
        $response->assertOk();
        $response->assertSeeInOrder([
            'Artikel Dibuat Dulu Terbit Terkini',
            'Artikel Dibuat Kemarin Terbit Kemarin',
        ]);
    }

    public function test_sitemap_hanya_memuat_topik_dengan_artikel_publikasi(): void
    {
        $artikel = $this->createArtikel();
        $topikTerisi = Topik::create([
            'nama' => 'Topik Terisi',
            'deskripsi' => 'Topik dengan artikel publik.',
        ]);
        $artikel->topiks()->attach($topikTerisi);
        $topikKosong = Topik::create([
            'nama' => 'Topik Kosong',
            'deskripsi' => 'Topik tanpa artikel publik.',
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertSee(route('topik.show', $topikTerisi), false)
            ->assertDontSee(route('topik.show', $topikKosong), false);
    }

    public function test_topik_kosong_tidak_muncul_di_daftar_topik_publik(): void
    {
        $artikel = $this->createArtikel();
        $topikTerisi = Topik::create([
            'nama' => 'Topik Berisi',
            'deskripsi' => 'Topik dengan artikel.',
        ]);
        $artikel->topiks()->attach($topikTerisi);
        Topik::create([
            'nama' => 'Topik Tanpa Artikel',
            'deskripsi' => 'Topik kosong.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Topik Berisi')
            ->assertDontSee('Topik Tanpa Artikel');

        $this->get(route('artikel.index'))
            ->assertOk()
            ->assertSee('Topik Berisi')
            ->assertDontSee('Topik Tanpa Artikel');

        $this->get(route('search', ['q' => 'Revolusi Industri']))
            ->assertOk()
            ->assertViewHas('topiks', function ($topiks) use ($topikTerisi) {
                return $topiks->contains('id', $topikTerisi->id)
                    && ! $topiks->contains('nama', 'Topik Tanpa Artikel');
            });
    }

    public function test_taxonomy_pagination_uses_self_referencing_canonical(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Kategori Pagination',
            'deskripsi' => 'Kategori untuk pengujian pagination.',
        ]);
        $topik = Topik::create([
            'nama' => 'Topik Pagination',
            'deskripsi' => 'Topik untuk pengujian pagination.',
        ]);

        for ($index = 1; $index <= 10; $index++) {
            $artikel = $this->createArtikel([
                'judul' => 'Artikel Pagination '.$index,
                'kategori_id' => $kategori->id,
            ]);
            $artikel->topiks()->attach($topik);
        }

        $this->get(route('kategori.show', $kategori).'?page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('kategori.show', $kategori).'?page=2">', false);

        $this->get(route('topik.show', $topik).'?page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('topik.show', $topik).'?page=2">', false);
    }

    public function test_kategori_dan_topik_kosong_merender_noindex(): void
    {
        $kategoriKosong = Kategori::create([
            'nama' => 'Arkeologi Kosong',
            'deskripsi' => 'Deskripsi',
        ]);
        $topikKosong = Topik::create([
            'nama' => 'Topik Kosong',
            'deskripsi' => 'Deskripsi',
        ]);

        $this->get(route('kategori.show', $kategoriKosong))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);

        $this->get(route('topik.show', $topikKosong))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);

        $artikel = $this->createArtikel();

        $this->get(route('kategori.show', $artikel->kategori))
            ->assertOk()
            ->assertSee('name="robots" content="index, follow', false);
    }

    public function test_filtered_article_index_uses_noindex_and_canonical_without_page_parameter(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Kategori Filter',
            'deskripsi' => 'Kategori untuk pengujian filter artikel.',
        ]);

        for ($index = 1; $index <= 10; $index++) {
            $this->createArtikel([
                'judul' => 'Artikel Filter '.$index,
                'kategori_id' => $kategori->id,
            ]);
        }

        $this->get(route('artikel.index', ['kategori' => $kategori->slug, 'page' => 2]))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="'.route('artikel.index').'">', false)
            ->assertDontSee('<link rel="canonical" href="'.route('artikel.index').'?page=2">', false);

        $this->get(route('artikel.index').'?page=2')
            ->assertOk()
            ->assertSee('<meta name="robots" content="index, follow', false)
            ->assertSee('<link rel="canonical" href="'.route('artikel.index').'?page=2">', false);
    }

    public function test_tabel_di_konten_artikel_dibungkus_wadah_responsif_dan_pratinjau_tidak_menimpa_header(): void
    {
        $author = $this->makeUser('penulis');
        $artikel = $this->createArtikel([
            'user_id' => $author->id,
            'status' => 'draft',
            'published_at' => null,
            'konten' => '<p>Pembuka</p><table><tbody><tr><td><strong>Tanggal</strong></td><td><strong>Peristiwa</strong></td></tr><tr><td>1965</td><td>Krisis</td></tr></tbody></table><p>Penutup</p>',
        ]);

        $response = $this->actingAs($author)->get(route('admin.artikel.preview', $artikel));

        $response->assertOk()
            ->assertSee('<div class="article-table-block"><div class="article-table-frame"><div class="article-table-wrap"><table>', false)
            ->assertSee('Mode Pratinjau:', false)
            ->assertSee('<header class="z-20 border-b border-stone-200/80 dark:border-white/[0.06] bg-[#faf9f7]/80 dark:bg-[#0f0f0e]/80 backdrop-blur-xl relative">', false);
    }
}
