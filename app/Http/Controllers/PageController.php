<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves every page URL:
 *   1. a redirect from the admin's Redirects list, if one matches (one hop, no chains)
 *   2. a URL with a trailing slash goes to the same URL without it (301)
 *   3. an enabled page whose template exists
 *   4. otherwise 404
 */
class PageController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $rawPath = '/'.ltrim((string) parse_url($request->getRequestUri(), PHP_URL_PATH), '/');

        if ($redirect = Redirect::findFor($rawPath)) {
            $redirect->recordHit();

            if ($redirect->status_code === 410 || blank($redirect->to_url)) {
                abort(410);
            }

            return redirect()->to($redirect->to_url, $redirect->status_code);
        }

        $slug = Page::normaliseSlug($request->path());
        $page = Page::query()->live()->where('slug', $slug)->first();

        if (! $page || ! View::exists($page->view())) {
            abort(404);
        }

        // One URL per page: "/about-us/" => "/about-us"
        if ($rawPath !== '/' && str_ends_with($rawPath, '/')) {
            $query = $request->getQueryString();

            return redirect()->to($page->path().($query ? '?'.$query : ''), 301);
        }

        return response()->view($page->view(), ['page' => $page]);
    }
}
