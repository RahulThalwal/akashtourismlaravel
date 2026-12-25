@extends('layouts.app')

@section('seo')
    <x-seo title="Thank you for your enquiry" noindex />
@endsection

@section('content')
    <x-page-hero title="Thank you. We have your enquiry." :breadcrumb="[['label' => 'Thank you']]">
        <p>
            @if ($about)
                Your enquiry about the {{ $about }} is with us.
            @else
                Your enquiry is with us.
            @endif
            If you would like to talk sooner, message us on WhatsApp.
        </p>
        <x-slot:action>
            <x-button :href="$whatsappUrl" variant="whatsapp" data-track="whatsapp_click">Ask on WhatsApp</x-button>
        </x-slot:action>
    </x-page-hero>

    <section class="section section--mist" aria-labelledby="next-steps">
        <div class="container">
            <div class="section__header">
                <h2 id="next-steps">What happens next</h2>
            </div>
            <x-steps :steps="[
                ['title' => 'We read your enquiry', 'text' => 'A member of our team reads it and replies by email.'],
                ['title' => 'You get a plan and a price', 'text' => 'A day-by-day route with drive times, hotels and what is included.'],
                ['title' => 'You change anything you like', 'text' => 'Add a night, skip a fort or choose another hotel. We rework it until it suits you.'],
            ]" />
            @unless (config('site.reply_time'))
                <p class="section__intro"><x-confirm>reply time, for example "within one working day"</x-confirm></p>
            @endunless
        </div>
    </section>

    @if ($moreTours->isNotEmpty())
        <section class="section" aria-labelledby="more-tours">
            <div class="container">
                <div class="section__header">
                    <h2 id="more-tours">While you wait</h2>
                </div>
                <div class="card-grid card-grid--three">
                    @foreach ($moreTours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
