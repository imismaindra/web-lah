<?php

namespace Tests\Unit;

use App\Models\Artikel;
use App\Services\SeoAudit;
use Tests\TestCase;

class SeoAuditTest extends TestCase
{
    public function test_seo_audit_identifies_optimal_article(): void
    {
        $artikel = new Artikel([
            'judul' => 'Perang Salib Pertama: Latar Belakang dan Dampaknya',
            'slug' => 'perang-salib-pertama',
            'meta_title' => 'Perang Salib Pertama: Latar Belakang dan Dampaknya',
            'meta_description' => 'Pelajari sejarah Perang Salib Pertama, latar belakang peristiwa dari Konsili Clermont, perjalanan tentara salib, hingga dampaknya bagi dunia Islam.',
            'focus_keyword' => 'perang salib pertama',
            'konten' => '<p>Perang Salib Pertama adalah peristiwa besar yang dimulai pada 1095.</p><h2>Latar Belakang Perang Salib Pertama</h2><p>'.str_repeat('peristiwa sejarah penting ini melibatkan ribuan ksatria dan peziarah Eropa. ', 50).'</p><p><a href="/topik/perang">topik perang</a> dan <a href="/artikel/ottoman">artikel ottoman</a> dan <a href="/kategori/sejarah">kategori sejarah</a>.</p><img src="/foto.jpg" alt="Ilustrasi Perang Salib">',
            'references' => [['title' => 'Buku Sejarah', 'url' => 'https://example.com']],
        ]);

        $audit = (new SeoAudit)->run($artikel);
        $this->assertNotEmpty($audit);

        $levels = array_column($audit, 'level');
        $this->assertNotContains('error', $levels);
    }

    public function test_seo_audit_detects_errors(): void
    {
        $artikel = new Artikel([
            'judul' => 'Singkat',
            'slug' => 'singkat',
            'meta_title' => 'Singkat',
            'meta_description' => 'Pendek',
            'konten' => '<h1>Judul Tambahan</h1><img src="data:image/png;base64,abc"><img src="/foto.jpg">',
        ]);

        $audit = (new SeoAudit)->run($artikel);
        $levels = array_column($audit, 'level');
        $messages = array_column($audit, 'msg');

        $this->assertContains('error', $levels);
        $this->assertTrue(collect($messages)->contains(fn ($m) => str_contains($m, 'base64')));
        $this->assertTrue(collect($messages)->contains(fn ($m) => str_contains($m, 'H1')));
        $this->assertTrue(collect($messages)->contains(fn ($m) => str_contains($m, 'alt text')));
    }
}
