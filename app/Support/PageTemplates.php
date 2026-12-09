<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Finds page templates in resources/views/pages and keeps the pages table in step.
 *
 * A template is a Blade file that starts with a header comment, like WordPress's
 * "Template Name:":
 *
 *   {{--
 *     Page: About Us
 *     Slug: about-us
 *     Title: About Pabili Po | Local shops, one app        (optional, first sync only)
 *     Description: Pabili Po helps neighbourhood stores... (optional, first sync only)
 *   --}}
 *
 * Files without a "Page:" line are ignored, so partials can live in the folder too.
 */
class PageTemplates
{
    public static function directory(): string
    {
        return resource_path('views/pages');
    }

    /**
     * @return array<string, array{template: string, file: string, modified: int, page: string, slug: string, title: ?string, description: ?string}>
     */
    public static function discover(): array
    {
        $found = [];

        if (! File::isDirectory(self::directory())) {
            return $found;
        }

        foreach (File::allFiles(self::directory()) as $file) {
            if (! Str::endsWith($file->getFilename(), '.blade.php')) {
                continue;
            }

            $header = self::parseHeader(File::get($file->getPathname()));
            if (! isset($header['page'])) {
                continue;
            }

            // pages/legal/privacy.blade.php => "legal.privacy"
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $template = str_replace('/', '.', Str::beforeLast($relative, '.blade.php'));

            $found[$template] = [
                'template' => $template,
                'file' => 'resources/views/pages/'.$relative,
                'modified' => $file->getMTime(),
                'page' => $header['page'],
                'slug' => $header['slug'] ?? $template,
                'title' => $header['title'] ?? null,
                'description' => $header['description'] ?? null,
            ];
        }

        ksort($found);

        return $found;
    }

    /** @return array<string, string> lower-case keys */
    public static function parseHeader(string $contents): array
    {
        if (! preg_match('/^\s*\{\{--(.*?)--\}\}/s', $contents, $match)) {
            return [];
        }

        $header = [];
        foreach (preg_split('/\R/', $match[1]) as $line) {
            if (preg_match('/^\s*([A-Za-z]+)\s*:\s*(.+?)\s*$/', $line, $pair)) {
                $header[strtolower($pair[1])] = $pair[2];
            }
        }

        return $header;
    }

    /**
     * New templates are added as disabled pages. Existing pages get their name and
     * file date refreshed; their URL, status and SEO stay as the admins set them.
     *
     * @return array{added: list<string>, updated: list<string>, missing: list<string>, warnings: list<string>}
     */
    public static function sync(): array
    {
        $result = ['added' => [], 'updated' => [], 'missing' => [], 'warnings' => []];
        $templates = self::discover();

        foreach ($templates as $template => $info) {
            $page = Page::query()->where('template', $template)->first();
            $modified = Carbon::createFromTimestamp($info['modified']);

            if ($page) {
                $page->name = $info['page'];
                $page->template_missing = false;
                $page->template_updated_at = $modified;
                if ($page->isDirty()) {
                    $page->save();
                    $result['updated'][] = $template;
                }

                continue;
            }

            $slug = Page::normaliseSlug($info['slug']);
            if (Page::query()->where('slug', $slug)->exists()) {
                $result['warnings'][] = "\"{$template}\": the URL \"{$slug}\" is already used by another page, so it was added as \"{$template}\". Change it in the admin panel.";
                $slug = Page::normaliseSlug(str_replace('.', '/', $template));
            }

            $page = new Page([
                'slug' => $slug,
                'name' => $info['page'],
                'is_enabled' => false,
                'seo_title' => $info['title'],
                'meta_description' => $info['description'],
            ]);
            $page->template = $template;
            $page->template_updated_at = $modified;
            $page->save();
            $result['added'][] = $template;
        }

        // Templates deleted from the code: the page stops being served, the record and its SEO are kept.
        Page::query()
            ->whereNotIn('template', array_keys($templates))
            ->where('template_missing', false)
            ->get()
            ->each(function (Page $page) use (&$result) {
                $page->template_missing = true;
                $page->save();
                $result['missing'][] = $page->template;
            });

        return $result;
    }
}
