@extends('layouts.app')

{{--
    The homepage, rebuilt from design/home.html.
    Promises that the owner has not confirmed (config/site.php, "claims") are left out or
    replaced with plain wording; see CONTENT-NEEDED.md.
--}}

@section('seo')
    <x-seo title="Private North India tours with your own car and driver"
        description="Private tours of Delhi, Agra, Jaipur, Rajasthan, Himachal and Kashmir. Tell us your dates and we plan the route and hotels around you." />
@endsection

@section('content')
    <x-page-hero home title="Private North India tours, with your own car and driver" photo="hero">
        <p>Delhi, Agra, Jaipur, Rajasthan and the Himalaya. Tell us your dates and we plan the route{{ $claims['guides_arranged'] ? ', hotels and guides' : ' and hotels' }} around you.</p>
        <x-slot:action>
            <div class="page-hero__actions">
                <x-button href="#quote">Get my quote</x-button>
                @if ($tours->isNotEmpty())
                    <a class="text-link" href="#tours">See tours</a>
                @endif
            </div>
        </x-slot:action>
    </x-page-hero>

    {{-- Real drive times from the Golden Triangle plan. --}}
    <x-route-line variant="strip" label="Golden Triangle route" animate
        :stops="[['name' => 'Delhi'], ['name' => 'Agra', 'drive' => 'about 4 h'], ['name' => 'Jaipur', 'drive' => 'about 5 h']]">
        @if ($goldenTriangle)
            <a class="text-link" href="{{ $goldenTriangle->url() }}">See the {{ $goldenTriangle->days }}-day plan</a>
        @endif
    </x-route-line>

    @php
        $promises = array_filter([
            $claims['private_car_all_day'] ? ['Private, never a group bus.', 'The car is yours all day.'] : null,
            $claims['quoted_price_is_final'] ? ['The price we quote is the price you pay.', 'You see what is included first.'] : null,
            $claims['whatsapp_help_during_trip'] ? ['Help while you travel.', 'Message us on WhatsApp during the trip.'] : null,
        ]);
    @endphp

    @if ($promises)
        <section class="home-promises" aria-label="What you get">
            <ul class="container home-promises__list">
                @foreach ($promises as [$fact, $detail])
                    <li><strong>{{ $fact }}</strong> <span class="muted">{{ $detail }}</span></li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($tours->isNotEmpty())
        <section class="section" id="tours" aria-labelledby="tours-title">
            <div class="container">
                <div class="section__header">
                    <h2 id="tours-title">Popular private tours</h2>
                    @if ($toursIndexUrl)
                        <a class="text-link" href="{{ $toursIndexUrl }}">See all tours</a>
                    @endif
                </div>
                <div class="card-grid">
                    @foreach ($tours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section section--mist" aria-label="Choose your trip">
        <div class="container home-paths">
            <div class="home-paths__item">
                <h2 class="home-paths__title">Visiting India from abroad</h2>
                <p class="muted">
                    @if ($claims['private_car_all_day'])
                        We meet you at arrivals, then stay with you to the last drop-off.
                    @else
                        We meet you at arrivals and plan every day up to the last drop-off.
                    @endif
                    Clear advice on visas, food, tipping and scams before you fly.
                </p>
                <a class="text-link" href="{{ route('quote.create') }}">Plan my first trip to India</a>
            </div>
            <div class="home-paths__item">
                <h2 class="home-paths__title">Travelling within India</h2>
                <p class="muted">
                    Himachal, Kashmir and Rajasthan for families and couples, with hotels to suit your budget
                    and {{ $claims['private_car_all_day'] ? 'a car that stays with you' : 'your own car and driver' }}.
                </p>
                <a class="text-link" href="{{ route('quote.create') }}">Plan a family holiday</a>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="how-title">
        <div class="container">
            <h2 class="section__title" id="how-title">From first message to first morning</h2>
            <x-steps :steps="[
                ['title' => 'Tell us your dates', 'text' => 'Who is coming, how long you have, and what you want to see.'],
                ['title' => 'Get a plan and price', 'text' => 'A day-by-day route with drive times, hotels and what is included.'],
                ['title' => 'Change anything', 'text' => 'Add a night, skip a fort, choose a better hotel. We rework it.'],
                $claims['driver_details_before_arrival']
                    ? ['title' => 'Meet your driver', 'text' => 'You have the name, number and car details before you land.']
                    : ['title' => 'Travel', 'text' => 'Your car and driver take you through the plan, day by day.'],
            ]" />
        </div>
    </section>

    <section class="section section--ink" aria-labelledby="day-title">
        <div class="container home-day">
            <div class="home-day__intro">
                <h2 id="day-title">What one day looks like</h2>
                <p class="home-day__lead">An example from the Golden Triangle: day four, Agra to Jaipur. Times move to suit you and the season.</p>
                <x-photo name="taj-gate" class="home-day__photo" sizes="(min-width: 1024px) 480px, 100vw" />
            </div>
            <ol class="home-day__timeline">
                <li>
                    <span class="home-day__time">6:00 am</span>
                    <div class="home-day__event">
                        <h3>Taj Mahal at sunrise</h3>
                        <p>{{ $claims['local_guide_at_taj'] ? 'Your local guide meets you at the gate.' : 'The gates open just before sunrise, while it is cool and quiet.' }}</p>
                    </div>
                </li>
                <li>
                    <span class="home-day__time">9:00 am</span>
                    <div class="home-day__event">
                        <h3>Breakfast at your hotel</h3>
                        <p>Time to shower and pack without a rush.</p>
                    </div>
                </li>
                <li>
                    <span class="home-day__time">11:00 am</span>
                    <div class="home-day__event">
                        <h3>Fatehpur Sikri</h3>
                        <p>A walk through the old Mughal capital, about an hour from Agra.</p>
                    </div>
                </li>
                <li>
                    <span class="home-day__time">1:30 pm</span>
                    <div class="home-day__event">
                        <h3>Lunch, then the road to Jaipur</h3>
                        <p>Around four hours, with stops whenever you ask.</p>
                    </div>
                </li>
                <li>
                    <span class="home-day__time">6:30 pm</span>
                    <div class="home-day__event">
                        <h3>Check in, evening free</h3>
                        <p>The rest of the evening is yours.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section" aria-labelledby="faq-title">
            <div class="container split">
                <h2 class="split__aside" id="faq-title">Before you book</h2>
                <x-faq class="split__main" :items="$faqs" schema />
            </div>
        </section>
    @endif

    <x-quote-section id="quote" title="Tell us about your trip">
        <x-slot:intro>Rough dates are fine. We reply with a route, a price and any questions we have.</x-slot:intro>
        <x-lead-form variant="short" id="home-lead" :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" />
    </x-quote-section>
@endsection
