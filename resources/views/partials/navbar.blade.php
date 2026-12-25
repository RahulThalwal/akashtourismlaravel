<header class="site-header">
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('site.name') }} home">
                <img src="{{ asset('images/icon.png') }}" alt="" class="brand-mark">
                <span>{{ config('site.name') }}</span>
            </a>
            <nav class="desktop-nav" aria-label="Primary navigation"><a href="{{ route('services') }}">Services</a><a
                    href="{{ route('airport-pickup-drop-service') }}">Airport pickup &amp; drop</a><a
                    href="{{ route('blog.index') }}">Blog</a><a href="{{ route('about') }}">About us</a><a
                    href="{{ route('privacy') }}">Privacy</a>                    </nav>
                    <div class="header-actions">
                <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav"
                    aria-label="Toggle menu"><span></span><span></span></button>
            </div>
        </header>
        <nav class="mobile-nav" id="mobile-nav" aria-label="Mobile navigation"><a href="#destinations">Explore</a><a
                href="{{ route('services') }}">Services</a><a href="{{ route('airport-pickup-drop-service') }}">Airport pickup &amp; drop</a><a href="{{ route('blog.index') }}">Blog</a><a
                href="{{ route('about') }}">About us</a><a href="{{ route('privacy') }}">Privacy</a></nav>
