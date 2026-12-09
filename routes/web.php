<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoFileController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoFileController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoFileController::class, 'robots'])->name('robots');

// Pages are managed in the admin panel (/admin): developers add Blade templates in
// resources/views/pages, `php artisan pages:sync` detects them, admins enable them.
Route::get('/', PageController::class)->name('home');
Route::fallback(PageController::class);
