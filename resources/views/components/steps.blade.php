{{--
    A real numbered sequence. <x-steps :steps="[['title' => 'Tell us your dates', 'text' => '...'], ...]" />
--}}
@props(['steps' => [], 'headingLevel' => 3])

<ol {{ $attributes->class('steps') }}>
    @foreach ($steps as $step)
        <li class="steps__item">
            <h{{ $headingLevel }} class="steps__title">{{ $loop->iteration }}. {{ $step['title'] }}</h{{ $headingLevel }}>
            @if (! empty($step['text']))
                <p class="steps__text">{{ $step['text'] }}</p>
            @endif
        </li>
    @endforeach
</ol>
