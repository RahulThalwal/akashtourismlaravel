@extends('layouts.app')

{{--
    About (REDESIGN.md: story beside a photo, how drivers and guides are chosen, team, address and
    registration). Parts with no confirmed facts are hidden; local previews show what is missing.
--}}

@php
    $person = config('site.contact_person');
@endphp

@section('seo')
    <x-seo :title="'About '.config('site.name')"
        :description="config('site.name').' plans private tours of North India: Delhi, Agra, Rajasthan, Himachal and Kashmir, with your own car and driver.'" />
@endsection

@section('content')
    <x-page-hero :title="'About '.config('site.name')" :breadcrumb="[['label' => 'About']]" photo="delhi">
        <p>We plan private tours of North India, with your own car and driver.</p>
        <x-slot:action>
            <x-button :href="route('contact')" variant="outline">Contact us</x-button>
        </x-slot:action>
    </x-page-hero>

    <section class="section" aria-labelledby="story-title">
        <div class="container about-story">
            <div class="about-story__text">
                <h2 id="story-title">Why we plan trips this way</h2>
                <p>The best trips are not the ones where you see the most. They are the ones where you notice more.</p>
                <p>That might be a chai shared with your driver, a sunrise with no one else around, or a meal you would never have found on your own. We leave room for those moments in every route.</p>
                <p>Every trip is private, for your group only. We plan the route{{ config('site.claims.guides_arranged') ? ', hotels and guides' : ' and hotels' }} around your dates and pace, and change the plan until it suits you.</p>
                @unless (app()->isProduction())
                    <p><x-confirm>who we are, where we are based and how long we have been planning trips</x-confirm></p>
                @endunless
            </div>
            <x-photo name="taj-gate" class="about-story__photo" sizes="(min-width: 1024px) 480px, 100vw" />
        </div>
    </section>

    <section class="section section--mist" aria-labelledby="values-title">
        <div class="container">
            <h2 class="section__title" id="values-title">What guides us</h2>
            <ul class="about-values">
                <li class="about-values__item">
                    <h3>Local first</h3>
                    <p class="muted">We listen to the people who live in each place and let their knowledge shape the route.</p>
                </li>
                <li class="about-values__item">
                    <h3>Time to breathe</h3>
                    <p class="muted">We leave room in the plan for detours, long lunches and changing your mind.</p>
                </li>
                <li class="about-values__item">
                    <h3>Small details matter</h3>
                    <p class="muted">The right room, the right road at the right time of day. Small choices change a trip.</p>
                </li>
            </ul>
        </div>
    </section>

    @if ($person)
        <section class="section" aria-labelledby="team-title">
            <div class="container">
                <h2 class="section__title" id="team-title">Who you will talk to</h2>
                <p><strong>{{ $person['name'] }}</strong>@if (! empty($person['role'])), {{ $person['role'] }}@endif</p>
            </div>
        </section>
    @elseif (! app()->isProduction())
        <section class="section" aria-label="Still to confirm">
            <div class="container stack">
                <x-confirm>how drivers (and guides, if any) are chosen and checked</x-confirm>
                <x-confirm>the team: names, roles and photos</x-confirm>
                <x-confirm>office address and company or tourism registration number</x-confirm>
            </div>
        </section>
    @endif

    @if (config('site.address'))
        <section class="section" aria-labelledby="office-title">
            <div class="container">
                <h2 class="section__title" id="office-title">Our office</h2>
                <address>{{ config('site.address') }}</address>
            </div>
        </section>
    @endif

    <x-cta-band title="Tell us about your trip"
        text="Rough dates are fine. We reply with a route and a price for your group."
        :href="route('quote.create')" :whatsapp="$whatsappUrl" />
@endsection
