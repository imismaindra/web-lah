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
                        ->get();

                    $footerEras = Era::whereHas('artikel', fn ($q) => $q->published())
                        ->orderBy('urutan')
                        ->take(5)
                        ->get();

                    return compact('footerKategoris', 'footerEras');
                });
            }, ['footerKategoris' => collect(), 'footerEras' => collect()], false);

            $view->with($footerData);
        });
    }
}
