@php
    $about = $lead->subjectName();
@endphp
<x-mail::message>
# Thank you, {{ $lead->name }}

We have your {{ $lead->type === 'contact' ? 'message' : 'enquiry' }}{{ $about ? ' about the '.$about : '' }}. A member of our team will read it and reply to this email address.

If you would like to talk sooner, message us on WhatsApp.

<x-mail::button :url="\App\Support\WhatsApp::link(message: $about ? 'Hello, I have just sent an enquiry about the '.$about.'.' : 'Hello, I have just sent an enquiry on your website.')" color="success">
Ask on WhatsApp
</x-mail::button>

Here is a copy of what you sent us.

@include('mail.partials.lead-answers')

{{ config('site.name') }}<br>
{{ config('site.email') }} · {{ config('site.phone_display') }}
</x-mail::message>
