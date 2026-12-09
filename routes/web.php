<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Pages are managed in the admin panel (/admin): developers add Blade templates in
// resources/views/pages, `php artisan pages:sync` detects them, admins enable them.
Route::get('/', PageController::class)->name('home');
Route::fallback(PageController::class);
