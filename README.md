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

## Adding a page (developers)

1. Create `resources/views/pages/<name>.blade.php` (subfolders are fine). Start it with the header comment, like WordPress's "Template Name", then `@extends('layouts.app')` and a `content` section:

   ```blade
   {{--
     Page: About Us
     Slug: about-us
     Title: About Pabili Po | Local shops, one app
     Description: How Pabili Po helps neighbourhood stores sell online.
   --}}
   @extends('layouts.app')

   @section('content')
     <main id="main">…</main>
   @endsection
   ```

   `Page:` and `Slug:` are required. `Title:` and `Description:` are optional starting SEO values, used only the first time the page is detected.
2. Commit and push through git. Don't edit files on the server over FTP: the next git deploy overwrites them.
3. The deploy runs `php artisan pages:sync`, which adds the new template to the admin panel as a **disabled** page. An admin checks its SEO and enables it.

Removing a template file stops its page being served. Its admin record and SEO are kept until an admin deletes it.

## Admin panel (`/admin`)

| Screen | What it does | Who |
|---|---|---|
| Pages | Every page template; enable/disable; URL; per-page SEO (title, description, focus keyword, canonical, index/follow, sitemap, share image, structured data) with a Google preview and checklist | Admin: all. SEO Editor: SEO only. Developer: view and "Detect new templates" |
| Redirects | 301 / 302 / 410 rules with hit counts. Changing a live page's URL adds a 301 automatically | Admin, SEO Editor |
| SEO Settings | Site name, title separator, default description and share image, organization details, GA4/GTM, verification codes, robots.txt | Admin, SEO Editor |
| Users | Add people, set roles, block sign-in | Admin |

Create the first admin with `php artisan users:create-admin`. Add everyone else in the panel.

## SEO output

`components/seo-head.blade.php` prints the title, description, canonical, robots, Open Graph and X (Twitter) tags. `components/structured-data.blade.php` prints one JSON-LD `@graph` (`app/Support/StructuredData.php`): Organization and WebSite on every page, the page itself (its type is set in the admin), a BreadcrumbList on inner pages, and any extra JSON-LD typed in the admin.

Share image order: the page's own image, then the default in SEO Settings, then `public/assets/og/pabilipo-share.jpg` (1200 × 630).

`/sitemap.xml` (`SeoFileController`) lists every page that is enabled, has its template, is set to index, has "Include in the XML sitemap" ticked and whose canonical is its own URL. `<lastmod>` is the latest of the template, SEO and page update times.

`/robots.txt` is built per request, so there is no `public/robots.txt`. On production it uses SEO Settings → robots.txt (default: `Disallow: /admin`) and adds `Sitemap: {APP_URL}/sitemap.xml` unless the rules already have a Sitemap line. Every other environment gets `Disallow: /`.

Analytics and verification (`components/analytics-head.blade.php`, `analytics-body.blade.php`) are output **only when `APP_ENV=production`**, from SEO Settings: the Google and Bing verification meta tags (the bare code or the whole pasted `<meta>` tag both work), Google Tag Manager (head script plus the `<noscript>` iframe after `<body>`) and GA4 (`gtag.js`). Each is left out when its field is empty. The admin panel never loads them.

## Search engines

Every environment except production sends `X-Robots-Tag: noindex, nofollow`. Only the server whose `.env` has `APP_ENV=production` (pabilipo.ph) can be indexed.

## Speed

- **Fonts** are self-hosted in `public/assets/fonts` (Fredoka and Plus Jakarta Sans, Latin and Latin-Extended, the same files Google Fonts serves; OFL licences alongside). The `@font-face` rules are inline in `layouts/app.blade.php`.
- **CSS and JS** are linked through `App\Support\Asset::versioned()`, which adds `?v=<file time>`, so `public/.htaccess` lets browsers cache them for a year. Images are cached for 30 days: to replace one sooner, save it under a new name.
- **Compression**: `public/.htaccess` gzips HTML, CSS, JS, XML and JSON.
- **LCP image** (`scene-store.webp`) is preloaded.
- **CI**: `.github/workflows/ci.yml` runs the tests and then Lighthouse (`lighthouserc.json`) on every push to `laravel` and every pull request to `main`. It fails on an SEO score under 90 or layout shift over 0.1; performance under 80 or LCP over 2.5 s is a warning, because CI uses PHP's built-in server, which doesn't compress. Reports are attached to each run. Run it locally with `npx @lhci/cli@0.14 autorun` while `php artisan serve --port=8123` is running.

## Running locally

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan users:create-admin
php artisan serve --port=8123
php artisan test
```

## Deploying

Unlike the old static site, Laravel needs the web server's document root to point at `public/`. The server also needs its own `.env` (MySQL database, `APP_URL`, and `APP_ENV=production` on pabilipo.ph only). Set up the deploy before merging this branch into `main`: `main` currently deploys the static site straight into `public_html`.

On every deploy:

```
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan pages:sync
php artisan optimize
```

The first deploy also needs `php artisan db:seed --force`, `php artisan storage:link` and `php artisan users:create-admin`.

## Switching from WordPress

Follow [docs/cutover.md](docs/cutover.md). Two commands support it:
- `php artisan redirects:import-wordpress` loads the redirect map for the old WordPress URLs (`database/data/wordpress-urls.php`) into the admin's Redirects list.
- `php artisan site:check-cutover <url> [--production]` checks that every old URL lands where the map says, in one hop, and that the homepage, sitemap and robots.txt are healthy.
