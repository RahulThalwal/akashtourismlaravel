{{--
    <x-tour-card :tour="$tour" />
    A bordered card: photo with the length on a badge, then name, route, "Best for" and one
    short factual line, then the price and "View tour" lined up at the bottom. The whole card
    is one link. Cards in a row share one height.
    Shows "Price on request" when there is no confirmed price. :photo="false" leaves the photo out.
--}}
@props(['tour', 'headingLevel' => 3, 'photo' => true])

@php
    $price = $tour->fromPrice();
    // photo="false" hides the photo when the page already shows it.
    $hasPhoto = $photo && config('photos.'.$tour->card_image);
    $days = trans_choice('{1} :count day|[2,*] :count days', $tour->days, ['count' => $tour->days]);
    // Each place once, in order: "Delhi, Agra, Jaipur" for a round trip from Delhi.
    $route = collect($tour->route)->map(fn ($stop) => is_array($stop) ? ($stop['name'] ?? null) : $stop)->filter()->unique()->implode(', ');
@endphp

<article {{ $attributes->class(['tour-card', 'tour-card--no-photo' => ! $hasPhoto]) }}>
    <div class="tour-card__media">
        @if ($hasPhoto)
            <x-photo :name="$tour->card_image" class="tour-card__image" sizes="(min-width: 1280px) 400px, (min-width: 1024px) 31vw, (min-width: 640px) 46vw, 100vw" />
        @endif
        <span class="tour-card__badge">{{ $days }}</span>
    </div>

    <div class="tour-card__body">
        <h{{ $headingLevel }} class="tour-card__title">
            <a class="tour-card__link" href="{{ $tour->url() }}">{{ $tour->menuName() }}</a>
        </h{{ $headingLevel }}>

        @if ($route !== '')
            <p class="tour-card__route"><span class="visually-hidden">Route: </span>{{ $route }}</p>
        @endif

        @if ($tour->best_for || $tour->card_line)
            <p class="tour-card__best-for">
                @if ($tour->best_for)Best for {{ $tour->best_for }}.@endif
                {{ $tour->card_line }}
            </p>
        @endif

        <p class="tour-card__facts">
            <span>
                @if ($price)
                    From {{ $price->formatted() }} per person
                @else
                    Price on request
                @endif
            </span>
            <span class="tour-card__more" aria-hidden="true">View tour <x-icon name="arrow-right" /></span>
        </p>
    </div>
</article>
