<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SeoSetting;
use App\Support\StructuredData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoOutputTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function home(): Page
    {
        return Page::query()->where('template', 'home')->first();
    }

    /** @return array<string, mixed> */
    private function jsonLd(string $html): array
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $this->assertNotEmpty($match, 'No JSON-LD block found');

        return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_homepage_has_open_graph_and_twitter_tags(): void
    {
        $root = rtrim(config('app.url'), '/');

        $this->get('/')
            ->assertSee('<meta property="og:type" content="website" />', false)
            ->assertSee('<meta property="og:locale" content="en_PH" />', false)
            ->assertSee('<meta property="og:title" content="Pabili Po: Your Business. One Platform." />', false)
            ->assertSee('<meta property="og:url" content="'.$root.'/" />', false)
            ->assertSee('<meta property="og:image" content="'.$root.'/assets/og/pabilipo-share.jpg" />', false)
            ->assertSee('<meta property="og:image:width" content="1200" />', false)
            ->assertSee('<meta property="og:image:height" content="630" />', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image" />', false);
    }

    public function test_share_fields_override_seo_fields(): void
    {
        $this->home()->update(['og_title' => 'Order from your suki store', 'og_description' => 'Water, LPG, groceries.']);

        $this->get('/')
            ->assertSee('<meta property="og:title" content="Order from your suki store" />', false)
            ->assertSee('<meta name="twitter:description" content="Water, LPG, groceries." />', false)
            ->assertSee('<title>Pabili Po: Your Business. One Platform.</title>', false);
    }

    public function test_homepage_json_ld_has_organization_website_and_webpage(): void
    {
        $data = $this->jsonLd($this->get('/')->getContent());
        $types = array_column($data['@graph'], '@type');

        $this->assertSame('https://schema.org', $data['@context']);
        $this->assertSame(['Organization', 'WebSite', 'WebPage'], $types);

        [$organization, $website, $webPage] = $data['@graph'];
        $this->assertSame('Philippines', $organization['areaServed']['name']);
        $this->assertSame($organization['@id'], $website['publisher']['@id']);
        $this->assertSame($website['@id'], $webPage['isPartOf']['@id']);
        $this->assertSame($organization['@id'], $webPage['about']['@id']);
        $this->assertArrayNotHasKey('breadcrumb', $webPage);
    }

    public function test_social_profiles_become_same_as(): void
    {
        $settings = SeoSetting::current();
        $settings->social_profiles = ['https://www.facebook.com/pabilipo'];
        $settings->save();

        $organization = $this->jsonLd($this->get('/')->getContent())['@graph'][0];

        $this->assertSame(['https://www.facebook.com/pabilipo'], $organization['sameAs']);
    }

    public function test_inner_pages_get_a_breadcrumb_and_their_schema_type(): void
    {
        $page = new Page(['name' => 'About Us', 'slug' => 'about-us', 'is_enabled' => true, 'schema_type' => 'AboutPage']);
        $page->template = 'about';
        $page->save();

        $graph = StructuredData::for($page)['@graph'];

        $this->assertSame('AboutPage', $graph[2]['@type']);
        $this->assertSame('BreadcrumbList', $graph[3]['@type']);
        $this->assertSame('About Us', $graph[3]['itemListElement'][1]['name']);
    }

    public function test_extra_json_ld_is_added_to_the_graph(): void
    {
        $this->home()->update(['schema_extra' => json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [['@type' => 'Question', 'name' => 'What is Pabili Po?']],
        ])]);

        $graph = $this->jsonLd($this->get('/')->getContent())['@graph'];

        $this->assertSame('FAQPage', end($graph)['@type']);
        $this->assertArrayNotHasKey('@context', end($graph));
    }

    public function test_json_ld_cannot_break_out_of_its_script_tag(): void
    {
        $this->home()->update(['meta_description' => 'Fast </script><script>alert(1)</script> delivery']);

        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('</script><script>alert(1)', $html);
        $this->assertStringContainsString('Fast </script><script>alert(1)</script> delivery', $this->jsonLd($html)['@graph'][2]['description']);
    }
}
