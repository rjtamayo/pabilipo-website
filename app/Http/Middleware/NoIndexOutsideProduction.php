<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps search engines out of every environment except production
 * (local, staging, Hostinger temporary domains), so they never compete
 * with https://pabilipo.ph in search results.
 *
 * With the "always" parameter (used by the admin panel) it applies everywhere.
 */
class NoIndexOutsideProduction
{
    public function handle(Request $request, Closure $next, ?string $mode = null): Response
    {
        $response = $next($request);

        if ($mode === 'always' || ! app()->isProduction()) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
