@extends('layouts.app')

{{--
    One view for every destination (REDESIGN.md, "Layout of each page type": destination page).
    $hero and each sight's photo are already cleared by the controller when a tour card below uses them.
--}}

@php
    $tourCount = $tours->count();
@endphp

@section('seo')
    <x-seo :title="$destination->seo_title ?: $destination->name.': private tours with a car and driver'"
        :description="$destination->seo_description ?: $destination->summary"
        :image="$hero ? 'images/photos/'.$hero.'-'.last(config('photos.'.$hero.'.widths')).'.webp' : null" />
@endsection

@section('content')
    <x-page-hero :title="$destination->name" :breadcrumb="[['label' => $destination->name]]" :photo="$hero">
        @if ($destination->summary)
            <p>{{ $destination->summary }}</p>
        @endif
        <x-slot:action>
            <x-button href="#enquire">Plan a trip here</x-button>
        </x-slot:action>
    </x-page-hero>

    <section class="section" aria-labelledby="about-title">
        <div class="container split">
            <div class="split__aside">
                <h2 id="about-title">About {{ $destination->name }}</h2>
                <dl class="destination-facts">
                    @if ($destination->best_months)
                        <div class="destination-facts__item">
                            <dt>Best months</dt>
                            <dd>{{ $destination->best_months }}</dd>
                        </div>
                    @endif
                    @if ($destination->days_needed)
                        <div class="destination-facts__item">
                            <dt>Time needed</dt>
                            <dd>{{ $destination->days_needed }}</dd>
                        </div>
                    @endif
                    @if ($tourCount > 0)
                        <div class="destination-facts__item">
                            <dt>Our tours</dt>
                            <dd><a href="#tours">{{ trans_choice('{1} :count tour visits|[2,*] :count tours visit', $tourCount, ['count' => $tourCount]) }} {{ $destination->name }}</a></dd>
                        </div>
                    @endif
                </dl>
            </div>
            <div class="split__main destination-intro">
                <p>{{ $destination->description ?: $destination->summary }}</p>
            </div>
        </div>
    </section>

    @if ($sights->isNotEmpty())
        <section class="section section--mist" aria-labelledby="sights-title">
            <div class="container">
                <h2 class="section__title" id="sights-title">What to see</h2>
                <ul class="destination-sights">
                    @foreach ($sights as $sight)
                        <li @class(['destination-sights__item', 'destination-sights__item--photo' => $sight['photo']])>
                            @if ($sight['photo'])
                                <x-photo :name="$sight['photo']" class="destination-sights__photo" sizes="(min-width: 1024px) 380px, (min-width: 640px) 46vw, 88vw" />
                            @endif
                            <h3 class="destination-sights__name">{{ $sight['name'] }}</h3>
                            @if ($sight['text'])
                                <p class="destination-sights__text">{{ $sight['text'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section class="section" id="tours" aria-labelledby="tours-title">
        <div class="container">
            <div class="section__header">
                <h2 id="tours-title">Private tours that visit {{ $destination->name }}</h2>
                @if ($toursIndexUrl)
                    <a class="text-link" href="{{ $toursIndexUrl }}">See all tours</a>
                @endif
            </div>
            @if ($tourCount > 0)
                <div class="card-grid card-grid--three">
                    @foreach ($tours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
            @else
                <p class="muted">We plan trips here on request. Tell us your dates and what you would like to see.</p>
            @endif
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section" aria-labelledby="destination-faq-title">
            <div class="container split">
                <div class="split__aside">
                    <h2 id="destination-faq-title">Questions about {{ $destination->name }}</h2>
                </div>
                <div class="split__main">
                    <x-faq :items="$faqs" schema />
                </div>
            </div>
        </section>
    @endif

    <x-quote-section id="enquire" :title="'Plan your trip to '.$destination->name" :whatsapp="$whatsappUrl">
        <x-slot:intro>Rough dates are fine. We reply with a route and a price for your group.</x-slot:intro>
        <x-lead-form id="destination-lead" :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" :selected="'destination:'.$destination->slug" />
    </x-quote-section>
@endsection

@section('mobile-bar')
    <x-mobile-bar :whatsapp="$whatsappUrl" quote="#enquire" />
@endsection
