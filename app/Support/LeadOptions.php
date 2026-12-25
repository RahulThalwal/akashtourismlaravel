<?php

namespace App\Support;

/**
 * The choices shared by the enquiry bar on the homepage and the enquiry form, so a value
 * picked in one is always a value the other can show.
 */
class LeadOptions
{
    /** The most people the enquiry bar offers; the form itself accepts up to 30 adults. */
    public const MAX_PEOPLE = 10;

    /** "tour:slug" and "destination:slug" options, grouped, after "Not sure yet". */
    public static function trips(iterable $tours, iterable $destinations): array
    {
        $options = ['' => 'Not sure yet'];
        $tours = collect($tours);
        $destinations = collect($destinations);

        if ($tours->isNotEmpty()) {
            $options['Tours'] = $tours->mapWithKeys(fn ($t) => ['tour:'.$t->slug => $t->name])->all();
        }
        if ($destinations->isNotEmpty()) {
            $options['Places'] = $destinations->mapWithKeys(fn ($d) => ['destination:'.$d->slug => $d->name])->all();
        }

        return $options;
    }

    /** This month and the next 17, as "Y-m" => "F Y". */
    public static function months(): array
    {
        $months = ['' => 'Not sure yet'];
        foreach (range(0, 17) as $offset) {
            $month = now()->startOfMonth()->addMonthsNoOverflow($offset);
            $months[$month->format('Y-m')] = $month->format('F Y');
        }

        return $months;
    }

    /** 1 to 10 people; the last option reads "10 or more". */
    public static function people(): array
    {
        $options = [];
        foreach (range(1, self::MAX_PEOPLE) as $count) {
            $options[$count] = $count === self::MAX_PEOPLE ? $count.' or more' : (string) $count;
        }

        return $options;
    }

    /** A month from the query string, only if it is one of the offered months. */
    public static function month(mixed $value): ?string
    {
        return is_string($value) && $value !== '' && array_key_exists($value, self::months()) ? $value : null;
    }

    /** A number of people from the query string, only if it is one of the offered numbers. */
    public static function peopleCount(mixed $value): ?int
    {
        return is_string($value) && ctype_digit($value) && array_key_exists((int) $value, self::people()) ? (int) $value : null;
    }

    /** "tour:slug" or "destination:slug" from the query string, or null. Never echoed otherwise. */
    public static function trip(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^(tour|destination):[a-z0-9-]{1,120}$/', $value) ? $value : null;
    }
}
