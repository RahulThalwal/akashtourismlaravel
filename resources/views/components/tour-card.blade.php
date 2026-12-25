{{--
    <x-tour-card :tour="$tour" />
    Photo, name, route, "Best for", then length and price. The whole card is one link.
    Shows "Price on request" when there is no confirmed price.
--}}
@props(['tour', 'headingLevel' => 3])

@php
    $price = $tour->fromPrice();
    $days = trans_choice('{1} :count day|[2,*] :count days', $tour->days, ['count' => $tour->days]);
@endphp

<article {{ $attributes->class('tour-card') }}>
    @if ($tour->card_image)
        <img class="tour-card__image" src="{{ asset($tour->card_image) }}" alt="" width="800" height="600" loading="lazy" decoding="async">
    @else
        <div class="tour-card__image" role="presentation"></div>
    @endif

    <h{{ $headingLevel }} class="tour-card__title">
        <a class="tour-card__link" href="{{ $tour->url() }}">{{ $tour->menuName() }}</a>
    </h{{ $headingLevel }}>

    <x-route-line :stops="$tour->route" />

    @if ($tour->best_for)
        <p class="tour-card__best-for">Best for {{ $tour->best_for }}.</p>
    @endif

    <p class="tour-card__facts">
        <span class="tour-card__length">{{ $days }}, private</span><br>
        @if ($price)
            From {{ $price->formatted() }} per person
        @else
            Price on request
        @endif
    </p>
</article>
