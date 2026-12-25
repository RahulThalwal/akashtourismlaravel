@extends('layouts.app')

{{-- Blog list: one large first post, then a two-column list. --}}

@section('seo')
    <x-seo title="Travel journal: ideas for North India and beyond"
        description="Guides and ideas for travelling in Delhi, Agra, Rajasthan, Himachal and Kashmir, and a few further afield." />
@endsection

@section('content')
    <x-page-hero title="Travel journal" :breadcrumb="[['label' => 'Blog']]">
        <p>Guides and ideas for travelling in North India, and a few places further afield.</p>
    </x-page-hero>

    <section class="section blog-list" aria-label="Posts">
        <div class="container">
            @if ($first)
                <article @class(['post-card', 'post-card--first', 'post-card--no-photo' => ! $first['photo']])>
                    @if ($first['photo'])
                        <x-photo :name="$first['photo']" class="post-card__photo" priority sizes="(min-width: 1024px) 660px, 100vw" />
                    @endif
                    <div class="post-card__text">
                        <p class="post-card__meta">{{ $first['category'] }}</p>
                        <h2 class="post-card__title">
                            <a class="post-card__link" href="{{ route('blog.show', $first['slug']) }}">{{ $first['title'] }}</a>
                        </h2>
                        @if ($first['intro'])
                            <p class="muted">{{ $first['intro'] }}</p>
                        @endif
                        <p class="post-card__date"><time datetime="{{ $first['published']->toDateString() }}">{{ $first['published']->format('j F Y') }}</time>@if ($first['read_time']) · {{ $first['read_time'] }}@endif</p>
                    </div>
                </article>
            @endif

            @if ($posts->isNotEmpty())
                <div class="blog-list__grid">
                    @foreach ($posts as $post)
                        <article @class(['post-card', 'post-card--no-photo' => ! $post['photo']])>
                            @if ($post['photo'])
                                <x-photo :name="$post['photo']" class="post-card__photo" sizes="(min-width: 768px) 46vw, 100vw" />
                            @endif
                            <div class="post-card__text">
                                <p class="post-card__meta">{{ $post['category'] }}</p>
                                <h2 class="post-card__title post-card__title--small">
                                    <a class="post-card__link" href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                                </h2>
                                @if ($post['intro'])
                                    <p class="muted">{{ $post['intro'] }}</p>
                                @endif
                                <p class="post-card__date"><time datetime="{{ $post['published']->toDateString() }}">{{ $post['published']->format('j F Y') }}</time>@if ($post['read_time']) · {{ $post['read_time'] }}@endif</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-cta-band title="Planning a trip to North India?"
        text="Tell us your dates and what you would like to see. We reply with a route and a price."
        :href="route('quote.create')" />
@endsection
