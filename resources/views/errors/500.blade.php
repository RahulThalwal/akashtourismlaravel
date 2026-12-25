{{--
    Server error. Stands alone on purpose: no layout, menus or database, so it still shows when
    the database or a view is the problem. Uses only config values and the built CSS.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Something went wrong | {{ config('site.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('images/icon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="site-header__logo" href="{{ url('/') }}">{{ config('site.name') }}</a>
        </div>
    </header>
    <main id="main" class="section">
        <div class="container stack">
            <h1>Something went wrong on our side</h1>
            <p>Please try again in a few minutes. If you were sending an enquiry, you can also reach us directly:</p>
            <address class="stack">
                <a href="https://wa.me/{{ config('site.whatsapp') }}">WhatsApp</a>
                <a href="tel:{{ config('site.phone') }}">{{ config('site.phone_display') }}</a>
                <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
            </address>
            <a class="button button--primary" href="{{ url('/') }}">Back to the home page</a>
        </div>
    </main>
</body>
</html>
