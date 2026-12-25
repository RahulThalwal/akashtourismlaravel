{{-- Site footer: brand, Tours, Destinations, Company and contact details. Built from published records. --}}
<footer class="site-footer">
    <div class="container site-footer__grid">
        <div class="site-footer__brand">
            <span class="site-footer__name">{{ config('site.name') }}</span>
            <span>Private tours across North India</span>
        </div>

        @if ($navTours->isNotEmpty() || $toursIndexUrl)
            <nav class="site-footer__group" aria-labelledby="footer-tours">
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
            <nav class="site-footer__group" aria-labelledby="footer-destinations">
                <h2 class="site-footer__heading" id="footer-destinations">Destinations</h2>
                <ul>
                    @foreach ($navDestinations as $destination)
                        <li><a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->menuName() }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        <nav class="site-footer__group" aria-labelledby="footer-company">
            <h2 class="site-footer__heading" id="footer-company">Company</h2>
            <ul>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('blog.index') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>

        <div class="site-footer__group">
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

    <div class="container site-footer__bottom">
        <ul class="site-footer__legal">
            <li><a href="{{ route('privacy') }}">Privacy</a></li>
            @if (config('site.booking_terms_published') && \Illuminate\Support\Facades\Route::has('booking-terms'))
                <li><a href="{{ route('booking-terms') }}">Booking terms</a></li>
            @endif
        </ul>
        <span>&copy; {{ now()->year }} {{ config('site.name') }}</span>
    </div>
</footer>
