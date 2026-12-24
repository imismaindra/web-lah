<?php

namespace App\Providers;

use App\Models\Era;
use App\Models\Kategori;
use App\Support\PublicCache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.site-footer', function ($view) {
            $footerData = rescue(function () {
                return PublicCache::remember('footer.nav', 3600, function () {
                    $footerKategoris = Kategori::whereHas('artikel', fn ($q) => $q->published())
                        ->withCount(['artikel' => fn ($q) => $q->published()])
                        ->orderByDesc('artikel_count')
                        ->take(5)
                        ->get()
                        ->map(fn (Kategori $kategori) => [
                            'nama' => $kategori->nama,
                            'url' => route('kategori.show', $kategori),
                            'artikel_count' => (int) $kategori->artikel_count,
                        ])
                        ->all();

                    $footerEras = Era::whereHas('artikel', fn ($q) => $q->published())
                        ->orderBy('urutan')
                        ->take(5)
                        ->get()
                        ->map(fn (Era $era) => [
                            'nama' => $era->nama,
                            'url' => route('era.show', $era),
                            'periode' => $era->periode,
                        ])
                        ->all();

                    return compact('footerKategoris', 'footerEras');
                });
            }, ['footerKategoris' => [], 'footerEras' => []], false);

            $view->with($footerData);
        });
    }
}
