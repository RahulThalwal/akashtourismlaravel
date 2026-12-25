{{--
    <x-faq :items="$faqs" schema />
    Questions as <details>: the first one is open and every answer is in the HTML.
    Pass only visible FAQs (Faq::visible()), so unconfirmed answers never reach production.
    With `schema`, adds FAQPage structured data for exactly the questions shown.
--}}
@props(['items' => [], 'schema' => false])

@php
    $items = collect($items);
@endphp

@if ($items->isNotEmpty())
    <div {{ $attributes->class('faq') }}>
        @foreach ($items as $faq)
            <details class="faq__item"{{ $loop->first ? ' open' : '' }}>
                <summary class="faq__question">
                    <span>{{ $faq->question }}</span>
                    <x-icon name="chevron-down" />
                </summary>
                <p class="faq__answer">{{ $faq->answer }}</p>
            </details>
        @endforeach
    </div>

    @if ($schema)
        @php
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $items->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
@endif
