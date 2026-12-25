{{--
    The one layout for every page on the new design.

    @extends('layouts.app')
    @section('seo') <x-seo title="..." description="..." /> @endsection
    @section('content') ... @endsection
    @section('mobile-bar') <x-mobile-bar :whatsapp="..." /> @endsection   (optional)

    $navTours, $navDestinations and $toursIndexUrl come from App\View\Composers\NavigationComposer.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @yield('seo')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/icon.png') }}" type="image/png">
    <link rel="preload" href="{{ asset('fonts/anek-latin-var-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/mukta-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    @include('layouts.partials.site-header')

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('layouts.partials.site-footer')

    @hasSection('mobile-bar')
        @yield('mobile-bar')
    @else
        <x-mobile-bar />
    @endif
</body>
</html>
