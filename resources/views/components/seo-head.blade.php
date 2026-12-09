@props(['page'])
@php
  $settings = \App\Models\SeoSetting::current();
  $shareImage = $page->shareImage();
@endphp
{{-- SEO tags for every page, filled from the page's settings in the admin panel (/admin). --}}
  <title>{{ $page->metaTitle() }}</title>
@if ($page->metaDescription())
  <meta name="description" content="{{ $page->metaDescription() }}" />
@endif
  <link rel="canonical" href="{{ $page->canonical() }}" />
@if (! $page->robots_index || ! $page->robots_follow)
  <meta name="robots" content="{{ $page->robots() }}" />
@endif

  <!-- Open Graph (Facebook, Messenger, LinkedIn) -->
  <meta property="og:locale" content="en_PH" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="{{ $settings->site_name }}" />
  <meta property="og:title" content="{{ $page->shareTitle() }}" />
@if ($page->shareDescription())
  <meta property="og:description" content="{{ $page->shareDescription() }}" />
@endif
  <meta property="og:url" content="{{ $page->canonical() }}" />
  <meta property="og:image" content="{{ $shareImage['url'] }}" />
@if ($shareImage['width'] && $shareImage['height'])
  <meta property="og:image:width" content="{{ $shareImage['width'] }}" />
  <meta property="og:image:height" content="{{ $shareImage['height'] }}" />
@endif
@if ($shareImage['type'])
  <meta property="og:image:type" content="{{ $shareImage['type'] }}" />
@endif
  <meta property="og:image:alt" content="{{ $page->shareTitle() }}" />

  <!-- X (Twitter) -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $page->shareTitle() }}" />
@if ($page->shareDescription())
  <meta name="twitter:description" content="{{ $page->shareDescription() }}" />
@endif
  <meta name="twitter:image" content="{{ $shareImage['url'] }}" />
