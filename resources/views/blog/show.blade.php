@extends('layouts.app')

{{--
    One blog post: 720px text column, a wide photo, a contents list, and for on-topic posts one
    tour card inside the text and a link to the destination at the end.
--}}

@php
    $photo = $post['photo'] ? config('photos.'.$post['photo']) : null;
    // The tour card goes before the second H2 (or at the end of a post with fewer headings).
    $cardBefore = $tour ? ($post['contents'][1]['id'] ?? null) : null;
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post['title'],
        'description' => $post['intro'],
        'image' => $photo ? asset('images/photos/'.$post['photo'].'-'.last($photo['widths']).'.webp') : null,
        'datePublished' => $post['published']->toDateString(),
        'author' => ['@type' => 'Organization', 'name' => config('site.name'), 'url' => url('/')],
        'publisher' => ['@type' => 'Organization', 'name' => config('site.name'), 'url' => url('/')],
        'mainEntityOfPage' => url()->current(),
    ]);
@endphp

@section('seo')
    <x-seo :title="$post['title']" :description="$post['intro']" type="article"
        :image="$photo ? 'images/photos/'.$post['photo'].'-'.last($photo['widths']).'.webp' : null" />
@endsection

@push('head')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <article class="post">
        <header class="container post__header">
            <x-breadcrumb :items="[['label' => 'Blog', 'url' => route('blog.index')], ['label' => $post['title']]]" />
            @if ($post['category'])
                <p class="post__category">{{ $post['category'] }}</p>
            @endif
            <h1 class="post__title">{{ $post['title'] }}</h1>
            @if ($post['intro'])
                <p class="post__intro">{{ $post['intro'] }}</p>
            @endif
            <p class="post__meta">
                By {{ config('site.name') }} ·
                <time datetime="{{ $post['published']->toDateString() }}">{{ $post['published']->format('j F Y') }}</time>
                @if ($post['read_time']) · {{ $post['read_time'] }}@endif
            </p>
        </header>

        @if ($photo)
            <div class="container post__figure">
                <x-photo :name="$post['photo']" class="post__photo" priority sizes="(min-width: 1280px) 1200px, 100vw" />
            </div>
        @endif

        <div class="container post__body">
            @if (count($post['contents']) >= 3)
                <nav class="post__contents" aria-labelledby="contents-title">
                    <h2 class="post__contents-title" id="contents-title">In this post</h2>
                    <ol>
                        @foreach ($post['contents'] as $item)
                            <li><a href="#{{ $item['id'] }}">{{ $item['text'] }}</a></li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            @foreach ($post['blocks'] as $block)
                @if ($cardBefore && ($block['id'] ?? null) === $cardBefore)
                    @include('blog.tour', ['tour' => $tour, 'photo' => $tourPhoto])
                @endif
                @include('blog.block', ['block' => $block])
            @endforeach

            @if ($tour && ! $cardBefore)
                @include('blog.tour', ['tour' => $tour, 'photo' => $tourPhoto])
            @endif

            @if ($destination)
                <p class="post__destination">
                    More about {{ $destination->name }}:
                    <a class="text-link" href="{{ route('destinations.show', $destination->slug) }}">best months, sights and tours</a>
                </p>
            @endif
        </div>
    </article>

    @if ($destination)
        <x-cta-band :title="'Plan a trip to '.$destination->name"
            :text="'Read about '.$destination->name.', or tell us your dates and we will suggest a route.'"
            :href="route('quote.create', ['destination' => $destination->slug])" button="Get my quote" />
    @endif

    @if ($more->isNotEmpty())
        <section class="section" aria-labelledby="more-title">
            <div class="container post__more">
                <h2 class="section__title" id="more-title">More from the blog</h2>
                <ul class="post__more-list">
                    @foreach ($more as $other)
                        <li><a class="text-link" href="{{ route('blog.show', $other['slug']) }}">{{ $other['title'] }}</a></li>
                    @endforeach
                    <li><a class="text-link" href="{{ route('blog.index') }}">All posts</a></li>
                </ul>
            </div>
        </section>
    @endif
@endsection
