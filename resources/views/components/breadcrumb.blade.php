{{--
    <x-breadcrumb :items="[['label' => 'Tours', 'url' => route('...')], ['label' => 'Golden Triangle']]" />
    Home is added first. The last item is the current page and has no link.
--}}
@props(['items' => []])

@php
    $trail = array_merge([['label' => 'Home', 'url' => route('home')]], $items);
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($trail)->values()->map(fn ($item, $i) => array_filter([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['label'],
            'item' => $item['url'] ?? url()->current(),
        ]))->all(),
    ];
@endphp

<nav {{ $attributes->class('breadcrumb') }} aria-label="Breadcrumb">
    <ol>
        @foreach ($trail as $item)
            <li>
                @if ($loop->last)
                    <span aria-current="page">{{ $item['label'] }}</span>
                @else
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
