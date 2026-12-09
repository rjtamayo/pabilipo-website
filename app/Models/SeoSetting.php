<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoSetting extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'social_profiles' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('seo_settings'));
    }

    /** The single settings row, cached until it changes. */
    public static function current(): self
    {
        return Cache::rememberForever('seo_settings', fn () => static::query()->first() ?? static::query()->create()->refresh());
    }
}
