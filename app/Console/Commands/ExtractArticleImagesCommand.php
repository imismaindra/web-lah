<?php

namespace App\Console\Commands;

use App\Models\Artikel;
use App\Services\ExtractBase64Images;
use Illuminate\Console\Command;

class ExtractArticleImagesCommand extends Command
{
    protected $signature = 'app:extract-article-images';

    protected $description = 'Extract base64 encoded images from article contents to storage files';

    public function handle(ExtractBase64Images $extractor): int
    {
        $artikels = Artikel::where('konten', 'like', '%data:image/%')->get();

        if ($artikels->isEmpty()) {
            $this->info('No articles with base64 images found.');

            return self::SUCCESS;
        }

        $this->info("Found {$artikels->count()} article(s) containing base64 images.");

        foreach ($artikels as $artikel) {
            $oldLen = strlen($artikel->konten);
            $artikel->konten = $extractor->handle($artikel->konten);
            $newLen = strlen($artikel->konten);

            $artikel->saveQuietly();

            $diff = number_format(($oldLen - $newLen) / 1024, 1);
            $this->info("Optimized: {$artikel->slug} (reduced by {$diff} KB)");
        }

        $this->info('All articles processed successfully.');

        return self::SUCCESS;
    }
}
