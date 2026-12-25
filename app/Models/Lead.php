<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    public const TYPES = ['tour', 'contact'];

    public const STATUSES = ['new', 'contacted', 'quoted', 'won', 'lost'];

    protected $fillable = [
        'type', 'name', 'email', 'phone', 'country', 'tour_id', 'destination_id', 'travel_date',
        'travel_month', 'flexible_dates', 'adults', 'children', 'hotel_level', 'message', 'page_url',
        'referrer', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid',
        'consent_at', 'status',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'flexible_dates' => 'boolean',
            'adults' => 'integer',
            'children' => 'integer',
            'consent_at' => 'datetime',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    /** What the guest asked about, for emails and the thank-you page. */
    public function subjectName(): ?string
    {
        return $this->tour?->name ?? $this->destination?->name;
    }
}
