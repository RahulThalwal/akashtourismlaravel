{{--
    The enquiry form.
    <x-lead-form :action="route('quote.store')" :tours="$navTours" :destinations="$navDestinations" selected="tour:golden-triangle-tour" />

    variant="full"  two steps: your trip, then about you (quote page, contact, tour pages).
    variant="short" one step: trip, month, name, email, message (homepage).
    contact         makes the message required (contact page).

    Works as one ordinary form without JavaScript. resources/js/modules/lead-form.js turns
    the full form into two steps and stops a second submit.
--}}
@props([
    'action',
    'tours' => [],
    'destinations' => [],
    'selected' => null,
    'variant' => 'full',
    'id' => 'lead',
    'contact' => false,
])

@php
    $short = $variant === 'short';

    $tripOptions = ['' => 'Not sure yet'];
    if (collect($tours)->isNotEmpty()) {
        $tripOptions['Tours'] = collect($tours)->mapWithKeys(fn ($t) => ['tour:'.$t->slug => $t->name])->all();
    }
    if (collect($destinations)->isNotEmpty()) {
        $tripOptions['Places'] = collect($destinations)->mapWithKeys(fn ($d) => ['destination:'.$d->slug => $d->name])->all();
    }

    $months = ['' => 'Not sure yet'];
    foreach (range(0, 17) as $offset) {
        $month = now()->startOfMonth()->addMonthsNoOverflow($offset);
        $months[$month->format('Y-m')] = $month->format('F Y');
    }

    $hotelLevels = ['' => 'No preference'] + \App\Models\TourPrice::HOTEL_LEVELS;

    // Field name => id, for the error summary links.
    $fieldIds = collect(['trip', 'travel_month', 'travel_date', 'adults', 'children', 'hotel_level', 'name', 'email', 'country', 'phone', 'message', 'consent'])
        ->mapWithKeys(fn ($field) => [$field => $id.'-'.str_replace('_', '-', $field)]);
    $messageLabel = $contact ? 'Your message' : ($short ? 'Who is coming, and what do you want to see?' : 'Anything else we should know?');
@endphp

<form {{ $attributes->class(['lead-form', 'lead-form--short' => $short]) }}
    method="post" action="{{ $action }}" novalidate data-lead-form @unless ($short) data-steps="off" @endunless>
    @csrf
    <input type="hidden" name="page_url" value="{{ url()->current() }}">

    @if ($errors->any())
        <div class="lead-form__summary" role="alert" tabindex="-1" data-error-summary>
            <h2>Please check {{ trans_choice('{1} one thing|[2,*] :count things', $errors->count(), ['count' => $errors->count()]) }}</h2>
            <ul>
                @foreach ($errors->messages() as $field => $messages)
                    <li><a href="#{{ $fieldIds[$field] ?? $id.'-name' }}">{{ $messages[0] }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif

    <fieldset class="lead-form__step" data-step="1">
        @unless ($short)
            <legend class="lead-form__legend"><span class="lead-form__count">Step 1 of 2</span>Your trip</legend>
        @else
            <legend class="visually-hidden">Your trip</legend>
        @endunless
        <div class="lead-form__grid">
            <x-field name="trip" label="Tour or place" type="select" :id="$fieldIds['trip']" :options="$tripOptions" :value="$selected" :full="! $short" />
            <x-field name="travel_month" :label="$short ? 'When' : 'Travel month'" type="select" :id="$fieldIds['travel_month']" :options="$months" />
            @unless ($short)
                <x-field name="travel_date" label="Or an exact start date" type="date" :id="$fieldIds['travel_date']" :min="now()->toDateString()" optional />
                <div class="check field--full">
                    <input class="check__input" type="checkbox" name="flexible_dates" value="1" id="{{ $id }}-flexible-dates" @checked(old('flexible_dates'))>
                    <label class="check__label" for="{{ $id }}-flexible-dates">My dates are flexible</label>
                </div>
                <x-field name="adults" label="Adults" type="number" :id="$fieldIds['adults']" min="1" max="30" inputmode="numeric" value="2" />
                <x-field name="children" label="Children under 12" type="number" :id="$fieldIds['children']" min="0" max="20" inputmode="numeric" value="0" />
                <x-field name="hotel_level" label="Hotel level" type="select" :id="$fieldIds['hotel_level']" :options="$hotelLevels" full />
            @endunless
        </div>
        @unless ($short)
            <div class="lead-form__actions" data-step-actions hidden>
                <x-button data-step-next>Next: your details</x-button>
            </div>
        @endunless
    </fieldset>

    <fieldset class="lead-form__step" data-step="2">
        @unless ($short)
            <legend class="lead-form__legend"><span class="lead-form__count">Step 2 of 2</span>About you</legend>
        @else
            <legend class="visually-hidden">About you</legend>
        @endunless
        <div class="lead-form__grid">
            <x-field name="name" label="Your name" :id="$fieldIds['name']" autocomplete="name" maxlength="120" required />
            <x-field name="email" label="Email" type="email" :id="$fieldIds['email']" autocomplete="email" maxlength="190" required />
            @unless ($short)
                <x-field name="country" label="Country you live in" :id="$fieldIds['country']" autocomplete="country-name" maxlength="80" optional />
                <x-field name="phone" label="Phone or WhatsApp" type="tel" :id="$fieldIds['phone']" autocomplete="tel" maxlength="40" optional
                    hint="With country code, for example +44 7700 900123" />
            @endunless
            <x-field name="message" :label="$messageLabel" type="textarea" :id="$fieldIds['message']" maxlength="3000" :optional="! $contact && ! $short" :required="$contact" full />

            <div class="field field--full">
                <div class="check">
                    <input class="check__input" type="checkbox" name="consent" value="1" id="{{ $fieldIds['consent'] }}" required @checked(old('consent'))
                        @error('consent') aria-invalid="true" aria-describedby="{{ $fieldIds['consent'] }}-error" @enderror>
                    <label class="check__label" for="{{ $fieldIds['consent'] }}">
                        I agree that {{ config('site.name') }} may use these details to reply to my enquiry, as set out in the
                        <a href="{{ route('privacy') }}">privacy policy</a>.
                    </label>
                </div>
                @error('consent')
                    <p class="field__error" id="{{ $fieldIds['consent'] }}-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    <div class="lead-form__trap" aria-hidden="true">
        <label for="{{ $id }}-website">Leave this empty</label>
        <input type="text" name="{{ \App\Http\Requests\StoreLeadRequest::HONEYPOT }}" id="{{ $id }}-website" tabindex="-1" autocomplete="off">
    </div>

    <div class="lead-form__actions">
        @unless ($short)
            <x-button variant="outline" data-step-back hidden>Back</x-button>
        @endunless
        <x-button type="submit" data-submit>{{ $contact ? 'Send my message' : 'Get my quote' }}</x-button>
    </div>
    <p class="lead-form__status" role="status" aria-live="polite" data-form-status></p>
</form>
