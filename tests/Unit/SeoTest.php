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
}
