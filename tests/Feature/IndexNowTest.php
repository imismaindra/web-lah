<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\User;
use App\Services\IndexNowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class IndexNowTest extends TestCase
{
    use RefreshDatabase;

    private function createKategori(): Kategori
    {
        return Kategori::firstOrCreate(
            ['slug' => 'sejarah-dunia'],
            ['nama' => 'Sejarah Dunia', 'deskripsi' => 'Kategori pengujian.']
        );
    }

    public function test_indexnow_verification_key_file_exists_and_matches_config(): void
    {
        $key = config('services.indexnow.key');
        $path = public_path($key.'.txt');

        $this->assertFileExists($path);
        $this->assertSame($key, file_get_contents($path));
    }

    public function test_service_submits_matching_host_urls_and_skips_when_disabled(): void
    {
        Http::fake([
            'https://api.indexnow.org/IndexNow' => Http::response('', 202),
        ]);

        URL::forceScheme('https');
        URL::forceRootUrl('https://lookathistory.web.id');
        config([
            'app.url' => 'https://lookathistory.web.id',
            'services.indexnow.key' => '474616b62a554fa98534b9245b348416',
            'services.indexnow.enabled' => false,
        ]);

        $service = app(IndexNowService::class);
        $disabledResult = $service->submitUrls(['https://lookathistory.web.id/']);
        $this->assertFalse($disabledResult['ok']);
        Http::assertNothingSent();

        config(['services.indexnow.enabled' => true]);

        $result = $service->submitUrls([
            'https://lookathistory.web.id/',
            'https://lookathistory.web.id/',
            'https://lookathistory.web.id/artikel/sejarah-uji',
            'https://example.com/foreign-url',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame(2, $result['submitted']);
        $this->assertSame(202, $result['status']);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $request->url() === 'https://api.indexnow.org/IndexNow'
                && ($data['host'] ?? null) === 'lookathistory.web.id'
                && ($data['key'] ?? null) === '474616b62a554fa98534b9245b348416'
                && ($data['keyLocation'] ?? null) === 'https://lookathistory.web.id/474616b62a554fa98534b9245b348416.txt'
                && ($data['urlList'] ?? []) === [
                    'https://lookathistory.web.id/',
                    'https://lookathistory.web.id/artikel/sejarah-uji',
                ];
        });
    }

    public function test_publishing_artikel_triggers_indexnow_while_draft_and_noindex_do_not(): void
    {
        Http::fake([
            'https://api.indexnow.org/IndexNow' => Http::response('', 200),
        ]);

        URL::forceScheme('https');
        URL::forceRootUrl('https://lookathistory.web.id');
        config([
            'app.url' => 'https://lookathistory.web.id',
            'services.indexnow.key' => '474616b62a554fa98534b9245b348416',
            'services.indexnow.enabled' => true,
        ]);

        $kategori = $this->createKategori();
        $user = User::factory()->create();

        Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Draft',
            'konten' => '<p>Draft.</p>',
            'status' => 'draft',
        ]);

        Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Noindex',
            'konten' => '<p>Noindex.</p>',
            'status' => 'published',
            'published_at' => now()->subMinute(),
            'noindex' => true,
        ]);

        Http::assertNothingSent();

        $published = Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Terbit IndexNow',
            'slug' => 'artikel-terbit-indexnow',
            'konten' => '<p>Konten terbit.</p>',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) use ($published) {
            return in_array('https://lookathistory.web.id/artikel/'.$published->slug, $request->data()['urlList'] ?? [], true);
        });
    }

    public function test_artisan_indexnow_submit_command_supports_dry_run_and_submission(): void
    {
        Http::fake([
            'https://api.indexnow.org/IndexNow' => Http::response('', 200),
        ]);

        URL::forceScheme('https');
        URL::forceRootUrl('https://lookathistory.web.id');
        config([
            'app.url' => 'https://lookathistory.web.id',
            'services.indexnow.key' => '474616b62a554fa98534b9245b348416',
            'services.indexnow.enabled' => false,
        ]);

        $kategori = $this->createKategori();
        $user = User::factory()->create();

        Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Sitemap IndexNow',
            'slug' => 'artikel-sitemap-indexnow',
            'konten' => '<p>Konten.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->artisan('app:indexnow-submit', ['--dry-run' => true])
            ->assertSuccessful()
            ->expectsOutputToContain('[DRY RUN] IndexNow preview');

        Http::assertNothingSent();

        $this->artisan('app:indexnow-submit')
            ->assertSuccessful()
            ->expectsOutputToContain('IndexNow OK (HTTP 200)');

        Http::assertSent(function ($request) {
            $urls = $request->data()['urlList'] ?? [];

            return in_array('https://lookathistory.web.id/artikel/artikel-sitemap-indexnow', $urls, true)
                && in_array('https://lookathistory.web.id', $urls, true);
        });
    }

    public function test_scheduled_publish_command_submits_published_articles_to_indexnow(): void
    {
        Http::fake([
            'https://api.indexnow.org/IndexNow' => Http::response('', 202),
        ]);

        URL::forceScheme('https');
        URL::forceRootUrl('https://lookathistory.web.id');
        config([
            'app.url' => 'https://lookathistory.web.id',
            'services.indexnow.key' => '474616b62a554fa98534b9245b348416',
            'services.indexnow.enabled' => true,
        ]);

        $kategori = $this->createKategori();
        $user = User::factory()->create();

        Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Jadwal IndexNow',
            'slug' => 'artikel-jadwal-indexnow',
            'konten' => '<p>Konten terjadwal.</p>',
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
        ]);

        $this->artisan('artikel:publish-scheduled')->assertSuccessful();

        Http::assertSent(function ($request) {
            return in_array(
                'https://lookathistory.web.id/artikel/artikel-jadwal-indexnow',
                $request->data()['urlList'] ?? [],
                true
            );
        });
    }
}
