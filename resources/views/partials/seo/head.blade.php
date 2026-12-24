{{-- Expects: $seo (App\Support\Seo) --}}
<title>{{ $seo->title }}</title>
<meta name="description" content="{{ $seo->description }}">
<meta name="robots" content="{{ $seo->robots() }}">
<meta name="author" content="Anand Dubey">
<link rel="canonical" href="{{ $seo->canonical }}">

<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:site_name" content="{{ $seo->siteName() }}">
<meta property="og:locale" content="{{ config('seo.locale') }}">
<meta property="og:title" content="{{ $seo->title }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $seo->canonical }}">
<meta property="og:image" content="{{ $seo->imageUrl() }}">
<meta property="og:image:alt" content="{{ $seo->imageAlt() }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->title }}">
<meta name="twitter:description" content="{{ $seo->description }}">
<meta name="twitter:image" content="{{ $seo->imageUrl() }}">
<meta name="twitter:image:alt" content="{{ $seo->imageAlt() }}">

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="alternate" type="text/plain" href="{{ route('llms') }}" title="LLM-readable site summary">

<script type="application/ld+json">{!! $seo->jsonLd() !!}</script>
