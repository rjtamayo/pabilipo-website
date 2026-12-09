@props(['page'])
  <script type="application/ld+json">{!! \App\Support\StructuredData::toJson($page) !!}</script>
