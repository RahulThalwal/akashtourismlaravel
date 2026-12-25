{{--
    A button or a link that looks like one.
    <x-button href="..." variant="primary|outline|whatsapp|ghost" block>Get my quote</x-button>
    Without href it renders a <button> (type defaults to "button").
--}}
@props([
    'href' => null,
    'variant' => 'primary',
    'block' => false,
    'type' => 'button',
])

@php
    $classes = collect([
        'button',
        'button--'.$variant,
        $block ? 'button--block' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
