{{--
    Page hero: breadcrumb, H1 on the left, short text and one action on the right,
    then an optional wide photo. No text sits on the photo.

    <x-page-hero title="..." :breadcrumb="[...]" photo="jaipur">
        <p>Short text</p>
        <x-slot:action><x-button href="...">Get my quote</x-button></x-slot:action>
    </x-page-hero>

    subtitle: an optional slot under the H1 (the route on tour pages).
    home:  the homepage version: larger H1 and photo, and no breadcrumb.
    photo: a key from config/photos.php.
--}}
@props([
    'title',
    'breadcrumb' => [],
    'photo' => null,
    'home' => false,
])

<section {{ $attributes->class(['page-hero', 'page-hero--home' => $home]) }} aria-labelledby="page-title">
    <div class="container page-hero__inner">
        <div class="page-hero__heading">
            @unless ($home)
                <x-breadcrumb :items="$breadcrumb" />
            @endunless
            <h1 class="page-hero__title" id="page-title">{{ $title }}</h1>
            {{ $subtitle ?? '' }}
        </div>
        @if ($slot->isNotEmpty() || isset($action))
            <div class="page-hero__aside">
                {{ $slot }}
                {{ $action ?? '' }}
            </div>
        @endif
    </div>
    @if ($photo)
        <x-photo :name="$photo" class="page-hero__image" priority />
    @endif
</section>
