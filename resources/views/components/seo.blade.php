{{--
    Title, description, canonical, Open Graph and the Organization structured data.
    <x-seo title="Golden Triangle tour, 6 days: private car and driver" description="..." />
    The site name is added to the title unless the title already contains it.
--}}
@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'noindex' => false,
    'type' => 'website',
])

@php
    $siteName = config('site.name');
    $fullTitle = $title
        ? (str_contains($title, $siteName) ? $title : $title.' | '.$siteName)
        : $siteName.': '.config('site.tagline');
    $description = $description ?: config('site.tagline').'.';
    $canonical = url()->current();
    $imageUrl = $image ? asset($image) : null;
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $siteName,
        'url' => url('/'),
        'email' => config('site.email'),
        'telephone' => config('site.phone'),
    ];
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
@if ($noindex)
    <meta name="robots" content="noindex">
@endif
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $title ?? $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
@if ($imageUrl)
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
@else
    <meta name="twitter:card" content="summary">
@endif
<script type="application/ld+json">{!! json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
