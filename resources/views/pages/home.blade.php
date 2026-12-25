@extends('layouts.app')

{{--
    The homepage, rebuilt from design/home.html (version 2).
    Tours, places, FAQs, prices and lengths come from the database, never from the design file.
    Promises that the owner has not confirmed (config/site.php, "claims") are left out or
    replaced with plain wording; see CONTENT-NEEDED.md.
--}}

@section('seo')
    <x-seo title="Discover North India at Your Own Pace, with Journeys Made Just for You."
        description="Private tours of Delhi, Agra, Jaipur, Rajasthan, Himachal and Kashmir. Tell us your dates and we plan the route and hotels around you." />
@endsection

@section('content')
    <section class="home-hero" aria-labelledby="page-title">
        <x-photo :name="$heroPhoto" class="home-hero__photo" priority />
        <div class="container home-hero__inner">
            <h1 class="home-hero__title" id="page-title">Discover North India at Your Own Pace, with Journeys Made Just for You.</h1>
            <p class="home-hero__lead">Delhi, Agra, Jaipur, Rajasthan and the Himalaya, planned around your dates.</p>
            <div class="home-hero__actions">
                @if ($tours->isNotEmpty())
                    <x-button href="#tours">See tours</x-button>
                @else
                    <x-button href="#quote">Get my quote</x-button>
                @endif
                <x-button :href="$whatsappUrl" variant="ghost" data-track="whatsapp_click"><x-icon name="whatsapp" /> Ask on WhatsApp</x-button>
            </div>
        </div>
    </section>

    <div class="container home-start">
        <x-trip-bar :tours="$navTours" :destinations="$navDestinations" />

        <ul class="home-trust" aria-label="How it works">
            <li>
                <x-icon name="car" />
                <div><strong>Your own car and driver</strong> <span>{{ $claims['private_car_all_day'] ? 'The car is yours all day.' : 'A private tour, never a group bus' }}</span></div>
            </li>
            <li>
                <x-icon name="calendar" />
                <div><strong>Planned around your dates</strong> <span>Start on the day that suits you</span></div>
            </li>
            <li>
                <x-icon name="route" />
                <div><strong>Change the route freely</strong> <span>Add a night or skip a stop</span></div>
            </li>
            <li>
                <x-icon name="chat" />
                <div><strong>Free to ask</strong> <span>{{ $claims['quoted_price_is_final'] ? 'The price we quote is the price you pay.' : 'No payment to get a plan' }}</span></div>
            </li>
        </ul>
    </div>

    @if ($tours->isNotEmpty())
        <section class="section" id="tours" aria-labelledby="tours-title">
            <div class="container">
                <div class="section__header">
                    <div>
                        <h2 id="tours-title">Popular private tours</h2>
                        <p class="section__lead">Start from one of these routes. Every one can be changed.</p>
                    </div>
                    @if ($toursIndexUrl)
                        <a class="text-link" href="{{ $toursIndexUrl }}">See all tours <x-icon name="arrow-right" /></a>
                    @endif
                </div>
                <div class="card-grid card-grid--three">
                    @foreach ($tours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($places->isNotEmpty())
        <section class="section section--mist" id="places" aria-labelledby="places-title">
            <div class="container">
                <h2 class="section__title" id="places-title">Where do you want to go?</h2>
                <div class="place-grid place-grid--{{ $places->count() }}">
                    @foreach ($places as $place)
                        <x-destination-card :destination="$place['destination']" :photo="$place['photo']" :big="$loop->first && $places->count() >= 3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section section--ink" aria-labelledby="day-title">
        <div class="container">
            <h2 id="day-title">What one day looks like</h2>
            <p class="section__lead">
                Day four of the
                @if ($goldenTriangle)
                    <a href="{{ $goldenTriangle->url() }}">Golden Triangle</a>,
                @else
                    Golden Triangle,
                @endif
                from Agra to Jaipur. Times move to suit you and the season.
            </p>
            <ol class="home-day">
                <li>
                    <span class="home-day__time">6:00 am</span>
                    <h3>Taj Mahal at sunrise</h3>
                    <p>{{ $claims['local_guide_at_taj'] ? 'Your local guide meets you at the gate.' : 'Cool, quiet and at its best.' }}</p>
                </li>
                <li>
                    <span class="home-day__time">9:00 am</span>
                    <h3>Breakfast</h3>
                    <p>Time to shower and pack.</p>
                </li>
                <li>
                    <span class="home-day__time">11:00 am</span>
                    <h3>Fatehpur Sikri</h3>
                    <p>The old Mughal capital, an hour from Agra.</p>
                </li>
                <li>
                    <span class="home-day__time">1:30 pm</span>
                    <h3>Road to Jaipur</h3>
                    <p>Around four hours, with stops when you ask.</p>
                </li>
                <li>
                    <span class="home-day__time">6:30 pm</span>
                    <h3>Check in</h3>
                    <p>The evening is yours.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" aria-label="Choose your trip">
        <div class="container home-paths">
            <div class="home-paths__item">
                <h2 class="home-paths__title">Visiting India from abroad</h2>
                <p class="muted">
                    @if ($claims['private_car_all_day'])
                        Your car and driver stay with you to the last drop-off.
                    @endif
                    Clear advice on visas, food, tipping and common scams before you fly, and a route with sensible drive times.
                </p>
                <a class="text-link" href="{{ route('quote.create') }}">Plan my first trip to India <x-icon name="arrow-right" /></a>
            </div>
            <div class="home-paths__item">
                <h2 class="home-paths__title">Travelling within India</h2>
                <p class="muted">Himachal, Kashmir and Rajasthan for families and couples, with hotels to suit your budget.</p>
                <a class="text-link" href="{{ route('quote.create') }}">Plan a family holiday <x-icon name="arrow-right" /></a>
            </div>
        </div>
    </section>

    <x-quote-section id="quote" title="Tell us about your trip">
        <x-slot:aside>
            <x-steps stacked :steps="[
                ['title' => 'Tell us your dates', 'text' => 'Rough dates are fine.'],
                ['title' => 'Get a plan and price', 'text' => 'Day by day, with drive times and hotels.'],
                ['title' => 'Change anything', 'text' => 'We rework it until it fits.'],
                $claims['driver_details_before_arrival']
                    ? ['title' => 'Meet your driver', 'text' => 'You have the name, number and car details before you land.']
                    : ['title' => 'Travel', 'text' => 'Your car and driver take you through it.'],
            ]" />
            <x-button :href="$whatsappUrl" variant="whatsapp" data-track="whatsapp_click"><x-icon name="whatsapp" /> Ask on WhatsApp</x-button>
            @if ($claims['whatsapp_help_during_trip'])
                <p class="muted">Message us on WhatsApp during the trip.</p>
            @endif
        </x-slot:aside>
        <x-lead-form variant="short" id="home-lead" :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" />
    </x-quote-section>

    @if ($faqs->isNotEmpty())
        <section class="section" aria-labelledby="faq-title">
            <div class="container split">
                <div class="split__aside">
                    <h2 id="faq-title">Before you book</h2>
                    <p class="section__lead">Something else on your mind? <a href="{{ $whatsappUrl }}" data-track="whatsapp_click">Ask us on WhatsApp</a>.</p>
                </div>
                <x-faq class="split__main" :items="$faqs" schema />
            </div>
        </section>
    @endif
@endsection
