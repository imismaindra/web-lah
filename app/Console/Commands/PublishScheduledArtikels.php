<?php

namespace App\Console\Commands;

use App\Models\Artikel;
use App\Services\IndexNowService;
use Illuminate\Console\Command;

class PublishScheduledArtikels extends Command
{
    protected $signature = 'artikel:publish-scheduled';

    protected $description = 'Publikasikan artikel yang sudah mencapai waktu jadwal tayang';

    public function handle(IndexNowService $indexNow): int
    {
        $dueArticles = Artikel::where('status', 'scheduled')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        if ($dueArticles->isNotEmpty()) {
            $count = Artikel::whereIn('id', $dueArticles->pluck('id'))
                ->update(['status' => 'published']);

            if ($indexNow->isEnabled()) {
                $urls = $dueArticles
                    ->reject(fn (Artikel $artikel) => (bool) $artikel->noindex)
                    ->map(fn (Artikel $artikel) => route('artikel.show', $artikel))
                    ->push(url('/'))
                    ->all();

                $indexNow->submitUrls($urls);
            }

            $this->info("Berhasil menerbitkan {$count} artikel terjadwal.");
        } else {
            $this->comment('Tidak ada artikel terjadwal yang perlu diterbitkan.');
        }

        return self::SUCCESS;
    }
}
