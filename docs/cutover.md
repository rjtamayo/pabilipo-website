# Switching pabilipo.ph from WordPress to Laravel

The old WordPress URLs and what happens to each are listed in `database/data/wordpress-urls.php` (35 URLs: the 22 pages and 4 posts from the old sitemap, plus 2 archive pages, 5 Yoast sitemaps and 2 feeds).

## 1. Before launch (on staging)

1. Deploy the `laravel` branch to staging. Hostinger's document root must point at `public/`. The full steps, including what Hostinger blocks, are in `docs/hostinger.md`.
2. First-deploy commands: `php artisan migrate --force --seed`, the storage link (`ln -s ../storage/app/public public/storage`, because `storage:link` is blocked on Hostinger), `php artisan users:create-admin`.
3. Load the redirect map: `php artisan redirects:import-wordpress` (run `--dry-run` first to preview). It never overwrites redirects an admin has changed unless you add `--force`.
4. In the admin (`/admin`):
   - **Pages**: check the SEO tab of **Privacy Policy** and **Terms and Conditions**, then enable both. They start disabled, and the check below fails until they are on.
   - **SEO Settings**: social profile URLs, GA4 or GTM ID, robots.txt (empty is fine).
   - **Homepage title and description**: decide the keyword focus (water/LPG/laundry delivery vs local shopping and business tools) and set it on the Home page.
5. Run the check against staging. Every line must say `ok`:
   ```
   php artisan site:check-cutover https://lucid-darkslategray-tapir-60.hostingersite.com
   ```
6. Back up WordPress (files and database) and keep the backup for at least 30 days.

## 2. Launch

1. Point pabilipo.ph at the Laravel app: switch the document root or DNS.
2. On the live server's `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://pabilipo.ph`. Then run `php artisan optimize`.
3. Run the check against the live site. `--production` also fails if anything still blocks search engines:
   ```
   php artisan site:check-cutover https://pabilipo.ph --production
   ```
4. Open https://pabilipo.ph/ and check the console and the hero ride.
5. Search Console (Domain property, verified by DNS): submit `https://pabilipo.ph/sitemap.xml`, then inspect the homepage URL and request indexing.
6. Run Google's Rich Results Test on https://pabilipo.ph/ for the structured data.

## 3. After launch

- **Days 1–7, daily**: Search Console > Pages (404s, "Page with redirect"), the hit counts in the admin's Redirects list, and Core Web Vitals.
- **Weeks 2–8, weekly**: impressions and queries for "pabili po", "pabili app" and the target keywords.
- **When an old page is rebuilt in Laravel** (for example About Us): add the Blade template, enable the page, then change that URL's redirect in the admin to point at the new page.
- **/report-a-violation/** is a temporary 302 to the homepage until its form is rebuilt. Once the new page is live, delete that redirect.
