<?php

namespace App\Providers;

use App\Models\JobListing;
use App\Models\Scholarship;
use App\Support\SiteCache;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('vendor.pagination.minha');
        Paginator::defaultSimpleView('vendor.pagination.minha');

        View::share('assetVersion', (string) max(
            @filemtime(public_path('css/app.css')) ?: 1,
            @filemtime(public_path('css/admin.css')) ?: 1,
            @filemtime(public_path('css/fonts.css')) ?: 1,
            @filemtime(public_path('js/app.js')) ?: 1,
            @filemtime(public_path('js/admin.js')) ?: 1,
        ));

        $flush = fn () => SiteCache::flush();
        Scholarship::saved($flush);
        Scholarship::deleted($flush);
        JobListing::saved($flush);
        JobListing::deleted($flush);
    }
}
