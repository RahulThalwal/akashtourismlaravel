{{--
    A photo from config/photos.php, as WebP in several widths.
    <x-photo name="jaipur" sizes="(min-width: 1024px) 280px, 100vw" class="tour-card__image" />

    sizes:    how wide it shows, so the browser picks the right file. Defaults to full width.
    priority: for the first large photo on a page; loads at once instead of lazily.
    alt:      pass alt="" when the photo is decoration next to a text link that says the same.
    Renders nothing for an unknown key, so the caller decides what to show instead.
--}}
@props([
    'name',
    'sizes' => '100vw',
    'priority' => false,
    'alt' => null,
])

@php
    $photo = config('photos.'.$name);
@endphp

@if ($photo)
    <img
        src="{{ asset('images/photos/'.$name.'-'.$photo['widths'][count($photo['widths']) > 1 ? 1 : 0].'.webp') }}"
        srcset="{{ collect($photo['widths'])->map(fn ($w) => asset('images/photos/'.$name.'-'.$w.'.webp').' '.$w.'w')->implode(', ') }}"
        sizes="{{ $sizes }}"
        width="{{ $photo['width'] }}"
        height="{{ $photo['height'] }}"
        alt="{{ $alt ?? $photo['alt'] }}"
        @if ($priority) fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
        {{ $attributes->class(['photo', 'photo--'.($photo['focus'] ?? 'center')]) }}
    >
@endif
