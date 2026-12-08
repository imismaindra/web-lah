<?php

namespace App\Console\Commands;

use App\Models\Artikel;
use App\Models\Penulis;
use App\Services\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OptimizeMediaCommand extends Command
{
    protected $signature = 'app:optimize-media {--dry-run : Pratinjau tanpa mengubah file atau database}';

    protected $description = 'Generate responsive WebP variants for legacy article covers and optimize author avatars';

    public function handle(ImageOptimizer $optimizer): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $disk = Storage::disk('public');

        $coverCount = $this->optimizeCovers($optimizer, $disk, $dryRun);
        $avatarCount = $this->optimizeAvatars($optimizer, $disk, $dryRun);

        $prefix = $dryRun ? '[DRY RUN] ' : '';
        $this->info("{$prefix}Done. Covers processed: {$coverCount}, Avatars processed: {$avatarCount}.");

        return self::SUCCESS;
    }

    private function optimizeCovers(ImageOptimizer $optimizer, $disk, bool $dryRun): int
    {
        $artikels = Artikel::whereNotNull('gambar')->where('gambar', '!=', '')->get();
        $processed = 0;

        foreach ($artikels as $artikel) {
            $path = $artikel->gambar;

            if (! $disk->exists($path)) {
                $this->warn("Skip missing cover: {$artikel->slug} ({$path})");

                continue;
            }

            if ($this->hasResponsiveVariants($disk, $path)) {
                continue;
            }

            if ($dryRun) {
                $this->line("[DRY RUN] Would optimize cover: {$artikel->slug} ({$path})");
                $processed++;

                continue;
            }

            try {
                $variants = $optimizer->optimizeResponsiveFromPath($path, 'artikel');
                $newPath = $variants['large'] ?? $variants['original'];

                $artikel->gambar = $newPath;
                $artikel->saveQuietly();

                if ($path !== $newPath) {
                    $disk->delete($path);
                }

                $processed++;
                $this->info("Optimized cover: {$artikel->slug} -> {$newPath}");
            } catch (Throwable $e) {
                $this->error("Failed cover {$artikel->slug}: {$e->getMessage()}");
            }
        }

        return $processed;
    }

    private function optimizeAvatars(ImageOptimizer $optimizer, $disk, bool $dryRun): int
    {
        $penulises = Penulis::whereNotNull('avatar')->where('avatar', '!=', '')->get();
        $processed = 0;

        foreach ($penulises as $penulis) {
            $path = $penulis->avatar;

            if (! $disk->exists($path)) {
                $this->warn("Skip missing avatar: {$penulis->slug} ({$path})");

                continue;
            }

            $binary = $disk->get($path);
            if ($binary === null) {
                continue;
            }

            if ($this->isOptimizedAvatar($path, $binary)) {
                continue;
            }

            if ($dryRun) {
                $this->line("[DRY RUN] Would optimize avatar: {$penulis->slug} ({$path})");
                $processed++;

                continue;
            }

            try {
                $newPath = $optimizer->optimizeAvatar($binary, 'avatars', 160, 80);

                $penulis->avatar = $newPath;
                $penulis->saveQuietly();

                if ($path !== $newPath) {
                    $disk->delete($path);
                }

                $processed++;
                $this->info("Optimized avatar: {$penulis->slug} -> {$newPath}");
            } catch (Throwable $e) {
                $this->error("Failed avatar {$penulis->slug}: {$e->getMessage()}");
            }
        }

        return $processed;
    }

    private function hasResponsiveVariants($disk, string $path): bool
    {
        if (! str_ends_with($path, '-large.webp')) {
            return false;
        }

        $base = str_replace('-large.webp', '', $path);

        return $disk->exists($base.'-thumb.webp')
            && $disk->exists($base.'-medium.webp')
            && $disk->exists($base.'-large.webp');
    }

    private function isOptimizedAvatar(string $path, string $binary): bool
    {
        if (! str_ends_with(strtolower($path), '.webp') || strlen($binary) > 10240) {
            return false;
        }

        $dimensions = @getimagesizefromstring($binary);
        if (! is_array($dimensions)) {
            return false;
        }

        return $dimensions[0] <= 160 && $dimensions[1] <= 160;
    }
}
