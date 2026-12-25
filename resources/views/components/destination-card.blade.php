{{--
    <x-destination-card :destination="$destination" />
    A tile: the photo, with the place name and one line on a dark fade at the bottom. One link.
    photo: a key from config/photos.php; defaults to the destination's card photo. Pass
           :photo="null" when the page already shows that photo: the tile is then a plain
           dark tile with the same text, never an empty box.
    big:   the large tile of the homepage grid.
--}}
@props(['destination', 'headingLevel' => 3, 'photo' => false, 'big' => false])

@php
    $photo = $photo === false ? $destination->card_image : $photo;
    $hasPhoto = $photo && config('photos.'.$photo);
    // The first sentence is enough on a tile.
    $line = $destination->summary ? \Illuminate\Support\Str::of($destination->summary)->before('. ')->rtrim('.')->toString() : null;
@endphp

<article {{ $attributes->class(['destination-card', 'destination-card--big' => $big, 'destination-card--no-photo' => ! $hasPhoto]) }}>
    @if ($hasPhoto)
        <x-photo :name="$photo" class="destination-card__image"
            :sizes="$big ? '(min-width: 1280px) 480px, (min-width: 1024px) 38vw, 100vw' : '(min-width: 1280px) 380px, (min-width: 1024px) 30vw, 50vw'" />
    @endif

    <div class="destination-card__text">
        <h{{ $headingLevel }} class="destination-card__title">
            <a class="destination-card__link" href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->menuName() }}</a>
        </h{{ $headingLevel }}>
        @if ($line)
            <p class="destination-card__summary">{{ $line }}</p>
        @endif
    </div>
</article>
