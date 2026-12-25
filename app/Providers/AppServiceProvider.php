<?php

namespace App\Providers;

use App\Models\ContactLink;
use App\Models\JobListing;
use App\Models\Package;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Support\Site;
use App\Support\SiteCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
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

        RateLimiter::for('scholarship-applications', function (Request $request) {
            return Limit::perMinute(8)->by($request->ip());
        });

        Route::model('application', ScholarshipApplication::class);

        View::share('siteName', Site::name());
        View::share('siteNameAr', Site::nameAr());
        View::share('siteTagline', Site::tagline());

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
        Package::saved($flush);
        Package::deleted($flush);
        ContactLink::saved($flush);
        ContactLink::deleted($flush);
    }
}
