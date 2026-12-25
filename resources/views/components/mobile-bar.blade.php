{{--
    Phone-only bar: Call, WhatsApp and Get a quote. It is the last element in the layout.
    <x-mobile-bar :whatsapp="$whatsappUrl" :quote="route('quote.create', ['tour' => $tour->slug])" />
--}}
@props([
    'whatsapp' => null,
    'quote' => null,
])

<nav {{ $attributes->class('mobile-bar') }} aria-label="Contact us">
    <x-button :href="'tel:'.config('site.phone')" variant="outline" data-track="call_click">Call</x-button>
    <x-button :href="$whatsapp ?? \App\Support\WhatsApp::link()" variant="whatsapp" data-track="whatsapp_click">WhatsApp</x-button>
    <x-button :href="$quote ?? route('quote.create')">Get a quote</x-button>
</nav>
