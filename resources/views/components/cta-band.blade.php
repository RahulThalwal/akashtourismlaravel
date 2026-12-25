{{--
    The closing section at the end of a page.
    <x-cta-band title="Not sure which tour?" text="Tell us your dates..." :href="route('quote.create')" button="Get my quote" />
--}}
@props([
    'title',
    'text' => null,
    'href' => null,
    'button' => 'Get my quote',
    'whatsapp' => null,
])

<section {{ $attributes->class(['cta-band', 'section', 'section--mist']) }} aria-labelledby="cta-band-title">
    <div class="container cta-band__inner">
        <div class="cta-band__text">
            <h2 class="cta-band__title" id="cta-band-title">{{ $title }}</h2>
            @if ($text)
                <p class="muted">{{ $text }}</p>
            @endif
        </div>
        <div class="cta-band__actions">
            <x-button :href="$href ?? route('quote.create')">{{ $button }}</x-button>
            @if ($whatsapp)
                <a class="text-link text-link--whatsapp" href="{{ $whatsapp }}" data-track="whatsapp_click">Ask on WhatsApp</a>
            @endif
        </div>
    </div>
</section>
