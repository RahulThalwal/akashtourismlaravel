<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Tour;
use App\Support\WhatsApp;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** The hero photo. Nothing else on the page may use it. */
    private const HERO = 'hero';

    /** The place shown on the large tile, when it is published (the design shows Agra). */
    private const BIG_PLACE = 'agra';

    public function __invoke(): View
    {
        // Up to six published tours, featured ones first. Drafts never appear.
        $tours = Tour::published()
            ->with('prices')
            ->orderByDesc('is_featured')
            ->ordered()
            ->take(6)
            ->get();

        // The same photo never appears twice: the hero and tour cards keep theirs, then each
        // place tile takes its card photo, or its top photo, or none.
        $used = array_merge([self::HERO], $tours->pluck('card_image')->filter()->all());
        $places = Destination::published()->ordered()->take(5)->get()
            ->sortBy(fn (Destination $destination) => $destination->slug === self::BIG_PLACE ? 0 : 1)
            ->values()
            ->map(function (Destination $destination) use (&$used) {
                $photo = collect([$destination->card_image, $destination->hero_image])
                    ->first(fn ($key) => $key && config('photos.'.$key) && ! in_array($key, $used, true));
                if ($photo) {
                    $used[] = $photo;
                }

                return ['destination' => $destination, 'photo' => $photo];
            });

        return view('pages.home', [
            'heroPhoto' => self::HERO,
            'tours' => $tours,
            'places' => $places,
            'goldenTriangle' => Tour::published()->where('slug', 'golden-triangle-tour')->first(),
            'faqs' => Faq::visible()->where('group', 'home')->get(),
            'claims' => config('site.claims'),
            'whatsappUrl' => WhatsApp::link(),
        ]);
    }
}
