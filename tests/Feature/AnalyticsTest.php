<?php

namespace Tests\Feature;

use App\Models\SeoSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        SeoSetting::current()->update([
            'ga4_id' => 'G-ABC123',
            'gtm_id' => 'GTM-XYZ789',
            'google_site_verification' => 'google-code-1',
            'bing_site_verification' => '<meta name="msvalidate.01" content="BING123" />',
        ]);
    }

    public function test_nothing_is_output_outside_production(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('googletagmanager.com', false)
            ->assertDontSee('google-site-verification', false)
            ->assertDontSee('msvalidate.01', false);
    }

    public function test_production_outputs_tags_and_verification(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="google-site-verification" content="google-code-1" />', false)
            ->assertSee('<meta name="msvalidate.01" content="BING123" />', false)
            ->assertSee("'dataLayer','GTM-XYZ789'", false)
            ->assertSee('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-XYZ789"', false)
            ->assertSee('<script async src="https://www.googletagmanager.com/gtag/js?id=G-ABC123"></script>', false)
            ->assertSee("gtag('config','G-ABC123')", false);
    }

    public function test_empty_settings_output_nothing_in_production(): void
    {
        $this->app['env'] = 'production';
        SeoSetting::current()->update([
            'ga4_id' => null, 'gtm_id' => null, 'google_site_verification' => null, 'bing_site_verification' => ' ',
        ]);

        $this->get('/')
            ->assertDontSee('googletagmanager.com', false)
            ->assertDontSee('google-site-verification', false)
            ->assertDontSee('msvalidate.01', false);
    }

    public function test_values_cannot_break_out_of_the_page(): void
    {
        $this->app['env'] = 'production';
        SeoSetting::current()->update([
            'gtm_id' => "GTM-1');alert(1);//",
            'google_site_verification' => '"><script>alert(1)</script>',
        ]);

        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString("alert(1);//'", $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }

    public function test_admin_panel_never_loads_analytics(): void
    {
        $this->app['env'] = 'production';

        $this->get('/admin/login')->assertDontSee('googletagmanager.com', false);
    }
}
