@extends('layouts.app')

@section('seo')
    <x-seo title="Get a quote for a private North India tour"
        description="Tell us your dates and who is travelling. We reply with a day-by-day plan and a price for your private tour with car and driver." />
@endsection

@section('content')
    <x-quote-section title="Get a quote" :heading-level="1" :breadcrumb="[['label' => 'Get a quote']]">
        <x-slot:intro>Tell us roughly when you want to travel and who is coming. We reply with a route, a price and any questions we have.</x-slot:intro>
        <x-lead-form :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" :selected="$selectedTrip" :month="$selectedMonth" :adults="$selectedPeople" />
    </x-quote-section>
@endsection
