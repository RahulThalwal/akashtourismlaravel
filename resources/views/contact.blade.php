<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.seo', [
        'seoTitle' => 'Contact Us | Akash Tourism',
        'seoDescription' =>
            'Talk to Akash Tourism about your next journey through Delhi, Agra, Jammu & Kashmir, or Himachal Pradesh.',
        'seoType' => 'website',
        'seoSchema' => [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact Akash Tourism',
            'description' => 'Plan your next journey with Akash Tourism.',
        ],
    ])
    @vite(['resources/css/legacy.css', 'resources/js/legacy.js'])
</head>

<body class="contact-page">
    <div class="site-shell">
           @include('partials.navbar')
        <main>
            <section class="contact-hero">
                <div>
                    <p class="eyebrow dark"><span></span> Start a conversation</p>
                    <h1>Let&rsquo;s make<br><em>somewhere new.</em></h1>
                    <p>Tell us what you are dreaming about. A slow week in the hills, a food-filled city break, or
                        something you have not imagined yet.</p>
                    <div class="contact-details">
                        <a href="mailto:{{ config('site.email') }}"><span>Email</span>{{ config('site.email') }}</a>
                        <a href="tel:{{ config('site.phone') }}"><span>Call</span>{{ config('site.phone_display') }}</a>
                    </div>
                </div>

                <div class="contact-card">
                    <p class="eyebrow"><span></span> Plan your journey</p>

                    @if ($errors->any())
                        <p class="contact-error">Please check the form and try again: {{ $errors->first() }}</p>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="post">
                        @csrf
                        <label for="contact-name">Your name</label>
                        <input id="contact-name" name="name" type="text" value="{{ old('name') }}"
                            placeholder="What should we call you?" required>

                        <label for="contact-email">Email address</label>
                        <input id="contact-email" name="email" type="email" value="{{ old('email') }}"
                            placeholder="you@example.com" required>

                        <label for="contact-message">Tell us a little</label>
                        <textarea id="contact-message" name="message" rows="4" placeholder="Where are you thinking of going?">{{ old('message') }}</textarea>

                        <label class="legacy-consent" for="contact-consent"><input id="contact-consent" name="consent" type="checkbox" value="1" required @checked(old('consent'))>
                            I agree that {{ config('site.name') }} may use these details to reply to me, as set out in the <a href="{{ route('privacy') }}">privacy policy</a>.</label>
                        <div class="lead-form__trap" aria-hidden="true"><label for="contact-website">Leave this empty</label><input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>

                        <button class="primary-button" type="submit">Send enquiry <span>&#8599;</span></button>
                    </form>
                </div>
            </section>

            <section class="contact-note">
                <p class="eyebrow dark"><span></span> Good to know</p>
                <h2>Human answers.<br><em>Usually within a day.</em></h2>
                <p>We read every message ourselves and will come back with a few thoughtful questions before suggesting
                    a route.</p>
            </section>
        </main>
        @include('partials.footer')
    </div>

    <div class="search-modal" role="dialog" aria-modal="true" aria-label="Search destinations" hidden>
        <div class="search-panel">
            <button class="modal-close" type="button" aria-label="Close search">&times;</button>
            <p class="eyebrow dark"><span></span> Find your next story</p>
            <h2>Where will you<br><em>wander?</em></h2>
            <form data-search-form>
                <label for="destination-search">Search a place</label>
                <div class="search-input">
                    <input id="destination-search" type="search" placeholder="Try 'mountains' or 'Agra'">
                    <button type="submit" aria-label="Submit search">&#8599;</button>
                </div>
                <p class="search-result" aria-live="polite"></p>
            </form>
        </div>
    </div>
</body>

</html>
