@extends('layouts.app')

{{--
    Every published tour (REDESIGN.md, "Layout of each page type": tours list).
    The filters are a plain GET form, so they work without JavaScript.
--}}

@php
    $count = $tours->count();
    $countLabel = trans_choice('{0} No tours|{1} :count tour|[2,*] :count tours', $count, ['count' => $count]);
@endphp

@section('seo')
    <x-seo title="Private tours of North India with a car and driver"
        description="Private tours from Delhi: the Golden Triangle, Rajasthan, Varanasi, Himachal and Kashmir. Choose a route and we plan it around your dates." />
@endsection

@section('content')
    <x-page-hero title="Private tours" :breadcrumb="[['label' => 'Tours']]">
        <p>Each tour is a starting point. Every trip is private, for your group only, and we change the route, pace and hotels to suit you.</p>
    </x-page-hero>

    <section class="section tours-list" aria-label="Tours">
        <div class="container">
            <form class="tour-filters" method="get" action="{{ route('tours.index') }}" aria-label="Filter tours">
                <x-field name="length" label="Length" type="select" id="filter-length"
                    :options="['' => 'Any length'] + $lengths" :value="$filters['length'] ?? ''" />
                @if (count($regions) > 1)
                    <x-field name="region" label="Region" type="select" id="filter-region"
                        :options="['' => 'Anywhere'] + $regions" :value="$filters['region'] ?? ''" />
                @endif
                @if (count($interests) > 1)
                    <x-field name="interest" label="Interest" type="select" id="filter-interest"
                        :options="['' => 'Any interest'] + $interests" :value="$filters['interest'] ?? ''" />
                @endif
                <div class="tour-filters__actions">
                    <x-button type="submit" variant="outline">Show tours</x-button>
                    @if ($filters)
                        <a class="text-link" href="{{ route('tours.index') }}">Clear filters</a>
                    @endif
                </div>
            </form>

            <p class="tour-filters__count" id="tours-results" role="status">
                {{ $countLabel }}@if ($filters) of {{ $total }}@endif
            </p>

            @if ($count > 0)
                <div class="card-grid card-grid--three">
                    @foreach ($tours as $tour)
                        <x-tour-card :tour="$tour" :heading-level="2" />
                    @endforeach
                </div>
            @else
                <div class="tour-filters__empty">
                    <p>No tour matches all of these choices. Try fewer filters, or tell us what you have in mind and we will plan a route for you.</p>
                    <a class="text-link" href="{{ route('tours.index') }}">See all tours</a>
                </div>
            @endif
        </div>
    </section>

    <x-quote-section id="enquire" title="Not sure which tour? Tell us your dates" :whatsapp="$whatsappUrl">
        <x-slot:intro>Rough dates and a few places you would like to see are enough. We reply with a route and a price for your group.</x-slot:intro>
        <x-lead-form id="tours-lead" :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" />
    </x-quote-section>
@endsection

@section('mobile-bar')
    <x-mobile-bar :whatsapp="$whatsappUrl" quote="#enquire" />
@endsection
