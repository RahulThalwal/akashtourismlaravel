{{--
    Contact details on the left, the enquiry form on the right (homepage, contact, get a quote).
    On the quote and contact pages it is the page hero: pass :heading-level="1" and a :breadcrumb.
    <x-quote-section title="Tell us about your trip" :heading-level="2" :whatsapp="$url">
        <x-slot:intro>Rough dates are fine...</x-slot:intro>
        <x-lead-form ... />
    </x-quote-section>
    An `aside` slot replaces the intro and contact details under the title (the homepage
    shows its numbered steps and a WhatsApp button there).
--}}
@props([
    'title',
    'headingLevel' => 2,
    'whatsapp' => null,
    'breadcrumb' => null,
])

<section {{ $attributes->class(['quote-section', 'section', 'section--mist']) }} aria-labelledby="quote-section-title">
    <div class="container split">
        <div class="split__aside quote-section__aside">
            @if ($breadcrumb !== null)
                <x-breadcrumb :items="$breadcrumb" />
            @endif
            <h{{ $headingLevel }} class="quote-section__title" id="quote-section-title">{{ $title }}</h{{ $headingLevel }}>
            @isset($aside)
                {{ $aside }}
            @else
                @isset($intro)
                    <p class="muted">{{ $intro }}</p>
                @endisset
                @if (config('site.reply_time'))
                    <p>We reply {{ config('site.reply_time') }}.</p>
                @endif
                <address class="quote-section__contact">
                    Prefer to talk?<br>
                    <a class="text-link--whatsapp" href="{{ $whatsapp ?? \App\Support\WhatsApp::link() }}" data-track="whatsapp_click">Ask on WhatsApp</a><br>
                    <a href="tel:{{ config('site.phone') }}" data-track="call_click">{{ config('site.phone_display') }}</a><br>
                    <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                    @if (config('site.address'))
                        <br><span class="muted">{{ config('site.address') }}</span>
                    @endif
                </address>
            @endisset
        </div>
        <div class="split__main">
            {{ $slot }}
        </div>
    </div>
</section>
