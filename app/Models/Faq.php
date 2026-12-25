<?php

namespace App\Models;

use App\Models\Concerns\HasPublishedAt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasPublishedAt;

    protected $fillable = [
        'group', 'tour_id', 'destination_id', 'question', 'answer', 'needs_confirmation', 'sort_order', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'needs_confirmation' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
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

    /**
     * Published FAQs that may be shown here. In production, answers that still
     * need the owner's confirmation are left out entirely.
     */
    public function scopeVisible(Builder $query): Builder
    {
        $query->published()->orderBy('sort_order');

        if (app()->isProduction()) {
            $query->where('needs_confirmation', false);
        }

        return $query;
    }
}
