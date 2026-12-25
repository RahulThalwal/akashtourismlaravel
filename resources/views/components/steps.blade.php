{{--
    A real numbered sequence, each number in a dark circle.
    <x-steps :steps="[['title' => 'Tell us your dates', 'text' => '...'], ...]" />
    stacked: one step under another (the homepage quote section). Otherwise side by side.
--}}
@props(['steps' => [], 'headingLevel' => 3, 'stacked' => false])

<ol {{ $attributes->class(['steps', 'steps--stacked' => $stacked]) }}>
    @foreach ($steps as $step)
        <li class="steps__item">
            <h{{ $headingLevel }} class="steps__title">{{ $step['title'] }}</h{{ $headingLevel }}>
            @if (! empty($step['text']))
                <p class="steps__text">{{ $step['text'] }}</p>
            @endif
        </li>
    @endforeach
</ol>
