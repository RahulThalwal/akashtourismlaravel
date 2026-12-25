{{--
    <x-review-card :review="$review" />
    A review is shown only with its text, the guest's name and country, and a link to where
    it was published. Anything missing: the component renders nothing.
    Shape: ['text' => '', 'name' => '', 'country' => '', 'source' => 'Tripadvisor', 'url' => 'https://...']
--}}
@props(['review' => null])

@if (filled($review['text'] ?? null) && filled($review['name'] ?? null) && filled($review['country'] ?? null) && filled($review['url'] ?? null))
    <figure {{ $attributes->class('review-card') }}>
        <blockquote class="review-card__text">
            <p>{{ $review['text'] }}</p>
        </blockquote>
        <figcaption class="review-card__meta">
            {{ $review['name'] }}, {{ $review['country'] }}.
            <a href="{{ $review['url'] }}" rel="noopener" target="_blank">Read it on {{ $review['source'] ?? 'the original site' }}</a>
        </figcaption>
    </figure>
@endif
