<?php

namespace Tests\Feature;

use App\Support\Asset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_fonts_are_self_hosted(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('fonts.gstatic.com', $html);

        preg_match_all('#url\((/assets/fonts/[^)]+\.woff2)\)#', $html, $fonts);
        $this->assertCount(4, $fonts[1]);
        foreach ($fonts[1] as $font) {
            $this->assertFileExists(public_path($font));
        }
    }

    public function test_css_and_js_are_versioned_for_long_caching(): void
    {
        $this->get('/')
            ->assertSee('href="/styles.css?v='.filemtime(public_path('styles.css')).'"', false)
            ->assertSee('src="/main.js?v='.filemtime(public_path('main.js')).'"', false);
    }

    public function test_the_lcp_image_is_preloaded(): void
    {
        $this->get('/')->assertSee('<link rel="preload" as="image" href="/assets/generated/scene-store.webp"', false);
    }

    public function test_missing_files_are_left_unversioned(): void
    {
        $this->assertSame('/nope.css', Asset::versioned('nope.css'));
    }
}
