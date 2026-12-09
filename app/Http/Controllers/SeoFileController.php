<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\SeoSetting;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;

/**
 * /sitemap.xml and /robots.txt, built from the admin's Pages and SEO Settings.
 */
class SeoFileController extends Controller
{
    /** Used on the live site when SEO Settings → robots.txt is empty. */
    public const DEFAULT_ROBOTS = "User-agent: *\nDisallow: /admin";

    public function sitemap(): Response
    {
        $pages = Page::query()->live()->orderByRaw("slug = '/' desc")->orderBy('slug')->get()
            ->filter(fn (Page $page) => $page->belongsInSitemap() && View::exists($page->view()));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($pages as $page) {
            $xml .= "  <url>\n    <loc>".e($page->url())."</loc>\n";
            if ($modified = $page->lastModified()) {
                $xml .= '    <lastmod>'.$modified->toAtomString()."</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        // Staging and local copies must never be crawled.
        if (! app()->isProduction()) {
            return $this->text("User-agent: *\nDisallow: /\n");
        }

        $rules = trim(str_replace("\r\n", "\n", (string) SeoSetting::current()->robots_txt)) ?: self::DEFAULT_ROBOTS;

        if (! preg_match('/^\s*sitemap\s*:/im', $rules)) {
            $rules .= "\n\nSitemap: ".rtrim((string) config('app.url'), '/').'/sitemap.xml';
        }

        return $this->text($rules."\n");
    }

    private function text(string $body): Response
    {
        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
