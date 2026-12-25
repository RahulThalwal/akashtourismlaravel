@extends('layouts.app')

{{-- Not found: a short message, links to home, tours and contact, and three popular tours ($popularTours from NotFoundComposer). --}}

@section('seo')
    <x-seo title="Page not found" noindex />
@endsection

@section('content')
    <x-page-hero title="We could not find that page" :breadcrumb="[['label' => 'Page not found']]">
        <p>The link may be old, or the address may have a typo.</p>
        <x-slot:action>
            <x-button :href="$toursIndexUrl ?? route('home')">See all tours</x-button>
        </x-slot:action>
    </x-page-hero>

    <section class="section" aria-labelledby="lost-title">
        <div class="container">
            <h2 class="section__title" id="lost-title">Where to go from here</h2>
            <ul class="not-found__links">
                <li><a class="text-link" href="{{ route('home') }}">Home</a></li>
                @if ($toursIndexUrl)
                    <li><a class="text-link" href="{{ $toursIndexUrl }}">All tours</a></li>
                @endif
                <li><a class="text-link" href="{{ route('contact') }}">Contact us</a></li>
            </ul>
        </div>
    </section>

    @if (($popularTours ?? collect())->isNotEmpty())
        <section class="section section--mist" aria-labelledby="popular-title">
            <div class="container">
                <h2 class="section__title" id="popular-title">Popular private tours</h2>
                <div class="card-grid card-grid--three">
                    @foreach ($popularTours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
