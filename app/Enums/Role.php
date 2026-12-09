<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';            // everything, including users and enabling pages
    case SeoEditor = 'seo_editor';   // page SEO, redirects and SEO settings
    case Developer = 'developer';    // read-only, plus re-running the template sync

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::SeoEditor => 'SEO Editor',
            self::Developer => 'Developer',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
