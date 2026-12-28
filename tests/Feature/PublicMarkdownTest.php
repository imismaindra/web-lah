<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMarkdownTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_advertises_markdown_and_keeps_bot_cache_separate(): void
    {
        $bot = ['User-Agent' => 'OAI-SearchBot'];
        $html = $this->get('/', $bot);
        $html->assertOk()->assertHeader('Vary', 'Accept')->assertHeader('CDN-Cache-Control', 'no-store')->assertSee('FAQPage');
        $this->assertSame([
            '<'.route('llms').'>; rel="describedby"; type="text/plain"',
            '<'.url('/').'?format=markdown>; rel="alternate"; type="text/markdown"',
        ], $html->headers->all('Link'));

        $this->get('/', $bot + ['Accept' => 'text/markdown'])
            ->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=utf-8')
            ->assertHeader('Vary', 'Accept')
            ->assertSee('# Look at History — Belajar Sejarah Dunia', false)
            ->assertSee('Bagaimana cara mencari artikel berdasarkan periode sejarah?');

        $cached = $this->get('/', $bot + ['Accept' => 'text/html, text/markdown;q=0.5']);
        $cached->assertOk()->assertHeader('X-LiteSpeed-Tag', 'public')->assertHeader('CDN-Cache-Control', 'no-store');
        $this->assertSame($html->headers->all('Link'), $cached->headers->all('Link'));
        $this->assertSame($html->getContent(), $cached->getContent());

        $this->get('/', $bot + ['Accept' => 'text/markdown;q=0'])
            ->assertOk()->assertSee('<!DOCTYPE html>', false);
        $this->get('/?format=markdown', $bot)
            ->assertOk()->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $this->head('/', $bot + ['Accept' => 'text/markdown'])
            ->assertOk()->assertHeader('Content-Type', 'text/markdown; charset=utf-8')->assertNoContent(200);
    }

    public function test_article_markdown_keeps_editorial_content_and_omits_page_ui(): void
    {
        $article = $this->article();
        $url = route('artikel.show', $article);

        $response = $this->get($url, ['Accept' => 'text/markdown, text/html;q=0.4']);
        $response->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=utf-8')
            ->assertHeader('Link', '<'.$url.'>; rel="canonical"')
            ->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache')
            ->assertSee('# Sejarah Kota Pelabuhan', false)
            ->assertSee('## Perdagangan', false)
            ->assertSee('**rempah**', false)
            ->assertSee('[Arsip maritim](https://example.org/arsip)', false)
            ->assertSee('Kapan pelabuhan dibuka?')
            ->assertDontSee('<strong>', false)
            ->assertDontSee('Salin tautan artikel');
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertSame(0, $article->fresh()->views);

        $this->get($url)->assertOk()->assertSee('<!DOCTYPE html>', false);
    }

    public function test_markdown_respects_draft_and_noindex_visibility(): void
    {
        $article = $this->article(['status' => 'draft']);
        $path = route('artikel.show', $article).'?format=markdown';

        $this->get($path)->assertNotFound();
        $this->actingAs($article->author)->get($path)
            ->assertOk()->assertHeaderMissing('Link')->assertSee('<!DOCTYPE html>', false);

        $article->update(['status' => 'published', 'noindex' => true]);
        $this->get($path)->assertOk()->assertHeaderMissing('Link')->assertSee('<!DOCTYPE html>', false);
        $this->get('/?format=markdown')->assertOk()->assertDontSee($article->judul);
    }

    private function article(array $attributes = []): Artikel
    {
        return Artikel::create($attributes + [
            'user_id' => User::factory()->create()->id,
            'kategori_id' => Kategori::create(['nama' => 'Sejarah Maritim', 'slug' => 'sejarah-maritim'])->id,
            'judul' => 'Sejarah Kota Pelabuhan',
            'konten' => '<h2>Perdagangan</h2><p>Kapal membawa <strong>rempah</strong>.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'faq' => [['question' => 'Kapan pelabuhan dibuka?', 'answer' => 'Pada abad ke-15.']],
            'references' => [['title' => 'Arsip maritim', 'url' => 'https://example.org/arsip']],
        ]);
    }
}
