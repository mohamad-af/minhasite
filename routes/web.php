<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactLinkController as AdminContactLinkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\ScholarshipApplicationController as AdminScholarshipApplicationController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ScholarshipApplicationController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin',
        'Disallow: /admin/',
        'Disallow: /up',
        '',
        'Sitemap: '.route('sitemap'),
    ];

    return response(implode("\n", $lines)."\n", 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');
Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}/apply', [ScholarshipApplicationController::class, 'create'])->name('scholarships.apply');
Route::post('/scholarships/{scholarship}/apply', [ScholarshipApplicationController::class, 'store'])
    ->middleware('throttle:scholarship-applications')
    ->name('scholarships.apply.store');
Route::get('/scholarships/{scholarship}', [ScholarshipController::class, 'show'])->name('scholarships.show');
Route::get('/apply/thanks', [ScholarshipApplicationController::class, 'thanks'])->name('applications.thanks');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('scholarships', AdminScholarshipController::class)->except(['show']);
        Route::resource('jobs', AdminJobController::class)->except(['show']);
        Route::resource('applications', AdminScholarshipApplicationController::class)->only(['index', 'show', 'update']);
        Route::get('packages', [AdminPackageController::class, 'index'])->name('packages.index');
        Route::put('packages', [AdminPackageController::class, 'update'])->name('packages.update');
        Route::get('contact', [AdminContactLinkController::class, 'edit'])->name('contact.edit');
        Route::put('contact', [AdminContactLinkController::class, 'update'])->name('contact.update');
    });
});
