<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Crawls a running copy of the site and checks what the switch from WordPress needs:
 * every old WordPress URL lands where database/data/wordpress-urls.php says, in one hop,
 * and the homepage, sitemap and robots.txt are healthy. With --production it also checks
 * that nothing blocks search engines.
 *
 *   php artisan site:check-cutover https://lucid-darkslategray-tapir-60.hostingersite.com
 *   php artisan site:check-cutover https://pabilipo.ph --production
 */
class CheckCutover extends Command
{
    protected $signature = 'site:check-cutover {base : The site to check, e.g. https://pabilipo.ph} {--production : Also fail if search engines are blocked}';

    protected $description = 'Check the old WordPress URLs, sitemap and robots.txt on a running site';

    private string $base;

    /** @var array<int, array{string, string, string}> */
    private array $rows = [];

    private int $failures = 0;

    public function handle(): int
    {
        $this->base = rtrim($this->argument('base'), '/');

        $home = $this->get('/');
        $this->check('/', $home->status() === 200, "status {$home->status()}");
        $this->check('/sitemap.xml', ($s = $this->get('/sitemap.xml'))->status() === 200 && str_contains($s->body(), '<urlset'), "status {$s->status()}");
        $robots = $this->get('/robots.txt');
        $this->check('/robots.txt', $robots->status() === 200, "status {$robots->status()}");

        if ($this->option('production')) {
            $noindexHeader = str_contains(strtolower($home->header('X-Robots-Tag')), 'noindex');
            $noindexMeta = (bool) preg_match('/<meta name="robots" content="[^"]*noindex/i', $home->body());
            $this->check('/ is indexable', ! $noindexHeader && ! $noindexMeta, $noindexHeader ? 'X-Robots-Tag: noindex' : ($noindexMeta ? 'meta robots noindex' : 'ok'));
            $this->check('/robots.txt allows crawling', ! preg_match('/^Disallow:\s*\/\s*$/m', $robots->body()), 'Disallow: / found');
        }

        foreach (require database_path('data/wordpress-urls.php') as $from => $rule) {
            if (isset($rule['page'])) {
                $this->expectRedirect($from, 301, '/'.$rule['page']);
            } else {
                [$status, $to] = $rule['redirect'];
                $status === 410 ? $this->expectGone($from) : $this->expectRedirect($from, $status, $to);
            }
        }

        $this->table(['Check', 'Result', 'Detail'], $this->rows);

        if ($this->failures) {
            $this->error("{$this->failures} check(s) failed.");

            return self::FAILURE;
        }

        $this->info('All checks passed.');

        return self::SUCCESS;
    }

    private function expectRedirect(string $from, int $status, string $to): void
    {
        $response = $this->get($from);
        $location = $this->path((string) $response->header('Location'));

        if ($response->status() !== $status || $location !== $to) {
            $this->check($from, false, "expected {$status} to {$to}, got {$response->status()} to ".($location ?: '—'));

            return;
        }

        // One hop: the target itself must answer 200 (fragments never reach the server).
        $final = $this->get(strtok($to, '#') ?: '/');
        $this->check($from, $final->status() === 200, "{$status} to {$to}, which answers {$final->status()}");
    }

    private function expectGone(string $from): void
    {
        $status = $this->get($from)->status();
        $this->check($from, $status === 410, "status {$status}, expected 410");
    }

    private function get(string $path): Response
    {
        return Http::withoutRedirecting()->timeout(20)->withHeaders(['User-Agent' => 'PabiliPo-CutoverCheck'])->get($this->base.$path);
    }

    /** "https://pabilipo.ph/#how" and "/#how" both become "/#how" when they point at the checked site. */
    private function path(string $location): string
    {
        if (str_starts_with($location, $this->base)) {
            $location = substr($location, strlen($this->base)) ?: '/';
        }

        return $location;
    }

    private function check(string $what, bool $ok, string $detail): void
    {
        $this->rows[] = [$what, $ok ? 'ok' : 'FAIL', $detail];
        $this->failures += $ok ? 0 : 1;
    }
}
