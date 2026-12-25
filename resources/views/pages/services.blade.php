@extends('layouts.app')

{{-- Services: what we arrange, tours to start from, how planning works. Links to the tours list and the quote form. --}}

@php
    $services = [
        ['icon' => 'route', 'title' => 'A route planned around you', 'text' => 'Tell us your dates and what you want to see. We suggest a route with realistic drive times, then change it until it suits you.'],
        ['icon' => 'car', 'title' => 'Your own car and driver', 'text' => 'Every trip is private, for your group only, in a car with a driver.'],
        ['icon' => 'bed', 'title' => 'Hotels at the level you choose', 'text' => 'Choose '.collect(\App\Models\TourPrice::HOTEL_LEVELS)->join(', ', ' or ').' hotels, or a mix. We suggest hotels with your quote.'],
        ['icon' => 'ticket', 'title' => 'Help with flights and tickets', 'text' => 'Flights are not included, but we help you choose them, and we help book tickets such as the Gulmarg gondola.'],
    ];
@endphp

@section('seo')
    <x-seo title="Our services: private tours, hotels, car and driver"
        description="What we arrange for a private North India tour: a route planned around you, your own car and driver, hotels at the level you choose, and help with flights and tickets." />
@endsection

@section('content')
    <x-page-hero title="How we help" :breadcrumb="[['label' => 'Services']]" photo="amer-fort">
        <p>We plan private tours of North India for your group only: the route, the hotels and your own car and driver.</p>
        <x-slot:action>
            <x-button :href="route('quote.create')">Get my quote</x-button>
        </x-slot:action>
    </x-page-hero>

    <section class="section" aria-labelledby="services-title">
        <div class="container split">
            <div class="split__aside">
                <h2 id="services-title">What we arrange</h2>
            </div>
            <ul class="split__main service-list">
                @foreach ($services as $service)
                    <li class="service-list__item">
                        <x-icon :name="$service['icon']" class="service-list__icon" />
                        <div>
                            <h3 class="service-list__title">{{ $service['title'] }}</h3>
                            <p class="muted">{{ $service['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($tours->isNotEmpty())
        <section class="section section--mist" aria-labelledby="start-title">
            <div class="container">
                <div class="section__header">
                    <h2 id="start-title">Start from one of our tours</h2>
                    @if ($toursIndexUrl)
                        <a class="text-link" href="{{ $toursIndexUrl }}">See all tours</a>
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

    <section class="section" aria-labelledby="planning-title">
        <div class="container">
            <h2 class="section__title" id="planning-title">How planning works</h2>
            <x-steps :steps="[
                ['title' => 'Tell us about your trip', 'text' => 'Rough dates, who is coming and what you would like to see.'],
                ['title' => 'Get a plan and a price', 'text' => 'A day-by-day route with drive times, hotels and what is included.'],
                ['title' => 'Change anything you like', 'text' => 'Add a night, skip a fort or choose another hotel. We rework it until it suits you.'],
            ]" />
        </div>
    </section>

    <x-cta-band title="Tell us about your trip"
        text="Rough dates are fine. We reply with a route and a price for your group."
        :href="route('quote.create')" :whatsapp="$whatsappUrl" />
@endsection
