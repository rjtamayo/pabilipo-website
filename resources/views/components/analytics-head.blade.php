@php
  // Only the live site (APP_ENV=production) reports to Google/Bing, so staging and local
  // visits never pollute the analytics or claim ownership of the wrong host.
  $settings = \App\Models\SeoSetting::current();
  $live = app()->isProduction();
  $google = $settings->verificationCode('google_site_verification');
  $bing = $settings->verificationCode('bing_site_verification');
@endphp
@if ($live)
@if ($google)
  <meta name="google-site-verification" content="{{ $google }}" />
@endif
@if ($bing)
  <meta name="msvalidate.01" content="{{ $bing }}" />
@endif
@if ($settings->gtm_id)
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@js($settings->gtm_id));</script>
@endif
@if ($settings->ga4_id)
  <!-- Google Analytics 4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($settings->ga4_id) }}"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@js($settings->ga4_id));</script>
@endif
@endif
