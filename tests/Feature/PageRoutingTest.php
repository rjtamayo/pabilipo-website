<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Redirect;
use App\Support\PageTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_is_served_with_seo_tags_from_the_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Pabili Po: Your Business. One Platform.</title>', false)
            ->assertSee('<meta name="description" content="Pabili Po connects local buyers', false)
            ->assertSee('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/" />', false)
            ->assertSee('class="site-header"', false)
            ->assertSee('class="site-footer"', false);
    }

    public function test_seo_changes_in_the_admin_show_on_the_page(): void
    {
        Page::query()->where('template', 'home')->first()->update([
            'seo_title' => 'Pabili Po App | Order from local shops',
            'robots_index' => false,
        ]);

        $this->get('/')
            ->assertSee('<title>Pabili Po App | Order from local shops</title>', false)
            ->assertSee('<meta name="robots" content="noindex, follow" />', false);
    }

    public function test_non_production_environments_send_noindex(): void
    {
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_disabled_page_returns_404(): void
    {
        Page::query()->where('template', 'home')->update(['is_enabled' => false]);

        $this->get('/')->assertNotFound();
    }

    public function test_unknown_url_returns_404(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }

    public function test_old_wordpress_url_redirects_in_one_hop(): void
    {
        Redirect::query()->create(['from_path' => 'https://pabilipo.ph/About-Us/', 'to_url' => '/', 'status_code' => 301]);

        $this->get('/about-us/')->assertRedirect('/')->assertStatus(301);
        $this->get('/about-us')->assertRedirect('/')->assertStatus(301);
        $this->assertSame(2, Redirect::query()->first()->hits);
    }

    public function test_gone_redirect_returns_410(): void
    {
        Redirect::query()->create(['from_path' => '/3893-2/', 'status_code' => 410]);

        $this->get('/3893-2/')->assertStatus(410);
    }

    public function test_disabled_redirect_is_ignored(): void
    {
        Redirect::query()->create(['from_path' => '/blogs', 'to_url' => '/', 'status_code' => 301, 'is_enabled' => false]);

        $this->get('/blogs')->assertNotFound();
    }

    public function test_trailing_slash_redirects_to_the_url_without_it(): void
    {
        // The test client strips trailing slashes, so send a raw request.
        $page = $this->makePage('slash-test', 'some-page', enabled: true);
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);

        // A page needs its template to be served; fake one for this test.
        $dir = storage_path('framework/testing/views/pages');
        @mkdir($dir, 0777, true);
        file_put_contents($dir.'/slash-test.blade.php', 'ok');
        \Illuminate\Support\Facades\View::addLocation(storage_path('framework/testing/views'));

        try {
            $response = $kernel->handle(\Illuminate\Http\Request::create('/some-page/?a=1'));
            $this->assertSame(301, $response->getStatusCode());
            $this->assertSame(url('/some-page?a=1'), $response->headers->get('Location'));

            $missing = $kernel->handle(\Illuminate\Http\Request::create('/no-such-page/'));
            $this->assertSame(404, $missing->getStatusCode());
        } finally {
            @unlink($dir.'/slash-test.blade.php');
        }
    }

    public function test_changing_a_live_page_url_leaves_a_301_behind(): void
    {
        $page = $this->makePage('about', 'about-us', enabled: true);

        $page->update(['slug' => 'about-pabili-po']);

        $redirect = Redirect::query()->where('from_path', '/about-us')->first();
        $this->assertNotNull($redirect);
        $this->assertSame('/about-pabili-po', $redirect->to_url);
    }

    public function test_slugs_are_normalised(): void
    {
        $this->assertSame('/', Page::normaliseSlug(''));
        $this->assertSame('about-us', Page::normaliseSlug('/About Us/'));
        $this->assertSame('legal/privacy-policy', Page::normaliseSlug('legal/Privacy Policy'));
    }

    public function test_template_header_is_parsed(): void
    {
        $header = PageTemplates::parseHeader("{{--\n  Page: About Us\n  Slug: about-us\n  Title: About | Pabili Po\n--}}\n@extends('layouts.app')");

        $this->assertSame(['page' => 'About Us', 'slug' => 'about-us', 'title' => 'About | Pabili Po'], $header);
        $this->assertSame([], PageTemplates::parseHeader('<div>No header</div>'));
    }

    public function test_sync_marks_pages_whose_template_was_deleted(): void
    {
        $orphan = $this->makePage('deleted-template', 'old-page', enabled: true);

        $result = PageTemplates::sync();

        $this->assertContains('deleted-template', $result['missing']);
        $this->assertTrue($orphan->fresh()->template_missing);
        $this->get('/old-page')->assertNotFound();
    }

    public function test_sync_keeps_admin_changes(): void
    {
        Page::query()->where('template', 'home')->update(['seo_title' => 'Edited in the admin']);

        PageTemplates::sync();

        $this->assertSame('Edited in the admin', Page::query()->where('template', 'home')->value('seo_title'));
        $this->assertTrue(Page::query()->where('template', 'home')->value('is_enabled'));
    }

    private function makePage(string $template, string $slug, bool $enabled): Page
    {
        $page = new Page(['name' => ucfirst($template), 'slug' => $slug, 'is_enabled' => $enabled]);
        $page->template = $template;
        $page->save();

        return $page;
    }
}
