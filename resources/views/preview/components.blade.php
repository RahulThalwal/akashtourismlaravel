{{--
    Local preview of the shared components, for design review. The route exists only when
    APP_ENV is local or testing. Sample data below is built in memory and never saved.
    ?state=errors shows the form with validation errors.
--}}
@extends('layouts.app')

@section('seo')
    <x-seo title="Component preview" noindex />
@endsection

@php
    $sampleTour = new \App\Models\Tour([
        'slug' => 'golden-triangle-tour',
        'name' => 'Golden Triangle tour',
        'short_name' => 'Golden Triangle',
        'days' => 6,
        'nights' => 5,
        'best_for' => 'a first trip to India',
        'route' => [['name' => 'Delhi'], ['name' => 'Agra', 'drive' => 'about 4 h'], ['name' => 'Jaipur', 'drive' => 'about 5 h']],
    ]);
    $sampleTour->setRelation('prices', collect());
    $pricedTour = new \App\Models\Tour([
        'slug' => 'kashmir-tour-package',
        'name' => 'Kashmir tour package',
        'short_name' => 'Kashmir',
        'days' => 4,
        'nights' => 3,
        'best_for' => 'lakes and mountain meadows',
        'route' => [['name' => 'Srinagar'], ['name' => 'Gulmarg', 'drive' => 'about 1.5 h'], ['name' => 'Srinagar', 'drive' => 'about 1.5 h']],
    ]);
    $pricedTour->setRelation('prices', collect([new \App\Models\TourPrice(['price_per_person' => 28900, 'currency' => 'INR'])]));
    $sampleFaqs = collect([
        new \App\Models\Faq(['question' => 'Is the Taj Mahal open every day?', 'answer' => 'No. It is closed on Fridays, so the plan is arranged around it.']),
        new \App\Models\Faq(['question' => 'Do I need a visa for India?', 'answer' => 'Most visitors do. Check the official Government of India visa website for your passport.']),
    ]);

    if (request('state') === 'errors') {
        view()->share('errors', (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag([
            'name' => 'Please tell us your name.',
            'email' => 'Please check your email address. It should look like name@example.com.',
            'consent' => 'Please agree to the privacy policy so we can reply to you.',
        ])));
    }
@endphp

@section('content')
    <x-page-hero title="Component preview" :breadcrumb="[['label' => 'Component preview']]">
        <p>Local only. Shared parts of the new design, with sample data that is not saved.</p>
        <x-slot:action><x-button href="#form">See the form</x-button></x-slot:action>
    </x-page-hero>

    <section class="section" aria-labelledby="buttons">
        <div class="container stack">
            <h2 id="buttons">Buttons and links</h2>
            <div class="cta-band__actions">
                <x-button href="#">Get my quote</x-button>
                <x-button href="#" variant="outline">See the day-by-day plan</x-button>
                <x-button href="#" variant="whatsapp">Ask on WhatsApp</x-button>
                <x-button size="small">Get a quote</x-button>
                <x-button disabled>Sending…</x-button>
                <a class="text-link" href="#">See all tours</a>
            </div>
        </div>
    </section>

    <x-route-line variant="strip" :stops="$sampleTour->route" label="Golden Triangle route" animate>
        <a class="text-link" href="#">See the 6-day plan</a>
    </x-route-line>

    <section class="section" aria-labelledby="cards">
        <div class="container">
            <div class="section__header">
                <h2 id="cards">Tour cards</h2>
            </div>
            <div class="card-grid">
                <x-tour-card :tour="$sampleTour" />
                <x-tour-card :tour="$pricedTour" />
                @foreach ($navDestinations->take(2) as $destination)
                    <x-destination-card :destination="$destination" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--mist" aria-labelledby="faq-title">
        <div class="container split">
            <h2 class="split__aside" id="faq-title">Before you book</h2>
            <x-faq class="split__main" :items="$sampleFaqs" />
        </div>
    </section>

    <section class="section" aria-labelledby="steps-title">
        <div class="container">
            <div class="section__header">
                <h2 id="steps-title">Steps</h2>
            </div>
            <x-steps :steps="[['title' => 'Tell us your dates', 'text' => 'Who is coming and how long you have.'], ['title' => 'Get a plan and price', 'text' => 'A day-by-day route with drive times.'], ['title' => 'Change anything', 'text' => 'We rework it.']]" />
            <p class="section__intro"><x-confirm>a missing fact looks like this, on local previews only</x-confirm></p>
        </div>
    </section>

    <div id="form">
        <x-quote-section title="Tell us about your trip">
            <x-slot:intro>Rough dates are fine. We reply with a route, a price and any questions we have.</x-slot:intro>
            <x-lead-form :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" id="preview-full" />
        </x-quote-section>
    </div>

    <section class="section" aria-labelledby="short-form">
        <div class="container split">
            <div class="split__aside stack">
                <h2 id="short-form">Short form</h2>
                <p class="muted">The homepage version: one step.</p>
            </div>
            <div class="split__main">
                <x-lead-form :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" variant="short" id="preview-short" />
            </div>
        </div>
    </section>

    <x-cta-band title="Not sure which tour?" text="Tell us your dates and we will suggest a route." :whatsapp="\App\Support\WhatsApp::link()" />
@endsection
