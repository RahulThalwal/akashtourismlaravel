@extends('layouts.app')

{{--
    One view for every tour (REDESIGN.md, "Layout of each page type": tour page).
    Parts with no confirmed data (prices, reviews, payment terms) are left out, not shown empty.
--}}

@php
    $lengthLabel = $tour->durationLabel();
    $priceLabel = $price ? 'From '.$price->formatted().' per person' : 'Price on request';
    $gallery = collect($tour->gallery)->filter(fn ($key) => config('photos.'.$key))->unique()->take(3)->values();
    $stops = $tour->routeStops();
    $quoteUrl = route('quote.create', ['tour' => $tour->slug]);
    $facts = array_filter([
        'Length' => $lengthLabel,
        'Starts and ends' => $tour->start_city && $tour->end_city
            ? ($tour->start_city === $tour->end_city ? 'Starts and ends in '.$tour->start_city : $tour->start_city.' to '.$tour->end_city)
            : null,
        'Travel' => 'Private, for your group only',
        'Pace' => $tour->pace,
        'Best months' => $tour->best_months,
        'Best for' => $tour->best_for ? ucfirst($tour->best_for) : null,
    ]);
@endphp

@section('seo')
    <x-seo :title="$tour->seo_title ?: $tour->name.', '.$tour->days.' days: private car and driver'"
        :description="$tour->seo_description ?: $tour->summary"
        :image="$gallery->isNotEmpty() ? 'images/photos/'.$gallery->first().'-'.last(config('photos.'.$gallery->first().'.widths')).'.webp' : null" />
@endsection

@section('content')
    <x-page-hero :title="$tour->name" :breadcrumb="array_values(array_filter([
        $toursIndexUrl ? ['label' => 'Tours', 'url' => $toursIndexUrl] : null,
        ['label' => $tour->menuName()],
    ]))">
        <x-slot:subtitle>
            <x-route-line class="tour-hero__route" :stops="$tour->route" />
            @if ($tour->summary)
                <p class="tour-hero__summary">{{ $tour->summary }}</p>
            @endif
        </x-slot:subtitle>
        <p class="tour-hero__facts">
            <strong>{{ $lengthLabel }}, private</strong><br>
            {{ $priceLabel }}@if ($price && $tour->price_basis)<span class="muted">, {{ $tour->price_basis }}</span>@endif
        </p>
        <x-slot:action>
            <x-button href="#enquire">Get my quote</x-button>
        </x-slot:action>
    </x-page-hero>

    @if ($gallery->isNotEmpty())
        <section class="tour-gallery" aria-label="Photos">
            <div class="container">
                <ul class="tour-gallery__list tour-gallery__list--{{ $gallery->count() }}" tabindex="0" aria-label="Photos, scroll sideways for more">
                    @foreach ($gallery as $key)
                        <li class="tour-gallery__item">
                            <x-photo :name="$key" class="tour-gallery__photo" :priority="$loop->first"
                                :sizes="$loop->first ? '(min-width: 1024px) 790px, 88vw' : '(min-width: 1024px) 390px, 88vw'" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if (count($stops) > 1)
        <x-route-line variant="strip" :stops="$tour->route" :label="$tour->menuName().' route'">
            <a class="text-link" href="#plan">See the day-by-day plan</a>
        </x-route-line>
    @endif

    <div class="section">
        <div class="container tour-layout">
            <div class="tour-layout__main">
                <section class="tour-block" aria-labelledby="facts-title">
                    <h2 class="visually-hidden" id="facts-title">Quick facts</h2>
                    <dl class="tour-facts">
                        @foreach ($facts as $label => $value)
                            <div class="tour-facts__item">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($tour->visitsAgra())
                        <p class="tour-note">
                            <x-icon name="calendar" />
                            <span>The Taj Mahal is closed on Fridays, so the plan is arranged around it.</span>
                        </p>
                    @endif
                </section>

                @if (! empty($tour->notes))
                    <section class="tour-block" aria-labelledby="notes-title">
                        <h2 class="tour-block__title" id="notes-title">Good to know</h2>
                        @if ($tour->itinerary_is_draft)
                            <p><x-confirm>these notes are for the owner to confirm</x-confirm></p>
                        @endif
                        <ul class="tour-highlights">
                            @foreach ($tour->notes as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if (! empty($tour->highlights))
                    <section class="tour-block" aria-labelledby="highlights-title">
                        <h2 class="tour-block__title" id="highlights-title">Highlights</h2>
                        <ul class="tour-highlights">
                            @foreach ($tour->highlights as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($tour->itinerary->isNotEmpty())
                    <section class="tour-block" id="plan" aria-labelledby="plan-title">
                        <h2 class="tour-block__title" id="plan-title">Day by day</h2>
                        @if ($tour->itinerary_is_draft)
                            <p><x-confirm>this day-by-day plan is a draft for the owner to confirm</x-confirm></p>
                        @endif
                        <ol class="tour-days">
                            @foreach ($tour->itinerary as $day)
                                <li class="tour-days__item">
                                    <p class="tour-days__number">Day {{ $day->day_number }}</p>
                                    <h3 class="tour-days__title">{{ $day->title }}</h3>
                                    @if ($day->description)
                                        <p class="tour-days__text">{{ $day->description }}</p>
                                    @endif
                                    @php
                                        $meta = array_filter([
                                            $day->drive_time ? 'Drive '.$day->drive_time : null,
                                            $day->meals ? 'Meals: '.$day->meals : null,
                                            $day->overnight ? 'Overnight in '.$day->overnight : ($loop->last ? 'Trip ends' : null),
                                        ]);
                                    @endphp
                                    @if ($meta)
                                        <p class="tour-days__meta">{{ implode(' · ', $meta) }}</p>
                                    @endif
                                    @if ($day->image && config('photos.'.$day->image) && ! $gallery->contains($day->image))
                                        <x-photo :name="$day->image" class="tour-days__photo" sizes="(min-width: 1024px) 700px, 88vw" />
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                @if (! empty($tour->inclusions) || ! empty($tour->exclusions))
                    <section class="tour-block" aria-labelledby="included-title">
                        <h2 class="visually-hidden" id="included-title">What the price includes</h2>
                        <div class="tour-included">
                            @if (! empty($tour->inclusions))
                                <div>
                                    <h3 class="tour-included__title">Included</h3>
                                    <ul class="tour-included__list">
                                        @foreach ($tour->inclusions as $item)
                                            <li><x-icon name="check" class="tour-included__yes" /> {{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (! empty($tour->exclusions))
                                <div>
                                    <h3 class="tour-included__title">Not included</h3>
                                    <ul class="tour-included__list">
                                        @foreach ($tour->exclusions as $item)
                                            <li><x-icon name="cross" class="tour-included__no" /> {{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                @if ($tour->confirmedPrices()->isNotEmpty())
                    <section class="tour-block" aria-labelledby="prices-title">
                        <h2 class="tour-block__title" id="prices-title">Prices</h2>
                        <div class="tour-table">
                            <table>
                                <caption class="visually-hidden">Price per person by hotel level and group size</caption>
                                <thead>
                                    <tr><th scope="col">Hotels</th><th scope="col">Group size</th><th scope="col">Per person</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($tour->confirmedPrices()->sortBy('price_per_person') as $row)
                                        <tr>
                                            <td>{{ \App\Models\TourPrice::HOTEL_LEVELS[$row->hotel_level] ?? 'Any' }}</td>
                                            <td>{{ $row->group_size ? $row->group_size.' people' : 'Any' }}</td>
                                            <td>{{ $row->formatted() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                <section class="tour-block" aria-labelledby="hotels-title">
                    <h2 class="tour-block__title" id="hotels-title">Hotels</h2>
                    <p>
                        You choose the level: {{ collect(\App\Models\TourPrice::HOTEL_LEVELS)->join(', ', ' or ') }}.
                        @if (count($stops) > 1)
                            We suggest hotels in {{ collect($stops)->unique()->join(', ', ' and ') }} with your quote.
                        @endif
                    </p>
                </section>

                <section class="tour-block" aria-labelledby="change-title">
                    <h2 class="tour-block__title" id="change-title">Ways to change this trip</h2>
                    <ul class="tour-highlights">
                        <li>Add a night anywhere on the route, or slow the pace.</li>
                        <li>Choose a different hotel level for some nights.</li>
                        @foreach ($extensions as $extension)
                            <li><a class="text-link" href="{{ $extension->url() }}">{{ $extension->name }}</a>, {{ $extension->durationLabel() }}</li>
                        @endforeach
                    </ul>
                </section>

                @if ($tour->destinations->isNotEmpty())
                    <section class="tour-block" aria-labelledby="places-title">
                        <h2 class="tour-block__title" id="places-title">Places on this trip</h2>
                        <ul class="tour-places">
                            @foreach ($tour->destinations->sortBy('pivot.sort_order') as $place)
                                <li><a class="text-link" href="{{ route('destinations.show', $place->slug) }}">{{ $place->name }}</a></li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($faqs->isNotEmpty())
                    <section class="tour-block" aria-labelledby="tour-faq-title">
                        <h2 class="tour-block__title" id="tour-faq-title">Questions about this tour</h2>
                        <x-faq :items="$faqs" schema />
                    </section>
                @endif
            </div>

            <aside class="tour-layout__aside" aria-label="Price and quote">
                <div class="tour-quote">
                    <p class="tour-quote__price">{{ $priceLabel }}</p>
                    <p class="muted">
                        @if ($price && $tour->price_basis)
                            {{ ucfirst($tour->price_basis) }}.
                        @else
                            We price each trip for your dates, group size and hotel level.
                        @endif
                    </p>
                    @if (! empty($tour->inclusions))
                        <ul class="tour-quote__covers">
                            @foreach (array_slice($tour->inclusions, 0, 3) as $item)
                                <li><x-icon name="check" class="tour-included__yes" /> {{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <x-button href="#enquire" block>Get my quote</x-button>
                    <x-button :href="$whatsappUrl" variant="whatsapp" block data-track="whatsapp_click">Ask on WhatsApp</x-button>
                </div>
            </aside>
        </div>
    </div>

    <x-quote-section id="enquire" title="Ask about this tour" :whatsapp="$whatsappUrl">
        <x-slot:intro>Rough dates are fine. We reply with a day-by-day plan and a price for your group.</x-slot:intro>
        <x-lead-form id="tour-lead" :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" :selected="'tour:'.$tour->slug" />
    </x-quote-section>

    @if ($related->isNotEmpty())
        <section class="section" aria-labelledby="related-title">
            <div class="container">
                <h2 class="section__title" id="related-title">Other private tours</h2>
                <div class="card-grid">
                    @foreach ($related as $other)
                        <x-tour-card :tour="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@section('mobile-bar')
    <x-mobile-bar :whatsapp="$whatsappUrl" quote="#enquire" />
@endsection
