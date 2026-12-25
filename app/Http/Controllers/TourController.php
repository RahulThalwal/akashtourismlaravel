<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Tour;
use App\Support\WhatsApp;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    /** Length filter: key => [label, fewest days, most days]. */
    public const LENGTHS = [
        'short' => ['Up to 5 days', 1, 5],
        'week' => ['6 to 8 days', 6, 8],
        'long' => ['9 days or more', 9, null],
    ];

    public const REGIONS = [
        'golden-triangle' => 'Delhi, Agra and Jaipur',
        'rajasthan' => 'Rajasthan',
        'himalaya' => 'Himachal and Kashmir',
    ];

    public const INTERESTS = [
        'heritage' => 'Forts and monuments',
        'food' => 'Food',
        'desert' => 'Desert',
        'wildlife' => 'Wildlife',
        'spiritual' => 'Varanasi and the Ganges',
        'mountains' => 'Mountains',
    ];

    /**
     * Every published tour, filtered by query string so it works without JavaScript.
     * Values outside the lists are ignored, never echoed back.
     */
    public function index(Request $request): View
    {
        $filters = array_filter([
            'length' => $this->allowed($request->query('length'), self::LENGTHS),
            'region' => $this->allowed($request->query('region'), self::REGIONS),
            'interest' => $this->allowed($request->query('interest'), self::INTERESTS),
        ]);

        $all = Tour::published()->with('prices')->orderByDesc('is_featured')->ordered()->get();

        $tours = $all->filter(function (Tour $tour) use ($filters) {
            if (isset($filters['length'])) {
                [, $min, $max] = self::LENGTHS[$filters['length']];
                if ($tour->days < $min || ($max !== null && $tour->days > $max)) {
                    return false;
                }
            }
            if (isset($filters['region']) && $tour->region !== $filters['region']) {
                return false;
            }

            return ! isset($filters['interest']) || in_array($filters['interest'], $tour->interests ?? [], true);
        })->values();

        // Offer only the regions and interests that some published tour has.
        $regions = array_intersect_key(self::REGIONS, $all->pluck('region')->flip()->all());
        $interests = array_intersect_key(self::INTERESTS, $all->pluck('interests')->flatten()->flip()->all());

        return view('tours.index', [
            'tours' => $tours,
            'total' => $all->count(),
            'filters' => $filters,
            'lengths' => collect(self::LENGTHS)->map(fn ($length) => $length[0])->all(),
            'regions' => $regions,
            'interests' => $interests,
            'whatsappUrl' => WhatsApp::link(),
        ]);
    }

    /** One view for every tour. Drafts and tours published in the future return 404. */
    public function show(string $slug): View
    {
        $tour = Tour::published()
            ->where('slug', $slug)
            ->with(['itinerary', 'prices', 'destinations' => fn ($query) => $query->published()])
            ->firstOrFail();

        // Two other published tours, those sharing a region first.
        $related = Tour::published()
            ->whereKeyNot($tour->getKey())
            ->with('prices')
            ->orderByRaw('case when region = ? then 0 else 1 end', [$tour->region])
            ->orderByDesc('is_featured')
            ->ordered()
            ->take(2)
            ->get();

        // Longer versions of the Golden Triangle, linked from it only when they are published.
        $extensions = $tour->slug === 'golden-triangle-tour'
            ? Tour::published()->whereIn('slug', ['golden-triangle-ranthambore', 'golden-triangle-varanasi'])->ordered()->get()
            : collect();

        // The same photo never appears twice on a page: related tour cards keep theirs, then the
        // gallery takes up to three, then each day photo is shown once if still unused.
        $used = $related->pluck('card_image')->filter()->all();
        $gallery = collect($tour->gallery)
            ->filter(fn ($key) => config('photos.'.$key) && ! in_array($key, $used, true))
            ->unique()->take(3)->values();
        $used = array_merge($used, $gallery->all());
        $dayPhotos = [];
        foreach ($tour->itinerary as $day) {
            if ($day->image && config('photos.'.$day->image) && ! in_array($day->image, $used, true)) {
                $dayPhotos[$day->getKey()] = $day->image;
                $used[] = $day->image;
            }
        }

        return view('tours.show', [
            'tour' => $tour,
            'gallery' => $gallery,
            'dayPhotos' => $dayPhotos,
            'price' => $tour->fromPrice(),
            'faqs' => Faq::visible()->where('tour_id', $tour->getKey())->get(),
            'related' => $related,
            'extensions' => $extensions,
            'whatsappUrl' => WhatsApp::link(about: $tour->name),
        ]);
    }

    private function allowed(mixed $value, array $options): ?string
    {
        return is_string($value) && array_key_exists($value, $options) ? $value : null;
    }
}
