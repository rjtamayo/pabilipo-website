<?php

use Illuminate\Support\Facades\Route;

// Phase 1: the homepage only. Phase 2 replaces this with the page manager,
// which reads enabled pages and their SEO settings from the database.
Route::view('/', 'pages.home')->name('home');
