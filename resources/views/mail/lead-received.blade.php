<x-mail::message>
# New {{ $lead->type === 'contact' ? 'message' : 'enquiry' }} #{{ $lead->id }}

Reply to this email to answer {{ $lead->name }} directly.

@include('mail.partials.lead-answers')

@if ($lead->page_url || $lead->utm_source || $lead->referrer || $lead->gclid)
**Where it came from**

@if ($lead->page_url)
Sent from: {{ $lead->page_url }}<br>
@endif
@if ($lead->referrer)
First arrived from: {{ $lead->referrer }}<br>
@endif
@if ($lead->utm_source)
Campaign: {{ collect([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign])->filter()->implode(' / ') }}<br>
@endif
@if ($lead->gclid)
Google Ads click
@endif
@endif
</x-mail::message>
