{{--
    <x-trip-bar :tours="$navTours" :destinations="$navDestinations" />
    The enquiry bar under the homepage hero: where, when and how many, then "Get my quote".
    A plain GET form to the quote page, so it works without JavaScript; the quote page
    preselects the same place, month and number of people in the full form.
--}}
@props(['tours' => [], 'destinations' => [], 'id' => 'trip-bar'])

<form {{ $attributes->class('trip-bar') }} method="get" action="{{ route('quote.create') }}" aria-label="Start a quote">
    <x-field name="trip" label="Where do you want to go?" type="select" :id="$id.'-trip'"
        :options="\App\Support\LeadOptions::trips($tours, $destinations)" />
    <x-field name="travel_month" label="When?" type="select" :id="$id.'-month'"
        :options="\App\Support\LeadOptions::months()" />
    <x-field name="people" label="How many people?" type="select" :id="$id.'-people'"
        :options="\App\Support\LeadOptions::people()" value="2" />
    <x-button type="submit">Get my quote <x-icon name="arrow-right" /></x-button>
</form>
