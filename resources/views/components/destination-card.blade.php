{{-- <x-destination-card :destination="$destination" />: a 3:4 photo, the name and one line. One link. --}}
@props(['destination', 'headingLevel' => 3])

<article {{ $attributes->class('destination-card') }}>
    @if (config('photos.'.$destination->card_image))
        <x-photo :name="$destination->card_image" class="destination-card__image" sizes="(min-width: 1280px) 282px, (min-width: 600px) 46vw, 100vw" />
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
