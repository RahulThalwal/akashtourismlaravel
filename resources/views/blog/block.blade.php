{{-- One block of a blog post. Types come from App\Support\Blog. --}}
@switch($block['type'])
    @case('p')
        <p>{{ $block['text'] }}</p>
        @break

    @case('h2')
        <h2 id="{{ $block['id'] }}">{{ $block['text'] }}</h2>
        @break

    @case('h3')
        <h3 id="{{ $block['id'] }}">{{ $block['text'] }}</h3>
        @break

    @case('list')
        @if (! empty($block['heading']))
            <p class="post__list-heading">{{ $block['heading'] }}</p>
        @endif
        <ul>
            @foreach ($block['items'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
        @break

    @case('callout')
        <dl class="post__callout">
            @foreach ($block['items'] as $item)
                <div>
                    <dt>{{ $item['label'] }}</dt>
                    <dd>{{ $item['text'] }}</dd>
                </div>
            @endforeach
        </dl>
        @break

    @case('tips')
        <ul class="post__tips">
            @foreach ($block['items'] as $item)
                <li><strong>{{ $item['title'] }}.</strong> {{ $item['text'] ?? '' }}</li>
            @endforeach
        </ul>
        @break

    @case('table')
        <div class="post__table">
            <table>
                <thead>
                    <tr>
                        @foreach ($block['columns'] as $column)
                            <th scope="col">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($block['rows'] as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @break

    @case('itinerary')
        @if (! empty($block['heading']))
            <p class="post__list-heading">{{ $block['heading'] }}</p>
        @endif
        <ol class="post__itinerary">
            @foreach ($block['days'] as $day)
                <li><strong>{{ $day['label'] }}: {{ $day['title'] }}.</strong> {{ $day['text'] ?? '' }}</li>
            @endforeach
        </ol>
        @break

    @case('faq')
        <x-faq :items="collect($block['items'])->map(fn ($qa) => (object) ['question' => $qa['q'], 'answer' => $qa['a']])" />
        @break

    @case('note')
        <p class="post__note">{{ $block['text'] }}</p>
        @break
@endswitch
