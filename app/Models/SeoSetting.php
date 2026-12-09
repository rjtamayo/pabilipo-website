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

    /**
     * A verification code as the meta tag needs it. Accepts the bare code or the whole
     * <meta ... content="..."> tag pasted from Search Console / Bing Webmaster Tools.
     */
    public function verificationCode(string $field): ?string
    {
        $value = trim((string) $this->{$field});

        if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $value, $match)) {
            $value = trim($match[1]);
        }

        return $value !== '' ? $value : null;
    }

    /** The single settings row, cached until it changes. */
    public static function current(): self
    {
        return Cache::rememberForever('seo_settings', fn () => static::query()->first() ?? static::query()->create()->refresh());
    }
}
