{{--
    <x-tour-card :tour="$tour" />
    Photo, name, route, "Best for" and one short factual line, then length and price. The whole card is one link.
    Shows "Price on request" when there is no confirmed price. :photo="false" leaves the photo out.
--}}
@props(['tour', 'headingLevel' => 3, 'photo' => true])

@php
    $price = $tour->fromPrice();
    // photo="false" hides the photo when the page already shows it.
    $hasPhoto = $photo && config('photos.'.$tour->card_image);
    $days = trans_choice('{1} :count day|[2,*] :count days', $tour->days, ['count' => $tour->days]);
@endphp

<article {{ $attributes->class(['tour-card', 'tour-card--no-photo' => ! $hasPhoto]) }}>
    @if ($hasPhoto)
        <x-photo :name="$tour->card_image" class="tour-card__image" sizes="(min-width: 1280px) 282px, (min-width: 600px) 46vw, 100vw" />
    @endif

    <h{{ $headingLevel }} class="tour-card__title">
        <a class="tour-card__link" href="{{ $tour->url() }}">{{ $tour->menuName() }}</a>
    </h{{ $headingLevel }}>

    <x-route-line :stops="$tour->route" />

    @if ($tour->best_for || $tour->card_line)
        <p class="tour-card__best-for">
            @if ($tour->best_for)Best for {{ $tour->best_for }}.@endif
            {{ $tour->card_line }}
        </p>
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
