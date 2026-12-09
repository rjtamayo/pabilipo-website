<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>@yield('title')</title>
  <meta name="description" content="@yield('description')" />
  <meta name="theme-color" content="#3F5EE3" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="preload" as="image" href="/assets/logo.webp" type="image/webp" />
  <link rel="preload" as="image" href="/assets/generated/scene-rider.webp" type="image/webp" />
  <link rel="stylesheet" href="/styles.css" />
  <script>document.documentElement.classList.add('js')</script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <!-- ============ HEADER ============ -->
  <x-site-header />

  @yield('content')

  <!-- ============ FOOTER ============ -->
  <x-site-footer />

  <script src="/main.js" defer></script>
</body>
</html>
