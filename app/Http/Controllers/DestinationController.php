<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Support\WhatsApp;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /** One view for every destination. Only published tours are listed. */
    public function show(string $slug): View
    {
        $destination = Destination::published()
            ->where('slug', $slug)
            ->with(['tours' => fn ($query) => $query->published()->with('prices')])
            ->firstOrFail();

        $tours = $destination->tours;

        // The same photo never appears twice on a page: tour card photos win.
        $cardPhotos = $tours->pluck('card_image')->filter()->all();
        $hero = $destination->hero_image && config('photos.'.$destination->hero_image)
            && ! in_array($destination->hero_image, $cardPhotos, true)
            ? $destination->hero_image
            : null;
        $used = array_filter([...$cardPhotos, $hero]);

        $sights = collect($destination->sights ?? [])->map(function (array $sight) use (&$used) {
            $photo = $sight['photo'] ?? null;
            if ($photo && config('photos.'.$photo) && ! in_array($photo, $used, true)) {
                $used[] = $photo;
            } else {
                $photo = null;
            }

            return ['name' => $sight['name'], 'text' => $sight['text'] ?? null, 'photo' => $photo];
        });

        return view('destinations.show', [
            'destination' => $destination,
            'hero' => $hero,
            'sights' => $sights,
            'tours' => $tours,
            'faqs' => Faq::visible()->where('destination_id', $destination->getKey())->get(),
            'whatsappUrl' => WhatsApp::link(about: 'trip to '.$destination->name),
        ]);
    }
}
