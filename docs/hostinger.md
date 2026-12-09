# Running the Laravel site on Hostinger

How the `laravel` branch is installed on Hostinger shared hosting, and how to update it. Staging (`lucid-darkslategray-tapir-60.hostingersite.com`) was set up this way on 9 December 2026; pabilipo.ph follows the same steps.

## How it is laid out

```
~/domains/<domain>/
  laravel/                     git clone of the laravel branch (code, .env, vendor, storage)
  public_html -> laravel/public    a link: the web server only sees public/
  public_html_static_backup/   the old static site, kept for rollback
```

Only `laravel/public` is reachable from the web. `.env`, the code and `vendor/` are not.

## What Hostinger blocks, and the workaround

Hostinger's PHP has `proc_open`, `exec`, `shell_exec`, `symlink` and `link` disabled. That breaks three things:

| What fails | Why | Do this instead |
| --- | --- | --- |
| The end of `composer install` (`package:discover`, `filament:upgrade`) | Composer needs `proc_open` to run scripts | Run `php artisan package:discover` and `php artisan filament:upgrade` yourself |
| `php artisan storage:link` | needs `exec`/`symlink` | `ln -s ../storage/app/public public/storage` |
| Anything else that shells out from PHP | same | run it from SSH |

The packages themselves install fine; only the scripts at the end fail.

On the temporary `*.hostingersite.com` address, Hostinger's CDN answers `/robots.txt` itself (it blocks Googlebot), so the app's robots.txt is never reached there. Every page still sends `X-Robots-Tag: noindex, nofollow` because `APP_ENV` is not `production`. On a real domain the app answers `/robots.txt`.

## Connecting over SSH

hPanel > Advanced > SSH Access shows the IP, port and username. Add your public key there (SSH keys > Add SSH key), and check that the host key fingerprint SSH shows on first connect matches the one on that page.

```
ssh -i ~/.ssh/<key> -p <port> <user>@<ip>
```

## First install on a domain

Turn off Git auto-deploy for the domain in hPanel > Deployments first, so a push to `main` does not overwrite `public_html`.

In hPanel: PHP 8.2 or newer (staging runs 8.3) with `intl`, `pdo_mysql`, `fileinfo`; and a MySQL database and user (Databases > Management).

Then over SSH:

```bash
cd ~/domains/<domain>
git clone --branch laravel --single-branch https://github.com/rjtamayo/pabilipo-website.git laravel
cd laravel
composer install --no-dev --optimize-autoloader --no-interaction   # ends with a proc_open error: expected
php artisan package:discover
php artisan filament:upgrade
```

Create `.env` from `.env.example` and set:

```
APP_ENV=staging                 # production on pabilipo.ph
APP_DEBUG=false
APP_URL=https://<domain>
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<prefix>_pabilipo
DB_USERNAME=<prefix>_pabilipo
DB_PASSWORD=                    # typed in by the owner, see below
```

```bash
chmod 600 .env
php artisan key:generate --force
```

**Database password.** The owner types it in, so it never appears in chat, a screenshot or shell history. Use a password without a single quote `'`, and store it single-quoted: `DB_PASSWORD='...'`. A small script that reads it hidden (`read -s`) and writes that line works well; staging has one at `~/set-pabilipo-db-password.sh`.

Then:

```bash
php artisan migrate --force --seed            # tables, homepage enabled, default SEO settings
php artisan redirects:import-wordpress --dry-run
php artisan redirects:import-wordpress
ln -s ../storage/app/public public/storage
php artisan users:create-admin                # the owner runs this: it asks for a password
php artisan optimize
```

Switch the site over (this is the moment visitors see Laravel):

```bash
cd ~/domains/<domain>
mv public_html public_html_static_backup
ln -s laravel/public public_html
```

Then follow `docs/cutover.md` (enable Privacy and Terms in the admin, run `site:check-cutover`).

## Rollback

```bash
cd ~/domains/<domain>
rm public_html && mv public_html_static_backup public_html
```

`rm` on the link removes only the link, not `laravel/public`.

## Updating after a push to `laravel`

```bash
cd ~/domains/<domain>/laravel
php artisan down
git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction   # proc_open error at the end is expected
php artisan package:discover
php artisan filament:upgrade
php artisan migrate --force
php artisan pages:sync
php artisan optimize
php artisan up
```

`pages:sync` picks up new or changed page templates; new ones start disabled. If Hostinger's CDN keeps showing an old page, purge it in hPanel > Performance > CDN.
