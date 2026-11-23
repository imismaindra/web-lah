<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Era;
use App\Models\Kategori;
use App\Models\Topik;
use App\Models\User;
use App\Services\InternalLinker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoBreadcrumbInternalLinkTest extends TestCase
{
    use RefreshDatabase;

    private function createArtikel(array $attributes = []): Artikel
    {
        $kategori = Kategori::firstOrCreate(
            ['slug' => 'seo-regression-test'],
            ['nama' => 'SEO Regression Test', 'deskripsi' => 'Kategori pengujian SEO.']
        );
        $author = User::factory()->create();

        return Artikel::create(array_merge([
            'kategori_id' => $kategori->id,
            'user_id' => $author->id,
            'judul' => 'Artikel Pengujian SEO',
            'konten' => '<p>Konten pengujian internal linking.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $attributes));
    }

    public function test_article_breadcrumb_visible_and_jsonld_are_consistent(): void
    {
        $artikel = $this->createArtikel([
            'judul' => 'Judul Pengujian Breadcrumb',
        ]);

        $response = $this->get(route('artikel.show', $artikel));

        $response->assertOk()
            ->assertSee('<span itemprop="name">Beranda</span>', false)
            ->assertSee('<span itemprop="name">Artikel</span>', false)
            ->assertSee('<span itemprop="name">SEO Regression Test</span>', false)
            ->assertSee('<span itemprop="name">Judul Pengujian Breadcrumb</span>', false)
            ->assertSee('"name":"Artikel"', false)
            ->assertSee('"name":"SEO Regression Test"', false)
            ->assertSee('"name":"Judul Pengujian Breadcrumb"', false);
    }

    public function test_internal_linker_only_links_to_existing_published_articles(): void
    {
        $targetSlug = 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi';
        $this->createArtikel([
            'judul' => 'Keruntuhan Kekaisaran Romawi',
            'slug' => $targetSlug,
        ]);

        $html = '<p>Kekaisaran Romawi menjadi salah satu pembahasan dalam artikel ini.</p>';
        $result = InternalLinker::link($html, new Artikel(['slug' => 'artikel-sumber']));

        $this->assertStringContainsString($targetSlug, $result);
    }

    public function test_internal_linker_omits_draft_and_missing_article_targets(): void
    {
        $draftSlug = 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi';
        $this->createArtikel([
            'judul' => 'Artikel Romawi Draft',
            'slug' => $draftSlug,
            'status' => 'draft',
            'published_at' => null,
        ]);

        $html = '<p>Kekaisaran Romawi dan netralitas Swiss dibahas di sini.</p>';
        $result = InternalLinker::link($html, new Artikel(['slug' => 'artikel-sumber']));

        $this->assertStringNotContainsString($draftSlug, $result);
        $this->assertStringNotContainsString(
            'mengapa-swiss-tidak-diserang-jerman-nazi',
            $result
        );
    }

    public function test_kategori_index_page_is_accessible_and_renders_breadcrumbs(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Peradaban Kuno',
            'slug' => 'peradaban-kuno',
            'deskripsi' => 'Arsip peradaban kuno dunia.',
        ]);

        $this->createArtikel([
            'kategori_id' => $kategori->id,
            'judul' => 'Misteri Piramida Giza',
        ]);

        $response = $this->get(route('kategori.index'));

        $response->assertOk()
            ->assertSee('Kategori Sejarah')
            ->assertSee('Peradaban Kuno')
            ->assertSee('Misteri Piramida Giza')
            ->assertSee('aria-label="Breadcrumb"', false);
    }

    public function test_kategori_show_has_hierarchical_breadcrumb_with_index(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Perang Dunia',
            'slug' => 'perang-dunia',
            'deskripsi' => 'Kategori perang dunia.',
        ]);

        $response = $this->get(route('kategori.show', $kategori));

        $response->assertOk()
            ->assertSee(route('kategori.index'))
            ->assertSee('"name":"Kategori"', false)
            ->assertSee('"name":"Perang Dunia"', false);
    }

    public function test_era_and_topik_show_have_breadcrumbs_and_jsonld(): void
    {
        $era = Era::create([
            'nama' => 'Era Klasik',
            'slug' => 'era-klasik',
            'periode' => '800 SM - 500 M',
            'urutan' => 1,
        ]);

        $topik = Topik::create([
            'nama' => 'Kekaisaran Romawi',
            'slug' => 'kekaisaran-romawi',
            'urutan' => 1,
        ]);

        $eraResponse = $this->get(route('era.show', $era));
        $eraResponse->assertOk()
            ->assertSee('Era Klasik')
            ->assertSee(route('artikel.index'))
            ->assertSee('"name":"Era Klasik"', false);

        $topikResponse = $this->get(route('topik.show', $topik));
        $topikResponse->assertOk()
            ->assertSee('Kekaisaran Romawi')
            ->assertSee(route('artikel.index'))
            ->assertSee('"name":"Kekaisaran Romawi"', false);
    }

    public function test_header_and_footer_link_to_kategori_index_and_subsections(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee(route('kategori.index'))
            ->assertSee('Indeks Kategori')
            ->assertSee('Linimasa Era')
            ->assertSee(route('feed'))
            ->assertSee(route('sitemap'));
    }

    public function test_feed_and_sitemap_return_valid_xml(): void
    {
        $this->createArtikel([
            'judul' => 'Artikel Uji RSS & XML',
            'konten' => '<p>Konten artikel dengan karakter & simbol.</p>',
        ]);

        $feedResponse = $this->get(route('feed'));
        $feedResponse->assertOk()
            ->assertHeader('Content-Type', 'application/xml');

        $xml = simplexml_load_string($feedResponse->getContent());
        $this->assertNotFalse($xml, 'RSS feed is not valid XML.');
        $this->assertSame(config('app.name', 'Look at History'), (string) $xml->channel->title);

        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertOk()
            ->assertHeader('Content-Type', 'application/xml');

        $sitemapXml = simplexml_load_string($sitemapResponse->getContent());
        $this->assertNotFalse($sitemapXml, 'Sitemap is not valid XML.');
    }

    public function test_article_renders_meta_keywords_canonical_and_noindex(): void
    {
        $artikel = $this->createArtikel([
            'judul' => 'Uji Meta Keywords dan Canonical',
            'meta_keywords' => 'sejarah kuno, peradaban mesir, piramida',
            'canonical_url' => 'https://lookathistory.web.id/artikel/uji-canonical',
            'noindex' => true,
            'faq' => [
                ['question' => 'Kapan piramida dibangun?', 'answer' => 'Sekitar 2500 SM.'],
            ],
        ]);

        $response = $this->get(route('artikel.show', $artikel));

        $response->assertOk()
            ->assertSee('<meta name="keywords" content="sejarah kuno, peradaban mesir, piramida">', false)
            ->assertSee('<link rel="canonical" href="https://lookathistory.web.id/artikel/uji-canonical">', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"name":"Kapan piramida dibangun?"', false);
    }

    public function test_sitemap_uses_content_updated_at_when_present(): void
    {
        $artikel = $this->createArtikel([
            'judul' => 'Artikel Sitemap Content Updated',
            'content_updated_at' => now()->subDays(2),
        ]);

        $response = $this->get(route('sitemap'));
        $response->assertOk();

        $content = $response->getContent();
        $this->assertStringContainsString($artikel->content_updated_at->toAtomString(), $content);
    }
}
