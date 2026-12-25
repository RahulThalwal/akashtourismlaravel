@extends('layouts.app')

{{-- Contact: the form first, with phone, WhatsApp and email beside it. No hero photo. --}}

@section('seo')
    <x-seo title="Contact us"
        :description="'Questions about a private North India tour? Write to '.config('site.name').', call or send a WhatsApp message.'" />
@endsection

@section('content')
    <x-quote-section title="Contact us" :heading-level="1" :breadcrumb="[['label' => 'Contact']]" :whatsapp="$whatsappUrl">
        <x-slot:intro>Questions about a trip, a price or anything else. Write to us here, call, or send a WhatsApp message.</x-slot:intro>
        <x-lead-form id="contact-lead" variant="short" contact :action="route('contact.submit')" :tours="$navTours" :destinations="$navDestinations" />
    </x-quote-section>

    <x-cta-band title="Already know where you want to go?"
        text="The quote form asks for your dates, group and hotel level, so we can reply with a plan and a price."
        :href="route('quote.create')" />
@endsection
