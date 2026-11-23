<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ExtractBase64Images
{
    public function __construct(
        private ?ImageOptimizer $imageOptimizer = null
    ) {
        $this->imageOptimizer ??= app(ImageOptimizer::class);
    }

    /**
     * Replace base64 encoded images in HTML content with stored image files.
     */
    public function handle(string $html): string
    {
        if (! str_contains($html, 'data:image/')) {
            return $html;
        }

        return preg_replace_callback(
            '#<img([^>]*?)src=["\']data:image\/(png|jpe?g|webp|gif);base64,([A-Za-z0-9+/=\s]+)["\']([^>]*)>#i',
            function (array $matches): string {
                $prefix = $matches[1];
                $format = strtolower($matches[2]);
                $base64 = preg_replace('/\s+/', '', $matches[3]);
                $suffix = $matches[4];

                $binary = base64_decode($base64, true);
                if ($binary === false) {
                    return $matches[0];
                }

                try {
                    $path = $this->imageOptimizer->optimizeAndStoreBinary($binary, 'artikel/konten');
                    $url = asset('storage/'.$path);
                } catch (Throwable) {
                    $ext = $format === 'jpeg' ? 'jpg' : $format;
                    $path = 'artikel/konten/'.Str::uuid().'.'.$ext;
                    Storage::disk('public')->put($path, $binary);
                    $url = asset('storage/'.$path);
                }

                return '<img'.$prefix.'src="'.$url.'"'.$suffix.'>';
            },
            $html
        );
    }
}
