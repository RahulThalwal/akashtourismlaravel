{{--
    Inner page hero: breadcrumb, H1 on the left, short text and one action on the right,
    then an optional wide photo. No text sits on the photo.

    <x-page-hero title="..." :breadcrumb="[...]" image="images/..." image-alt="...">
        <p>Short text</p>
        <x-slot:action><x-button href="...">Get my quote</x-button></x-slot:action>
    </x-page-hero>
--}}
@props([
    'title',
    'breadcrumb' => [],
    'image' => null,
    'imageAlt' => '',
])

<section {{ $attributes->class('page-hero') }} aria-labelledby="page-title">
    <div class="container page-hero__inner">
        <div class="page-hero__heading">
            <x-breadcrumb :items="$breadcrumb" />
            <h1 class="page-hero__title" id="page-title">{{ $title }}</h1>
        </div>
        @if ($slot->isNotEmpty() || isset($action))
            <div class="page-hero__aside">
                {{ $slot }}
                {{ $action ?? '' }}
            </div>
        @endif
    </div>
    @if ($image)
        <img class="page-hero__image" src="{{ asset($image) }}" alt="{{ $imageAlt }}" fetchpriority="high">
    @endif
</section>
