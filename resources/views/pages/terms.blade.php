@extends('layouts.app')

{{--
    Booking and cancellation terms. Not published: the route returns 404 until the owner supplies
    the terms and sets site.booking_terms_published to true. Replace each [CONFIRM] with the real terms.
--}}

@section('seo')
    <x-seo title="Booking and cancellation terms"
        :description="'How booking, payment and cancellation work for a private tour with '.config('site.name').'.'" />
@endsection

@section('content')
    <x-page-hero title="Booking and cancellation terms" :breadcrumb="[['label' => 'Booking terms']]">
        <p>How booking, payment and cancellation work.</p>
    </x-page-hero>

    <div class="section">
        <div class="container prose">
            <h2>Booking</h2>
            <p><x-confirm>how a booking is confirmed</x-confirm></p>

            <h2>Payment</h2>
            <p><x-confirm>deposit, when the balance is due and payment methods</x-confirm></p>

            <h2>Changes</h2>
            <p><x-confirm>how changes to dates, hotels or the route are handled</x-confirm></p>

            <h2>Cancellation</h2>
            <p><x-confirm>cancellation charges and refunds</x-confirm></p>

            <h2>Questions</h2>
            <p>Email <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.</p>
        </div>
    </div>
@endsection
