<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SeoSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class SitemapRobotsTest extends TestCase
{
    use RefreshDatabase;

    private string $viewDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        // Inner pages need a template file to count as live; fake them for this test.
        $this->viewDir = storage_path('framework/testing/sitemap-views');
        @mkdir($this->viewDir.'/pages', 0777, true);
        View::addLocation($this->viewDir);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->viewDir.'/pages/*.blade.php') ?: []);
        parent::tearDown();
    }

    /** @param array<string, mixed> $attributes */
    private function page(string $template, array $attributes = []): Page
    {
        file_put_contents($this->viewDir."/pages/{$template}.blade.php", 'ok');

        $page = new Page;
        $page->forceFill(array_merge([
            'template' => $template,
            'name' => ucfirst($template),
            'slug' => $template,
            'is_enabled' => true,
            'robots_index' => true,
            'robots_follow' => true,
            'in_sitemap' => true,
        ], $attributes))->save();

        return $page;
    }

    private function sitemapLocs(): array
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Sitemap is not valid XML');

        return array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
    }

    public function test_sitemap_lists_the_homepage_with_lastmod(): void
    {
        $root = rtrim(config('app.url'), '/');

        $this->assertSame([$root.'/'], $this->sitemapLocs());
        $this->get('/sitemap.xml')
            ->assertSee('xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', false)
            ->assertSee('<lastmod>', false);
    }

    public function test_sitemap_lists_only_live_indexable_self_canonical_pages(): void
    {
        $root = rtrim(config('app.url'), '/');

        $this->page('about-us');
        $this->page('draft', ['is_enabled' => false]);
        $this->page('hidden', ['robots_index' => false]);
        $this->page('unlisted', ['in_sitemap' => false]);
        $this->page('copy', ['canonical_url' => $root.'/about-us']);
        $this->page('gone', ['template_missing' => true]);
        $this->page('own-canonical', ['canonical_url' => $root.'/own-canonical']);

        $this->assertSame(
            [$root.'/', $root.'/about-us', $root.'/own-canonical'],
            $this->sitemapLocs(),
        );
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $response = $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

        $this->assertSame("User-agent: *\nDisallow: /\n", $response->getContent());
    }

    public function test_robots_uses_default_rules_and_sitemap_line_in_production(): void
    {
        $this->app['env'] = 'production';
        $root = rtrim(config('app.url'), '/');

        $this->assertSame(
            "User-agent: *\nDisallow: /admin\n\nSitemap: {$root}/sitemap.xml\n",
            $this->get('/robots.txt')->assertOk()->getContent(),
        );
    }

    public function test_robots_uses_settings_and_keeps_a_custom_sitemap_line(): void
    {
        $this->app['env'] = 'production';
        $root = rtrim(config('app.url'), '/');

        SeoSetting::current()->update(['robots_txt' => "User-agent: *\r\nDisallow: /admin\r\nDisallow: /cart"]);
        $this->assertSame(
            "User-agent: *\nDisallow: /admin\nDisallow: /cart\n\nSitemap: {$root}/sitemap.xml\n",
            $this->get('/robots.txt')->getContent(),
        );

        SeoSetting::current()->update(['robots_txt' => "User-agent: *\nDisallow:\n\nSitemap: https://example.com/custom.xml"]);
        $this->assertSame(
            "User-agent: *\nDisallow:\n\nSitemap: https://example.com/custom.xml\n",
            $this->get('/robots.txt')->getContent(),
        );
    }
}
