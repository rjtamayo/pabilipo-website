<?php

namespace App\Support;

use App\Models\Page;
use App\Models\SeoSetting;
use Illuminate\Support\Facades\Storage;

/**
 * Builds the page's JSON-LD as one @graph, the way Yoast does:
 * Organization + WebSite on every page, the page itself (WebPage, AboutPage, ...),
 * a BreadcrumbList on inner pages, and any extra JSON-LD typed in the admin.
 */
class StructuredData
{
    public static function for(Page $page): array
    {
        $settings = SeoSetting::current();
        $root = rtrim((string) config('app.url'), '/');
        $organizationId = $root.'/#organization';
        $websiteId = $root.'/#website';
        $pageUrl = $page->url();
        $image = $page->shareImage();

        $logo = $settings->organization_logo && Storage::disk('public')->exists($settings->organization_logo)
            ? $root.'/storage/'.ltrim($settings->organization_logo, '/')
            : $root.'/assets/logo.webp';

        $organization = array_filter([
            '@type' => 'Organization',
            '@id' => $organizationId,
            'name' => $settings->organization_name,
            'url' => $root.'/',
            'logo' => ['@type' => 'ImageObject', '@id' => $root.'/#logo', 'url' => $logo, 'contentUrl' => $logo],
            'image' => ['@id' => $root.'/#logo'],
            'description' => $settings->organization_description,
            'areaServed' => ['@type' => 'Country', 'name' => 'Philippines'],
            'sameAs' => array_values(array_filter((array) $settings->social_profiles)) ?: null,
        ]);

        $website = [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $root.'/',
            'name' => $settings->site_name,
            'publisher' => ['@id' => $organizationId],
            'inLanguage' => 'en-PH',
        ];

        $modified = collect([$page->seo_updated_at, $page->template_updated_at])->filter()->max();

        $webPage = array_filter([
            '@type' => $page->schema_type ?: 'WebPage',
            '@id' => $pageUrl.'#webpage',
            'url' => $pageUrl,
            'name' => $page->metaTitle(),
            'description' => $page->metaDescription(),
            'isPartOf' => ['@id' => $websiteId],
            'about' => $page->isHome() ? ['@id' => $organizationId] : null,
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image['url'], 'width' => $image['width'], 'height' => $image['height']],
            'inLanguage' => 'en-PH',
            'dateModified' => $modified?->toIso8601String(),
            'breadcrumb' => $page->isHome() ? null : ['@id' => $pageUrl.'#breadcrumb'],
        ]);

        $graph = [$organization, $website, $webPage];

        if (! $page->isHome()) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $pageUrl.'#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $root.'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $page->name],
                ],
            ];
        }

        // Extra JSON-LD from the admin: one object or a list of objects.
        $extra = filled($page->schema_extra) ? json_decode($page->schema_extra, true) : null;
        if (is_array($extra)) {
            $items = array_is_list($extra) ? $extra : [$extra];
            foreach ($items as $item) {
                if (is_array($item)) {
                    unset($item['@context']);
                    $graph[] = $item;
                }
            }
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** Safe to print inside <script>: "<", ">" and "&" are escaped, so content can't close the tag. */
    public static function toJson(Page $page): string
    {
        return json_encode(
            self::for($page),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        );
    }
}
