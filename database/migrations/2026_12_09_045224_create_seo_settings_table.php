<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A single row: site-wide SEO defaults.
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();

            $table->string('site_name')->default('Pabili Po');
            $table->string('title_separator', 10)->default('|');
            $table->text('default_meta_description')->nullable();
            $table->string('default_og_image')->nullable();

            // Organization (JSON-LD)
            $table->string('organization_name')->default('Pabili Po');
            $table->string('organization_logo')->nullable();
            $table->text('organization_description')->nullable();
            $table->json('social_profiles')->nullable();     // list of URLs

            // Analytics and verification
            $table->string('ga4_id')->nullable();
            $table->string('gtm_id')->nullable();
            $table->string('google_site_verification')->nullable();
            $table->string('bing_site_verification')->nullable();

            // robots.txt (production only; other environments always block crawlers)
            $table->text('robots_txt')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};
