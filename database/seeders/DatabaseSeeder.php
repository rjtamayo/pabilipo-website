<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\SeoSetting;
use App\Support\PageTemplates;
use Illuminate\Database\Seeder;

/**
 * First-time setup, safe to run again: `php artisan db:seed --force`.
 * Users are created with `php artisan users:create-admin`, not here.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PageTemplates::sync();

        // The homepage is live from day one; every other template starts disabled.
        Page::query()->where('template', 'home')->update(['is_enabled' => true]);

        $settings = SeoSetting::current();
        if (blank($settings->default_meta_description)) {
            $settings->default_meta_description = 'Pabili Po connects local buyers with community merchants and gives businesses e-commerce and POS tools in one platform.';
            $settings->organization_description = 'Pabili Po is a Philippine platform that connects neighbourhood shops with local customers, with online ordering, payments, delivery and POS tools.';
            $settings->save();
        }
    }
}
