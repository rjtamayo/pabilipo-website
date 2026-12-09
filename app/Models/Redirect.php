<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['from_path', 'to_url', 'status_code', 'is_enabled', 'note'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'status_code' => 'integer',
            'hits' => 'integer',
            'last_hit_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $redirect) {
            $redirect->from_path = self::normalisePath($redirect->from_path);
        });
    }

    /**
     * "https://pabilipo.ph/About-Us/?x=1" and "about-us/" both become "/about-us".
     * Matching ignores case, the domain, the query string and the trailing slash.
     */
    public static function normalisePath(?string $path): string
    {
        $path = (string) parse_url(trim((string) $path), PHP_URL_PATH);
        $path = '/'.trim(rawurldecode($path), '/');

        return mb_strtolower($path);
    }

    public static function findFor(string $path): ?self
    {
        return static::query()
            ->where('is_enabled', true)
            ->where('from_path', self::normalisePath($path))
            ->first();
    }

    public function recordHit(): void
    {
        static::query()->whereKey($this->getKey())->update([
            'hits' => $this->hits + 1,
            'last_hit_at' => now(),
        ]);
    }
}
