{{--
    A button or a link that looks like one.
    <x-button href="..." variant="primary|outline|whatsapp" size="small" block>Get my quote</x-button>
    Without href it renders a <button> (type defaults to "button").
--}}
@props([
    'href' => null,
    'variant' => 'primary',
    'size' => null,
    'block' => false,
    'type' => 'button',
])

@php
    $classes = collect([
        'button',
        'button--'.$variant,
        $size ? 'button--'.$size : null,
        $block ? 'button--block' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
