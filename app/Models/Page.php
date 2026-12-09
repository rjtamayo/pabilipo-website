<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $guarded = ['id', 'template', 'template_missing', 'template_updated_at'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'template_missing' => 'boolean',
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
            'in_sitemap' => 'boolean',
            'template_updated_at' => 'datetime',
            'seo_updated_at' => 'datetime',
        ];
    }

    /** SEO fields: saving any of them stamps seo_updated_at (used for the sitemap's lastmod). */
    public const SEO_FIELDS = [
        'seo_title', 'meta_description', 'focus_keyword', 'canonical_url',
        'robots_index', 'robots_follow', 'in_sitemap',
        'og_title', 'og_description', 'og_image', 'schema_type', 'schema_extra',
    ];

    public const SCHEMA_TYPES = [
        'WebPage' => 'Web page',
        'AboutPage' => 'About page',
        'ContactPage' => 'Contact page',
        'FAQPage' => 'FAQ page',
        'CollectionPage' => 'Collection page',
    ];

    protected static function booted(): void
    {
        static::saving(function (Page $page) {
            $page->slug = self::normaliseSlug($page->slug);

            if ($page->isDirty(self::SEO_FIELDS)) {
                $page->seo_updated_at = now();
            }
        });

        // Changing the URL of a live page leaves a 301 behind, so links and rankings follow it.
        static::updated(function (Page $page) {
            if (! $page->wasChanged('slug') || ! $page->getOriginal('is_enabled')) {
                return;
            }

            $from = Redirect::normalisePath($page->getOriginal('slug'));
            Redirect::query()->updateOrCreate(
                ['from_path' => $from],
                ['to_url' => $page->path(), 'status_code' => 301, 'is_enabled' => true, 'note' => 'Added automatically when the page URL changed'],
            );
            // A redirect from the new URL would now loop: remove it.
            Redirect::query()->where('from_path', Redirect::normalisePath($page->path()))->delete();
        });
    }

    /** "/" stays "/"; "About Us/" becomes "about-us"; "legal/privacy" keeps its folder. */
    public static function normaliseSlug(?string $slug): string
    {
        $slug = trim((string) $slug);
        if ($slug === '' || $slug === '/') {
            return '/';
        }

        $parts = array_filter(explode('/', $slug), fn ($part) => $part !== '');

        return implode('/', array_map(fn ($part) => Str::slug($part), $parts)) ?: '/';
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_enabled', true)->where('template_missing', false);
    }

    public function isHome(): bool
    {
        return $this->slug === '/';
    }

    public function path(): string
    {
        return $this->isHome() ? '/' : '/'.$this->slug;
    }

    /** Always built from APP_URL (https://pabilipo.ph on the live site), whichever host the visitor used. */
    public function url(): string
    {
        $root = rtrim((string) config('app.url'), '/');

        return $this->isHome() ? $root.'/' : $root.$this->path();
    }

    public function view(): string
    {
        return 'pages.'.$this->template;
    }

    // ---- What goes in <head> ---------------------------------------------

    public function metaTitle(): string
    {
        if (filled($this->seo_title)) {
            return $this->seo_title;
        }

        $settings = SeoSetting::current();

        return trim($this->name.' '.$settings->title_separator.' '.$settings->site_name);
    }

    public function metaDescription(): ?string
    {
        return $this->meta_description ?: SeoSetting::current()->default_meta_description;
    }

    public function canonical(): string
    {
        return $this->canonical_url ?: $this->url();
    }

    /** Listed in /sitemap.xml: live, indexable, ticked "Include in the XML sitemap", and canonical to itself. */
    public function belongsInSitemap(): bool
    {
        return $this->is_enabled
            && ! $this->template_missing
            && $this->robots_index
            && $this->in_sitemap
            && rtrim($this->canonical(), '/') === rtrim($this->url(), '/');
    }

    /** When the page last changed, for the sitemap's <lastmod>. */
    public function lastModified(): ?CarbonInterface
    {
        return collect([$this->template_updated_at, $this->seo_updated_at, $this->updated_at])->filter()->max();
    }

    /** Bundled fallback, used when neither the page nor SEO Settings has a share image. */
    public const DEFAULT_SHARE_IMAGE = 'assets/og/pabilipo-share.jpg';

    public function shareTitle(): string
    {
        return $this->og_title ?: $this->metaTitle();
    }

    public function shareDescription(): ?string
    {
        return $this->og_description ?: $this->metaDescription();
    }

    /**
     * The page's share image, else the site default from SEO Settings, else the bundled one.
     *
     * @return array{url: string, width: ?int, height: ?int, type: ?string}
     */
    public function shareImage(): array
    {
        $root = rtrim((string) config('app.url'), '/');
        $upload = $this->og_image ?: SeoSetting::current()->default_og_image;

        if ($upload && Storage::disk('public')->exists($upload)) {
            $file = Storage::disk('public')->path($upload);
            $url = $root.'/storage/'.ltrim(str_replace('\\', '/', $upload), '/');
        } else {
            $file = public_path(self::DEFAULT_SHARE_IMAGE);
            $url = $root.'/'.self::DEFAULT_SHARE_IMAGE;
        }

        $size = is_file($file) ? @getimagesize($file) : false;

        return [
            'url' => $url,
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
            'type' => $size['mime'] ?? null,
        ];
    }

    public function robots(): string
    {
        return ($this->robots_index ? 'index' : 'noindex').', '.($this->robots_follow ? 'follow' : 'nofollow');
    }

    // ---- SEO checklist (shown in the admin, like Yoast's traffic light) ----

    /** @return list<array{ok: bool, warn?: bool, text: string}> */
    public function seoChecks(): array
    {
        $title = $this->metaTitle();
        $description = (string) $this->metaDescription();
        $keyword = mb_strtolower(trim((string) $this->focus_keyword));
        $titleLength = mb_strlen($title);
        $descriptionLength = mb_strlen($description);

        $checks = [];
        $checks[] = ['ok' => $titleLength >= 30 && $titleLength <= 60, 'text' => "Title length: {$titleLength} characters (aim for 30–60)"];
        $checks[] = ['ok' => $descriptionLength >= 70 && $descriptionLength <= 160, 'text' => "Meta description length: {$descriptionLength} characters (aim for 70–160)"];

        if ($keyword === '') {
            $checks[] = ['ok' => false, 'text' => 'No focus keyword set'];
        } else {
            $checks[] = ['ok' => str_contains(mb_strtolower($title), $keyword), 'text' => 'Focus keyword appears in the title'];
            $checks[] = ['ok' => str_contains(mb_strtolower($description), $keyword), 'text' => 'Focus keyword appears in the meta description'];
            if (! $this->isHome()) {
                $checks[] = ['ok' => str_contains($this->slug, Str::slug($keyword)), 'text' => 'Focus keyword appears in the URL'];
            }
        }

        // A share image always exists (page, site default or bundled), so this one is advice, not a failure.
        $checks[] = ['ok' => true, 'text' => filled($this->og_image) ? 'Page has its own share image' : 'Uses the default share image (fine, but a page-specific one gets more clicks)'];
        $checks[] = ['ok' => $this->robots_index, 'text' => $this->robots_index ? 'Page can be indexed' : 'Page is set to noindex'];

        return $checks;
    }

    /** green | amber | red */
    public function seoStatus(): string
    {
        $checks = $this->seoChecks();
        $passed = count(array_filter($checks, fn ($check) => $check['ok']));
        $ratio = $passed / max(1, count($checks));

        return match (true) {
            $ratio >= .85 => 'green',
            $ratio >= .5 => 'amber',
            default => 'red',
        };
    }
}
