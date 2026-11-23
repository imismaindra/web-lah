<?php

namespace Tests\Unit;

use App\Services\ExtractBase64Images;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExtractBase64ImagesTest extends TestCase
{
    public function test_extracts_base64_images_and_stores_files(): void
    {
        Storage::fake('public');

        // 1x1 transparent PNG base64
        $base64Png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';
        $html = '<p>Sebelum</p><img src="data:image/png;base64,'.$base64Png.'" alt="Uji"><p>Sesudah</p>';

        $service = app(ExtractBase64Images::class);
        $result = $service->handle($html);

        $this->assertStringNotContainsString('data:image/png;base64', $result);
        $this->assertStringContainsString('/storage/artikel/konten/', $result);
        $this->assertStringContainsString('alt="Uji"', $result);
    }

    public function test_ignores_html_without_base64_images(): void
    {
        $html = '<p>Halo dunia</p><img src="https://example.com/foto.jpg">';
        $service = app(ExtractBase64Images::class);
        $result = $service->handle($html);

        $this->assertSame($html, $result);
    }
}
