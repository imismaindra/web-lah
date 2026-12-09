<?php

namespace App\Console\Commands;

use App\Services\IndexNowService;
use Illuminate\Console\Command;

class IndexNowSubmitCommand extends Command
{
    protected $signature = 'app:indexnow-submit
                            {--url=* : URL spesifik untuk dikirim (opsional; default seluruh URL publik sitemap)}
                            {--dry-run : Pratinjau tanpa mengirim request HTTP}';

    protected $description = 'Submit public URLs to IndexNow (Bing and partner search engines)';

    public function handle(IndexNowService $indexNow): int
    {
        $explicitUrls = array_values(array_filter((array) $this->option('url')));
        $urls = $explicitUrls !== [] ? $explicitUrls : $indexNow->collectSitemapUrls();

        if ($urls === []) {
            $this->warn('Tidak ada URL publik yang ditemukan untuk dikirim.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info('[DRY RUN] IndexNow preview');
            $this->line('Host: '.($indexNow->host() ?? '(kosong)'));
            $this->line('Key location: '.$indexNow->keyLocation());
            $this->line('Total URL: '.count($urls));

            foreach ($urls as $url) {
                $this->line(" - {$url}");
            }

            return self::SUCCESS;
        }

        $result = $indexNow->submitUrls($urls, force: true);

        if (! $result['ok']) {
            $this->error($result['message']);

            return self::FAILURE;
        }

        $this->info("IndexNow OK (HTTP {$result['status']}): {$result['submitted']} URL dikirim.");

        return self::SUCCESS;
    }
}
