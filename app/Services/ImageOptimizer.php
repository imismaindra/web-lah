<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageOptimizer
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new GdDriver);
    }

    /**
     * Optimize and store an uploaded image.
     *
     * @return string The stored path
     */
    public function optimizeAndStore(UploadedFile $file, string $directory = 'artikel', int $maxWidth = 1200, int $quality = 80): string
    {
        return $this->optimizeAndStoreBinary($file->get(), $directory, $maxWidth, $quality);
    }

    /**
     * Optimize and store raw image binary data as WebP.
     */
    public function optimizeAndStoreBinary(string $binaryData, string $directory = 'artikel/konten', int $maxWidth = 1200, int $quality = 80): string
    {
        $image = $this->manager->decode($binaryData);

        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        $filename = Str::uuid().'.webp';
        $path = $directory.'/'.$filename;

        Storage::disk('public')->put($path, (string) $image->encode(new WebpEncoder($quality)));

        return $path;
    }

    /**
     * Optimize and store multiple sizes (responsive images).
     *
     * @return array ['original' => path, 'variants' => [width => path]]
     */
    public function optimizeResponsive(UploadedFile $file, string $directory = 'artikel'): array
    {
        return $this->optimizeResponsiveBinary($file->get(), $directory);
    }

    /**
     * Generate responsive WebP variants from an existing file on the public disk.
     *
     * @return array<string, string>
     */
    public function optimizeResponsiveFromPath(string $storedPath, string $directory = 'artikel'): array
    {
        $binaryData = Storage::disk('public')->get($storedPath);

        if ($binaryData === null) {
            throw new \RuntimeException("Stored image not found: {$storedPath}");
        }

        return $this->optimizeResponsiveBinary($binaryData, $directory);
    }

    /**
     * Generate responsive WebP variants (thumb/medium/large/original) from raw image bytes.
     *
     * @return array<string, string>
     */
    public function optimizeResponsiveBinary(string $binaryData, string $directory = 'artikel'): array
    {
        $image = $this->manager->decode($binaryData);
        $baseName = Str::uuid();

        $variants = [
            'thumb' => 400,
            'medium' => 800,
            'large' => 1200,
        ];

        $paths = [];

        foreach ($variants as $key => $width) {
            $variantImage = clone $image;
            if ($variantImage->width() > $width) {
                $variantImage->scale(width: $width);
            }
            $filename = $baseName.'-'.$key.'.webp';
            $path = $directory.'/'.$filename;
            Storage::disk('public')->put($path, (string) $variantImage->encode(new WebpEncoder(80)));
            $paths[$key] = $path;
        }

        if ($image->width() > 1600) {
            $image->scale(width: 1600);
        }
        $originalPath = $directory.'/'.$baseName.'-original.webp';
        Storage::disk('public')->put($originalPath, (string) $image->encode(new WebpEncoder(85)));
        $paths['original'] = $originalPath;

        return $paths;
    }

    /**
     * Optimize and store an author avatar as a compact WebP image.
     */
    public function optimizeAvatar(UploadedFile|string $source, string $directory = 'avatars', int $maxSize = 160, int $quality = 80): string
    {
        $binaryData = $source instanceof UploadedFile ? $source->get() : $source;
        $image = $this->manager->decode($binaryData);

        if ($image->width() > $maxSize || $image->height() > $maxSize) {
            if ($image->width() >= $image->height()) {
                $image->scale(width: $maxSize);
            } else {
                $image->scale(height: $maxSize);
            }
        }

        $path = $directory.'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, (string) $image->encode(new WebpEncoder($quality)));

        return $path;
    }

    /**
     * Delete an image and its variants.
     */
    public function delete(string $path): void
    {
        Storage::disk('public')->delete($path);

        $baseName = preg_replace('/-(thumb|medium|large|original)$/', '', pathinfo($path, PATHINFO_FILENAME));
        $dir = dirname($path);
        $prefix = $dir !== '.' ? $dir.'/' : '';

        foreach (['thumb', 'medium', 'large', 'original'] as $variant) {
            Storage::disk('public')->delete($prefix.$baseName.'-'.$variant.'.webp');
        }
    }

    /**
     * Get responsive srcset string for an optimized image.
     */
    public static function getSrcset(?string $path): ?string
    {
        if (! $path || ! str_contains($path, '-large.webp')) {
            return null;
        }

        $base = str_replace('-large.webp', '', $path);

        return asset('storage/'.$base.'-thumb.webp').' 400w, '.
               asset('storage/'.$base.'-medium.webp').' 800w, '.
               asset('storage/'.$base.'-large.webp').' 1200w';
    }
}
