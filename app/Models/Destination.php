<?php

namespace App\Models;

use App\Models\Concerns\HasPublishedAt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasPublishedAt;

    protected $fillable = [
        'slug', 'name', 'short_name', 'summary', 'description', 'best_months', 'days_needed', 'sights',
        'hero_image', 'card_image', 'seo_title', 'seo_description', 'sort_order', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'sort_order' => 'integer',
            'sights' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tours(): BelongsToMany
    {
        return $this->belongsToMany(Tour::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function menuName(): string
    {
        return $this->short_name ?: $this->name;
    }
}
