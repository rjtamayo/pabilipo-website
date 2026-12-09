# Pabili Po: website (Laravel)

The pabilipo.ph website, built on Laravel 12. Pages are hand-written Blade views. The header and footer are shared components, so every page uses the same markup.

```
resources/views/
  layouts/app.blade.php            <html>, <head>, skip link, scripts
  components/site-header.blade.php site header (shared)
  components/site-footer.blade.php site footer (shared)
  pages/home.blade.php             homepage content (<main>)
public/
  styles.css, main.js, assets/     front-end files, served as-is (no build step)
routes/web.php                     page routes
app/Http/Middleware/NoIndexOutsideProduction.php
```

## Adding a page

1. Create `resources/views/pages/<name>.blade.php`, starting with the page header comment (`Page:` and `Slug:`), then `@extends('layouts.app')` and the `title`, `description` and `content` sections. Copy `pages/home.blade.php` as a starting point.
2. Commit and push through git. Don't edit files on the server over FTP: the next git deploy overwrites them.

From Phase 2, the admin panel detects new page templates, and admins enable them and edit their SEO there.

## Search engines

Every environment except production sends `X-Robots-Tag: noindex, nofollow`. Only the server whose `.env` has `APP_ENV=production` (pabilipo.ph) can be indexed.

## Running locally

```
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

## Deploying

Unlike the old static site, Laravel needs the web server's document root to point at `public/`. The server also needs `composer install --no-dev` and its own `.env`. Set up the deploy before merging this branch into `main`: `main` currently deploys the static site straight into `public_html`.
