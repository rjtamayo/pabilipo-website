<?php

namespace App\Support;

class Asset
{
    /**
     * "/styles.css?v=1733712000": the version changes whenever the file does, so browsers
     * can cache CSS and JS for a year (see public/.htaccess) and still get every update.
     */
    public static function versioned(string $path): string
    {
        $path = '/'.ltrim($path, '/');
        $file = public_path($path);

        return is_file($file) ? $path.'?v='.filemtime($file) : $path;
    }
}
