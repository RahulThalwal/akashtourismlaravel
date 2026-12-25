{{-- <x-destination-card :destination="$destination" />: a 3:4 photo, the name and one line. One link. --}}
@props(['destination', 'headingLevel' => 3])

<article {{ $attributes->class('destination-card') }}>
    @if ($destination->card_image)
        <img class="destination-card__image" src="{{ asset($destination->card_image) }}" alt="" width="600" height="800" loading="lazy" decoding="async">
    @else
        <div class="destination-card__image" role="presentation"></div>
    @endif

    <h{{ $headingLevel }} class="destination-card__title">
        <a class="destination-card__link" href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->name }}</a>
    </h{{ $headingLevel }}>

    @if ($destination->summary)
        <p class="destination-card__summary">{{ $destination->summary }}</p>
    @endif
</article>
