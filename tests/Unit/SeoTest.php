<?php

namespace Tests\Unit;

use App\Support\Seo;
use PHPUnit\Framework\TestCase;

class SeoTest extends TestCase
{
    public function test_title_appends_brand_when_under_sixty_chars(): void
    {
        $this->assertSame('Revolusi Industri | Look at History', Seo::title('Revolusi Industri'));
    }

    public function test_title_removes_duplicate_brand_suffix(): void
    {
        $input = 'Perjanjian Sèvres | Look at History | Look at History';
        $this->assertSame('Perjanjian Sèvres | Look at History', Seo::title($input));
    }

    public function test_title_retains_single_brand_when_already_present(): void
    {
        $input = 'Perjanjian Sèvres 1920 | Look at History';
        $this->assertSame('Perjanjian Sèvres 1920 | Look at History', Seo::title($input));
    }

    public function test_title_omits_brand_when_combined_length_exceeds_sixty(): void
    {
        $longTitle = 'Perjanjian Sèvres 1920: Ketika Kekaisaran Ottoman Hampir Dihapus dari Peta';
        $this->assertSame($longTitle, Seo::title($longTitle));
    }

    public function test_title_falls_back_to_brand_for_empty_string(): void
    {
        $this->assertSame('Look at History', Seo::title(''));
        $this->assertSame('Look at History', Seo::title(null));
    }

    public function test_description_expands_short_text_with_fallback(): void
    {
        $result = Seo::description(
            'Penemuan arkeologis, situs, dan warisan budaya.',
            'Jelajahi kumpulan artikel sejarah kategori Arkeologi & Warisan di Look at History.'
        );

        $this->assertStringStartsWith('Penemuan arkeologis, situs, dan warisan budaya.', $result);
        $this->assertGreaterThanOrEqual(110, mb_strlen($result));
        $this->assertLessThanOrEqual(155, mb_strlen($result));
    }

    public function test_description_truncates_overlong_text_cleanly(): void
    {
        $long = str_repeat('Sejarah peradaban kuno yang membentuk dunia modern ', 6);
        $result = Seo::description($long, 'Fallback.');

        $this->assertLessThanOrEqual(155, mb_strlen($result));
        $this->assertStringEndsWith('...', $result);
    }

    public function test_description_uses_fallback_for_blank_or_dash(): void
    {
        $fallback = 'Baca kumpulan artikel sejarah karya penulis di Look at History untuk memahami peristiwa dan peradaban masa lalu.';

        $this->assertSame($fallback, Seo::description('', $fallback));
        $this->assertSame($fallback, Seo::description('-', $fallback));
        $this->assertSame($fallback, Seo::description(null, $fallback));
    }
}
