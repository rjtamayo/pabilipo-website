<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request as LaravelRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CutoverTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Answer the check command's HTTP requests with this app, so the map and the routing are tested
     * together. Raw requests through the kernel: the test client would drop trailing slashes.
     */
    private function answerHttpWithThisApp(): void
    {
        Http::fake(function (ClientRequest $request) {
            $response = $this->app->make(Kernel::class)->handle(LaravelRequest::create($request->url()));

            return Http::response($response->getContent(), $response->getStatusCode(), $response->headers->all());
        });
    }

    private function enableLegalPages(): void
    {
        Page::query()->whereIn('slug', ['privacy-policy', 'terms-and-conditions'])->update(['is_enabled' => true]);
    }

    public function test_legal_pages_are_detected_and_start_disabled(): void
    {
        $this->assertFalse(Page::query()->where('slug', 'privacy-policy')->value('is_enabled'));
        $this->assertFalse(Page::query()->where('slug', 'terms-and-conditions')->value('is_enabled'));
        $this->get('/privacy-policy')->assertNotFound();
    }

    public function test_legal_pages_render_with_their_seo_and_homepage_links(): void
    {
        $this->enableLegalPages();

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('<title>Pabili Po Privacy Policy | Data Protection</title>', false)
            ->assertSee('<h1>Pabilipo Privacy Policy</h1>', false)
            ->assertSee('Republic Act No. 10173')
            ->assertSee('href="/#how"', false)
            ->assertSee('href="#contact"', false);

        $this->get('/terms-and-conditions')->assertOk()->assertSee('<h1>Pabilipo Terms and Conditions</h1>', false);
    }

    public function test_homepage_links_stay_in_page(): void
    {
        $this->get('/')->assertSee('href="#how"', false)->assertDontSee('href="/#how"', false);
    }

    public function test_import_is_repeatable_and_keeps_admin_changes(): void
    {
        $this->artisan('redirects:import-wordpress')->assertSuccessful();
        $count = Redirect::query()->count();
        $this->assertSame(33, $count);

        Redirect::query()->where('from_path', '/about-us')->update(['to_url' => '/about']);
        $this->artisan('redirects:import-wordpress')->assertSuccessful();
        $this->assertSame($count, Redirect::query()->count());
        $this->assertSame('/about', Redirect::query()->where('from_path', '/about-us')->value('to_url'));

        $this->artisan('redirects:import-wordpress --force')->assertSuccessful();
        $this->assertSame('/#offer', Redirect::query()->where('from_path', '/about-us')->value('to_url'));
    }

    public function test_every_old_wordpress_url_lands_correctly(): void
    {
        $this->enableLegalPages();
        $this->artisan('redirects:import-wordpress')->assertSuccessful();

        $this->answerHttpWithThisApp();

        $this->artisan('site:check-cutover http://localhost')
            ->expectsOutputToContain('All checks passed.')
            ->assertSuccessful();
    }

    public function test_the_check_fails_when_a_legal_page_is_still_disabled(): void
    {
        $this->artisan('redirects:import-wordpress')->assertSuccessful();

        $this->answerHttpWithThisApp();

        $this->artisan('site:check-cutover http://localhost')->assertFailed();
    }
}
