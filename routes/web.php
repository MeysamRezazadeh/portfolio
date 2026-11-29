<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LinkStatusController;
use App\Http\Controllers\OnCallController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// The page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cv/download', [CvController::class, 'download'])->name('cv.download');
Route::get('/status/links', [LinkStatusController::class, 'index'])->middleware('throttle:30,1')->name('status.links');

// On-call assistant
Route::post('/oncall', [OnCallController::class, 'ask'])
    ->middleware('throttle:15,1')
    ->name('oncall.ask');

// Old pages
Route::permanentRedirect('/about', '/#how');
Route::permanentRedirect('/work', '/#work');
Route::get('/work/{slug}', fn () => redirect('/#work', 301))->where('slug', '[A-Za-z0-9\-]+');
Route::permanentRedirect('/cv', '/#contact');
Route::permanentRedirect('/contact', '/#contact');
