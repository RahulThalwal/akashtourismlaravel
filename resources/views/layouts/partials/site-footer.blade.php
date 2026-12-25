{{-- Site footer: brand, Tours, Destinations, Company and Contact us, then the copyright. Built from published records. --}}
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <a class="site-footer__name" href="{{ route('home') }}">
                    <img src="{{ asset('images/icon.png') }}" alt="{{ config('site.name') }}" width="140" height="140">
                </a>
                <p>{{ config('site.tagline') }}</p>
            </div>

            @if ($navTours->isNotEmpty() || $toursIndexUrl)
                <nav aria-labelledby="footer-tours">
                    <h2 class="site-footer__heading" id="footer-tours">Tours</h2>
                    <ul>
                        @foreach ($navTours as $tour)
                            <li><a href="{{ $tour->url() }}">{{ $tour->menuName() }}</a></li>
                        @endforeach
                        @if ($toursIndexUrl)
                            <li><a href="{{ $toursIndexUrl }}">All tours</a></li>
                        @endif
                    </ul>
                </nav>
            @endif

            @if ($navDestinations->isNotEmpty())
                <nav aria-labelledby="footer-destinations">
                    <h2 class="site-footer__heading" id="footer-destinations">Destinations</h2>
                    <ul>
                        @foreach ($navDestinations as $destination)
                            <li><a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->menuName() }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <nav aria-labelledby="footer-company">
                <h2 class="site-footer__heading" id="footer-company">Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy</a></li>
                    @if (config('site.booking_terms_published') && \Illuminate\Support\Facades\Route::has('booking-terms'))
                        <li><a href="{{ route('booking-terms') }}">Booking terms</a></li>
                    @endif
                </ul>
            </nav>

            <div class="site-footer__contact">
                <h2 class="site-footer__heading">Contact us</h2>
                <address>
                    <ul>
                        <li><a href="tel:{{ config('site.phone') }}" data-track="call_click">{{ config('site.phone_display') }}</a></li>
                        <li><a href="{{ \App\Support\WhatsApp::link() }}" data-track="whatsapp_click">WhatsApp</a></li>
                        <li><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                        @if (config('site.address'))
                            <li>{{ config('site.address') }}</li>
                        @endif
                    </ul>
                </address>
            </div>
        </div>

        <p class="site-footer__bottom">&copy; {{ now()->year }} {{ config('site.name') }}</p>
    </div>
</footer>
