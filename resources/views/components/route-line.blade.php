{{--
    A route with real drive times. Stops come from Tour::route:
    [['name' => 'Delhi'], ['name' => 'Agra', 'drive' => 'about 4 h'], ...]

    variant="inline": the stop names in one orange line (tour cards).
    variant="strip":  the dark band with a line and the drive time between stops.
                      Add `animate` for the short draw (homepage hero only).
                      With four or more stops it becomes a short vertical list on phones.
--}}
@props([
    'stops' => [],
    'variant' => 'inline',
    'animate' => false,
    'label' => 'Route',
])

@php
    $stops = collect($stops)->map(fn ($stop) => is_array($stop) ? $stop : ['name' => $stop])->filter(fn ($s) => filled($s['name'] ?? null))->values();
@endphp

@if ($stops->isNotEmpty())
    @if ($variant === 'strip')
        <div {{ $attributes->class(['route-line', 'route-line--strip', 'route-line--long' => $stops->count() >= 4, 'route-line--animate' => $animate]) }}>
            <div class="container route-line__inner">
                <ol class="route-line__stops" aria-label="{{ $label }}, with drive times">
                    @foreach ($stops as $stop)
                        @if (! $loop->first)
                            <li class="route-line__leg">
                                <span class="visually-hidden">Drive:</span> {{ \Illuminate\Support\Str::of($stop['drive'] ?? '')->replace('about ', '')->replace(' to ', '–')->toString() }}
                            </li>
                        @endif
                        <li>{{ $stop['name'] }}</li>
                    @endforeach
                </ol>
                {{ $slot }}
            </div>
        </div>
    @else
        <p {{ $attributes->class(['route-line', 'route-line--inline']) }}>
            <span class="visually-hidden">{{ $label }}: </span>{{ $stops->pluck('name')->implode(', ') }}
        </p>
    @endif
@endif
