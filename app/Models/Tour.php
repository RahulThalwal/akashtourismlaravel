<?php

namespace App\Models;

use App\Models\Concerns\HasPublishedAt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class Tour extends Model
{
    use HasPublishedAt;

    protected $fillable = [
        'slug', 'name', 'short_name', 'summary', 'days', 'nights', 'start_city', 'end_city', 'pace',
        'best_months', 'best_for', 'card_line', 'region', 'interests', 'route', 'highlights', 'inclusions',
        'exclusions', 'notes', 'gallery', 'hero_image', 'card_image', 'price_basis', 'itinerary_is_draft',
        'seo_title', 'seo_description', 'sort_order', 'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'days' => 'integer',
            'nights' => 'integer',
            'interests' => 'array',
            'route' => 'array',
            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'notes' => 'array',
            'gallery' => 'array',
            'itinerary_is_draft' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** The day-by-day plan. Not called days(): that name is the number-of-days column. */
    public function itinerary(): HasMany
    {
        return $this->hasMany(TourDay::class)->orderBy('day_number');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TourPrice::class);
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withPivot('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** The tour page, or the quote form with this tour chosen until tour pages exist. */
    public function url(): string
    {
        return Route::has('tours.show')
            ? route('tours.show', $this)
            : route('quote.create', ['tour' => $this->slug]);
    }

    public function menuName(): string
    {
        return $this->short_name ?: $this->name;
    }

    /** "6 days / 5 nights", or "1 day" for a day trip. */
    public function durationLabel(): string
    {
        $days = trans_choice('{1} :count day|[2,*] :count days', $this->days, ['count' => $this->days]);

        if ($this->nights < 1) {
            return $days;
        }

        return $days.' / '.trans_choice('{1} :count night|[2,*] :count nights', $this->nights, ['count' => $this->nights]);
    }

    /** Prices the owner has confirmed. A price that needs confirmation is never shown. */
    public function confirmedPrices(): Collection
    {
        $prices = $this->relationLoaded('prices') ? $this->prices : $this->prices()->get();

        return $prices->reject(fn (TourPrice $price) => $price->needs_confirmation)->values();
    }

    /** The lowest confirmed per-person price in the given currency, or null for "Price on request". */
    public function fromPrice(string $currency = 'INR'): ?TourPrice
    {
        return $this->confirmedPrices()->where('currency', $currency)->sortBy('price_per_person')->first();
    }

    /** Stop names on the route, for example ["Delhi", "Agra", "Jaipur"]. */
    public function routeStops(): array
    {
        return array_values(array_filter(array_map(
            fn ($stop) => is_array($stop) ? ($stop['name'] ?? null) : $stop,
            $this->route ?? []
        )));
    }

    public function visitsAgra(): bool
    {
        return in_array('Agra', $this->routeStops(), true);
    }
}
