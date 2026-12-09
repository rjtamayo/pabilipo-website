<?php

/*
 * Every URL the WordPress site at pabilipo.ph listed in its Yoast sitemaps (December 2026),
 * plus WordPress's own sitemap and feed URLs, and what each one does after the switch to Laravel.
 *
 *   'redirect' => [status, target]   loaded into the admin's Redirects list by `php artisan redirects:import-wordpress`
 *   'page'     => slug               served by a Laravel page (the old URL's trailing slash is removed with a 301)
 *
 * Decisions (approved): old pages go to the homepage for now, to the matching section where there is one;
 * blog posts go to the homepage; junk URLs are Gone (410); /report-a-violation/ is a temporary 302 until
 * its form is rebuilt; privacy and terms are Laravel pages.
 */

return [
    // ---- Pages ------------------------------------------------------------------
    '/about-us/' => ['redirect' => [301, '/#offer']],
    '/how-it-works/' => ['redirect' => [301, '/#how']],
    '/our-vision/' => ['redirect' => [301, '/#mission']],
    '/for-businesses/' => ['redirect' => [301, '/#for-businesses']],
    '/sell-on-pabili-po/' => ['redirect' => [301, '/#business']],
    '/put-your-business-online/' => ['redirect' => [301, '/#business']],
    '/pay-your-business-online/' => ['redirect' => [301, '/#business']],
    '/merchant-tools/' => ['redirect' => [301, '/#merchants']],
    '/pricing-page/' => ['redirect' => [301, '/#offer']],
    '/shop/' => ['redirect' => [301, '/#shoppers']],
    '/categories/' => ['redirect' => [301, '/#shoppers']],
    '/contact-us/' => ['redirect' => [301, '/#contact']],
    '/contact-form/' => ['redirect' => [301, '/#contact']],
    '/blogs/' => ['redirect' => [301, '/']],
    '/ecomex-visitors/' => ['redirect' => [301, '/']],
    '/pabili-po-local-metro-manila/' => ['redirect' => [301, '/']],
    '/pabili-po-local-cagayan-de-oro/' => ['redirect' => [301, '/']],
    '/is-your-neighbourhood-business-reaching-local-customers-join-pabili-po-local-mandaluyong/' => ['redirect' => [301, '/']],
    '/report-a-violation/' => ['redirect' => [302, '/']],
    '/pillar-page-change-to-for-business-page/' => ['redirect' => [410, null]],
    '/privacy-policy/' => ['page' => 'privacy-policy'],
    '/terms-and-conditions/' => ['page' => 'terms-and-conditions'],

    // ---- Blog posts -------------------------------------------------------------
    '/5-tips-for-finding-what-you-need-in-your-neighborhood/' => ['redirect' => [301, '/']],
    '/the-growing-importance-of-online-buying-and-selling/' => ['redirect' => [301, '/']],
    '/meet-pabili-po-local-at-ecomex-philippines-2026/' => ['redirect' => [301, '/']],
    '/3893-2/' => ['redirect' => [410, null]],

    // ---- WordPress archives, sitemaps and feeds --------------------------------
    '/category/uncategorized/' => ['redirect' => [410, null]],
    '/author/admin/' => ['redirect' => [410, null]],
    '/sitemap_index.xml' => ['redirect' => [301, '/sitemap.xml']],
    '/page-sitemap.xml' => ['redirect' => [301, '/sitemap.xml']],
    '/post-sitemap.xml' => ['redirect' => [301, '/sitemap.xml']],
    '/category-sitemap.xml' => ['redirect' => [301, '/sitemap.xml']],
    '/author-sitemap.xml' => ['redirect' => [301, '/sitemap.xml']],
    '/feed/' => ['redirect' => [410, null]],
    '/comments/feed/' => ['redirect' => [410, null]],
];
