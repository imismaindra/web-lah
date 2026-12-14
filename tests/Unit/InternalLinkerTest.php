<?php

namespace Tests\Unit;

use App\Models\Artikel;
use App\Services\InternalLinker;
use Tests\TestCase;

class InternalLinkerTest extends TestCase
{
    public function test_autolinker_inserts_link_on_matching_keyword(): void
    {
        $html = '<p>Banyak peristiwa menarik terjadi pada era Kekaisaran Romawi yang patut dipelajari.</p>';
        $currentArticle = new Artikel(['slug' => 'artikel-lain']);

        $result = InternalLinker::link($html, $currentArticle);

        $this->assertStringContainsString('/artikel/mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi', $result);
        $this->assertStringContainsString('>Kekaisaran Romawi</a>', $result);
    }

    public function test_autolinker_does_not_link_within_headings_or_existing_links(): void
    {
        $html = '<h2>Kekaisaran Romawi</h2><p><a href="/sudah-ada">Kekaisaran Romawi</a> sudah terpasang link.</p>';
        $currentArticle = new Artikel(['slug' => 'artikel-lain']);

        $result = InternalLinker::link($html, $currentArticle);

        // H2 should not be wrapped with <a>
        $this->assertStringNotContainsString('<h2><a', $result);
        $this->assertStringNotContainsString('<h2>Kekaisaran <a', $result);
        // Existing <a> should not be double-linked
        $this->assertStringNotContainsString('<a href="/sudah-ada"><a', $result);
    }

    public function test_autolinker_inserts_mongol_article_link(): void
    {
        $html = '<p>Pada abad ke-13, armada Kekaisaran Mongol dikirim oleh Kubilai Khan untuk menyerang tanah Jawa.</p>';
        $currentArticle = new Artikel(['slug' => 'artikel-lain']);

        $result = InternalLinker::link($html, $currentArticle);

        $this->assertStringContainsString('/artikel/mengapa-invasi-kekaisaran-mongol-gagal-di-jawa-siasat-raden-wijaya-melawan-pasukan-kubilai-khan', $result);
    }

    public function test_autolinker_does_not_self_link(): void
    {
        $html = '<p>Artikel ini membahas tentang Kekaisaran Romawi.</p>';
        $currentArticle = new Artikel(['slug' => 'mengapa-kekaisaran-romawi-runtuh-bukan-sekadar-karena-invasi']);

        $result = InternalLinker::link($html, $currentArticle);

        $this->assertSame($html, $result);
    }

    public function test_autolinker_inserts_links_for_new_cluster_articles(): void
    {
        $html = '<p>Pemberontakan Madiun 1948, Krisis Abad Ketiga, pasukan Janissari, dan makam Tutankhamun dibahas di arsip ini.</p>';
        $currentArticle = new Artikel(['slug' => 'artikel-lain']);

        $result = InternalLinker::link($html, $currentArticle);

        $this->assertStringContainsString('/artikel/babak-kelam-pemberontakan-madiun-1948-di-tengah-perang-kemerdekaan', $result);
        $this->assertStringContainsString('/artikel/bagaimana-romawi-bertahan-dari-krisis-abad-ketiga-yang-membelah-kekaisaran', $result);
        $this->assertStringContainsString('/artikel/ketika-pasukan-elit-janissari-berubah-menjadi-beban-kerajaan-utsmaniyah', $result);
        $this->assertStringContainsString('/artikel/mengapa-hanya-makam-tutankhamun-yang-ditemukan-utuh-oleh-arkeolog', $result);
    }

    public function test_autolinker_does_not_nest_anchors_for_overlapping_keywords(): void
    {
        $html = '<p>Komplotan penjarah makam firaun menjadi bukti mengapa banyak makam firaun ditemukan kosong.</p>';
        $currentArticle = new Artikel(['slug' => 'artikel-lain']);

        $result = InternalLinker::link($html, $currentArticle);

        $this->assertStringContainsString('/artikel/catatan-kuno-papirus-abbott-yang-mengungkap-komplotan-penjarah-makam-firaun', $result);
        $this->assertStringContainsString('/artikel/mengapa-sebagian-besar-makam-firaun-mesir-kuno-ditemukan-kosong', $result);
        $this->assertDoesNotMatchRegularExpression('/<a\b[^>]*>[^<]*<a\b/i', $result);
    }
}
