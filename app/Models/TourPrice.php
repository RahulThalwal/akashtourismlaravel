<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPrice extends Model
{
    /** Hotel levels offered in the enquiry form and the price table. */
    public const HOTEL_LEVELS = [
        'standard' => '3-star',
        'superior' => '4-star',
        'luxury' => '5-star',
    ];

    protected $fillable = [
        'tour_id', 'hotel_level', 'group_size', 'price_per_person', 'currency', 'basis', 'source', 'needs_confirmation',
    ];

    protected function casts(): array
    {
        return [
            'group_size' => 'integer',
            'price_per_person' => 'integer',
            'needs_confirmation' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /** "₹12,500" with Indian digit grouping. */
    public function formatted(): string
    {
        $symbol = $this->currency === 'INR' ? '₹' : $this->currency.' ';

        return $symbol.self::indianGrouping($this->price_per_person);
    }

    public static function indianGrouping(int $amount): string
    {
        $digits = (string) $amount;

        if (strlen($digits) <= 3) {
            return $digits;
        }

        // Last three digits, then groups of two: 1234567 -> 12,34,567.
        $rest = preg_replace('/\B(?=(\d{2})+$)/', ',', substr($digits, 0, -3));

        return $rest.','.substr($digits, -3);
    }
}
