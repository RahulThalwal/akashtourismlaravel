@extends('layouts.app')

{{--
    Privacy policy, describing what the site actually collects (see App\Http\Controllers\LeadController).
    The owner should review it; open points are listed in CONTENT-NEEDED.md.
--}}

@section('seo')
    <x-seo title="Privacy policy"
        :description="'How '.config('site.name').' collects, uses and protects the details you send us.'" />
@endsection

@section('content')
    <x-page-hero title="Privacy policy" :breadcrumb="[['label' => 'Privacy']]">
        <p>What we collect when you contact us, why, and the choices you have.</p>
    </x-page-hero>

    <div class="section">
        <div class="container prose">
            <p class="muted">Last updated: <time datetime="2026-12-26">26 December 2026</time></p>

            <h2>Who we are</h2>
            <p>{{ config('site.name') }} plans private tours of North India. You can reach us at <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.</p>

            <h2>What we collect</h2>
            <p>When you send an enquiry or a message, we keep what you enter in the form: your name, email address and, if you give them, your phone number, country, travel dates, group size, hotel level and message.</p>
            <p>With it we keep the page you sent it from, the website that sent you to us and any campaign tags in the link (such as utm_source), so we know which pages and adverts help people find us. We also record when you agreed to this policy.</p>

            <h2>How we use it</h2>
            <p>Only to reply to you and to plan and arrange your trip. We do not sell your details, and we do not add you to a mailing list.</p>

            <h2>Who we share it with</h2>
            <p>Only what is needed to arrange a trip you ask us to book, with the hotels, drivers and others who provide parts of it. Our email and hosting providers process the data on our behalf.</p>

            <h2>Cookies</h2>
            <p>The site uses a session cookie and a security token so the forms work. It does not load advertising cookies.</p>

            <h2>How long we keep it</h2>
            @if (app()->isProduction())
                <p>Only as long as we need it to reply to you and arrange your trip, and as long as the law requires for bookings.</p>
            @else
                <p><x-confirm>how long enquiries and bookings are kept</x-confirm></p>
            @endif

            <h2>Your choices</h2>
            <p>You can ask us to show you, correct or delete the details we hold about you. Email <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a> and we will do it.</p>
        </div>
    </div>
@endsection
