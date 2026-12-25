{{--
    A fact still waiting for the owner. Shows [CONFIRM: ...] on local previews only,
    and nothing at all in production. Every use is listed in CONTENT-NEEDED.md.
--}}
@unless (app()->isProduction())
    <mark class="confirm">[CONFIRM: {{ $slot }}]</mark>
@endunless
