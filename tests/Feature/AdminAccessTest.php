<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function userWith(Role $role, bool $active = true): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => $active]);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_panel_is_never_indexed(): void
    {
        $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_admin_can_open_every_screen(): void
    {
        $this->actingAs($this->userWith(Role::Admin));
        $home = Page::query()->first();

        $this->get('/admin')->assertOk();
        $this->get('/admin/pages')->assertOk()->assertSee('Home');
        $this->get("/admin/pages/{$home->id}/edit")->assertOk()->assertSee('Google preview');
        $this->get('/admin/redirects')->assertOk();
        $this->get('/admin/redirects/create')->assertOk();
        $this->get('/admin/seo-settings')->assertOk();
        $this->get('/admin/users')->assertOk();
    }

    public function test_seo_editor_can_edit_seo_but_not_users(): void
    {
        $this->actingAs($this->userWith(Role::SeoEditor));
        $home = Page::query()->first();

        $this->get("/admin/pages/{$home->id}/edit")->assertOk();
        $this->get('/admin/redirects')->assertOk();
        $this->get('/admin/seo-settings')->assertOk();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_developer_is_read_only(): void
    {
        $this->actingAs($this->userWith(Role::Developer));
        $home = Page::query()->first();

        $this->get('/admin/pages')->assertOk();
        $this->get("/admin/pages/{$home->id}/edit")->assertForbidden();
        $this->get('/admin/redirects')->assertForbidden();
        $this->get('/admin/seo-settings')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_deactivated_users_cannot_use_the_panel(): void
    {
        $this->actingAs($this->userWith(Role::Admin, active: false));

        $this->get('/admin')->assertForbidden();
    }
}
