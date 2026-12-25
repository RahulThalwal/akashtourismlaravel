@php
    $rows = array_filter([
        'Trip' => $lead->subjectName(),
        'Travel month' => $lead->travel_month ? \Illuminate\Support\Carbon::createFromFormat('Y-m', $lead->travel_month)->format('F Y') : null,
        'Travel date' => $lead->travel_date?->format('j F Y'),
        'Dates are flexible' => $lead->flexible_dates ? 'Yes' : null,
        'Adults' => $lead->adults,
        'Children' => $lead->children,
        'Hotel level' => $lead->hotel_level ? \App\Models\TourPrice::HOTEL_LEVELS[$lead->hotel_level] ?? $lead->hotel_level : null,
        'Name' => $lead->name,
        'Email' => $lead->email,
        'Country' => $lead->country,
        'Phone or WhatsApp' => $lead->phone,
    ], fn ($value) => $value !== null && $value !== '');
@endphp
<x-mail::table>
| | |
|:--|:--|
@foreach ($rows as $label => $value)
| **{{ $label }}** | {{ str_replace('|', '/', (string) $value) }} |
@endforeach
</x-mail::table>

@if ($lead->message)
**Message**

{{ $lead->message }}
@endif
