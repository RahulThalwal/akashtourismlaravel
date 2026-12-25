{{--
    Site header. Menus list only published tours and destinations.
    Dropdowns are <details>, so they open by click, keyboard and touch without JavaScript.
    Below 1024px, resources/js/modules/menu.js folds the menu behind the toggle; without
    JavaScript the menu simply stays open under the logo.
    The phone number shows from 1280px; "Get a quote" from 640px (phones have the bottom bar).
--}}
<header class="site-header" data-site-header>
    <div class="container site-header__inner">
        <a class="site-header__logo" href="{{ route('home') }}">
            <img src="{{ asset('images/icon.png') }}" alt="{{ config('site.name') }}" width="72" height="72">
        </a>

        <a class="site-header__phone" href="tel:{{ config('site.phone') }}" data-track="call_click">{{ config('site.phone_display') }}</a>
        <span class="site-header__cta"><x-button :href="route('quote.create')">Get a quote</x-button></span>

        <button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle hidden>
            <x-icon name="menu" data-icon-open />
            <x-icon name="close" data-icon-close hidden />
            <span class="visually-hidden">Menu</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main">
            <ul class="site-nav__list">
                @if ($navTours->isNotEmpty() || $toursIndexUrl)
                    <li class="site-nav__item">
                        <details class="site-nav__dropdown" data-dropdown>
                            <summary class="site-nav__link">Tours <x-icon name="chevron-down" /></summary>
                            <ul class="site-nav__menu">
                                @foreach ($navTours as $tour)
                                    <li><a href="{{ $tour->url() }}">{{ $tour->menuName() }}</a></li>
                                @endforeach
                                @if ($toursIndexUrl)
                                    <li class="site-nav__all"><a href="{{ $toursIndexUrl }}">All tours</a></li>
                                @endif
                            </ul>
                        </details>
                    </li>
                @endif

                @if ($navDestinations->isNotEmpty())
                    <li class="site-nav__item">
                        <details class="site-nav__dropdown" data-dropdown>
                            <summary class="site-nav__link">Destinations <x-icon name="chevron-down" /></summary>
                            <ul class="site-nav__menu">
                                @foreach ($navDestinations as $destination)
                                    <li><a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->name }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    </li>
                @endif

                <li class="site-nav__item">
                    <a class="site-nav__link" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a>
                </li>
                <li class="site-nav__item">
                    <a class="site-nav__link" href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
                </li>
            </ul>
        </nav>
    </div>
</header>
