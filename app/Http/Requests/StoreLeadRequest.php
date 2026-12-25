<?php

namespace App\Http\Requests;

use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourPrice;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * One enquiry from the quote form (type "tour") or the contact form (type "contact").
 * Both use the same fields; the contact form needs a message instead of trip details.
 */
class StoreLeadRequest extends FormRequest
{
    /** Name of the hidden field that people never see and bots tend to fill in. */
    public const HONEYPOT = 'website';

    private ?Tour $tour = null;

    private ?Destination $destination = null;

    public function authorize(): bool
    {
        return true;
    }

    public function leadType(): string
    {
        return $this->route('lead_type') === 'contact' ? 'contact' : 'tour';
    }

    /** The published tour chosen in the "trip" select, if any. */
    public function selectedTour(): ?Tour
    {
        return $this->tour;
    }

    /** The published destination chosen in the "trip" select, if any. */
    public function selectedDestination(): ?Destination
    {
        return $this->destination;
    }

    protected function prepareForValidation(): void
    {
        // A filled honeypot is a bot. Answer as if it worked, but save and send nothing.
        if (filled($this->input(self::HONEYPOT))) {
            throw new HttpResponseException($this->expectsJson()
                ? response()->json(['message' => 'Thank you. Your enquiry has been sent.', 'redirect' => route('thank-you')])
                : redirect()->route('thank-you'));
        }

        $this->merge([
            'flexible_dates' => $this->boolean('flexible_dates'),
            'email' => is_string($this->input('email')) ? trim($this->input('email')) : $this->input('email'),
        ]);
    }

    public function rules(): array
    {
        $isTour = $this->leadType() === 'tour';

        return [
            // "tour:slug" or "destination:slug" from one select box. Only published records count.
            'trip' => ['nullable', 'string', 'max:140', $this->tripRule()],
            'travel_month' => ['nullable', 'date_format:Y-m', 'after_or_equal:'.now()->format('Y-m')],
            'travel_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'flexible_dates' => ['boolean'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:30'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'hotel_level' => ['nullable', Rule::in(array_keys(TourPrice::HOTEL_LEVELS))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'country' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9][0-9 ()\-]{5,30}$/'],
            'message' => [$isTour ? 'nullable' : 'required', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    private function tripRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            [$kind, $slug] = array_pad(explode(':', (string) $value, 2), 2, '');

            $record = match ($kind) {
                'tour' => $this->tour = Tour::published()->where('slug', $slug)->first(),
                'destination' => $this->destination = Destination::published()->where('slug', $slug)->first(),
                default => null,
            };

            if (! $record) {
                $fail('Please choose a tour or place from the list.');
            }
        };
    }

    public function messages(): array
    {
        return [
            'travel_month.date_format' => 'Please choose a month from the list.',
            'travel_month.after_or_equal' => 'Please choose this month or a later one.',
            'travel_date.date_format' => 'Please enter the date as day, month and year.',
            'travel_date.after_or_equal' => 'Please choose today or a later date.',
            'adults.min' => 'At least one adult needs to travel.',
            'name.required' => 'Please tell us your name.',
            'email.required' => 'Please give us an email address so we can send your quote.',
            'email.email' => 'Please check your email address. It should look like name@example.com.',
            'phone.regex' => 'Please use digits, starting with your country code, for example +44 7700 900123.',
            'message.required' => 'Please write a short message.',
            'consent.accepted' => 'Please agree to the privacy policy so we can reply to you.',
        ];
    }

    public function attributes(): array
    {
        return [
            'travel_month' => 'travel month',
            'travel_date' => 'travel date',
            'hotel_level' => 'hotel level',
        ];
    }
}
