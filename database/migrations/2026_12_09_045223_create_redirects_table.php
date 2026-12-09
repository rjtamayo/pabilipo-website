<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();           // normalised: "/about-us" (no domain, no trailing slash)
            $table->string('to_url')->nullable();            // "/", "/contact" or a full URL; empty for 410
            $table->unsignedSmallInteger('status_code')->default(301);  // 301, 302 or 410
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('hits')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
    }
};
