<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Tour;
use App\Support\WhatsApp;
use Illuminate\View\View;

class TourController extends Controller
{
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

        // Longer versions of this trip, linked only when they are published.
        $extensions = Tour::published()
            ->whereIn('slug', ['golden-triangle-ranthambore', 'golden-triangle-varanasi'])
            ->whereKeyNot($tour->getKey())
            ->ordered()
            ->get();

        return view('tours.show', [
            'tour' => $tour,
            'price' => $tour->fromPrice(),
            'faqs' => Faq::visible()->where('tour_id', $tour->getKey())->get(),
            'related' => $related,
            'extensions' => $extensions,
            'whatsappUrl' => WhatsApp::link(about: $tour->name),
        ]);
    }
}
