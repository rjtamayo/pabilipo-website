@php($gtm = app()->isProduction() ? \App\Models\SeoSetting::current()->gtm_id : null)
@if ($gtm)
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtm) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
