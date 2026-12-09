<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            // From the Blade template (kept in step by `php artisan pages:sync`)
            $table->string('template')->unique();            // e.g. "home" => resources/views/pages/home.blade.php
            $table->string('name');                          // "Page:" line in the template header
            $table->boolean('template_missing')->default(false);
            $table->timestamp('template_updated_at')->nullable();

            // Managed in the admin panel
            $table->string('slug')->unique();                // "/" for the homepage, otherwise "about-us"
            $table->boolean('is_enabled')->default(false);

            // Search result
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('focus_keyword')->nullable();

            // Indexing
            $table->string('canonical_url')->nullable();     // empty = the page's own URL
            $table->boolean('robots_index')->default(true);
            $table->boolean('robots_follow')->default(true);
            $table->boolean('in_sitemap')->default(true);

            // Social sharing
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();

            // Structured data
            $table->string('schema_type')->default('WebPage');
            $table->longText('schema_extra')->nullable();    // extra JSON-LD, added as-is

            $table->timestamp('seo_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
