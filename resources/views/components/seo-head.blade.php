@props(['page'])
{{-- SEO tags for every page, filled from the page's settings in the admin panel. Phase 3 adds Open Graph, Twitter and JSON-LD here. --}}
  <title>{{ $page->metaTitle() }}</title>
@if ($page->metaDescription())
  <meta name="description" content="{{ $page->metaDescription() }}" />
@endif
  <link rel="canonical" href="{{ $page->canonical() }}" />
@if (! $page->robots_index || ! $page->robots_follow)
  <meta name="robots" content="{{ $page->robots() }}" />
@endif
