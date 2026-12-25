<?php

namespace App\View\Composers;

use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Gives the layout and pages the published tours and destinations for menus, the footer
 * and the enquiry form. Drafts never appear. Queried once per request.
 */
class NavigationComposer
{
    public function __construct(private Request $request)
    {
    }

    public function compose(View $view): void
    {
        // Kept on the request, so several views share one query and the next request starts fresh.
        if (! $this->request->attributes->has('navigation')) {
            $this->request->attributes->set('navigation', [
                'navTours' => Tour::published()->ordered()->get(['id', 'slug', 'name', 'short_name']),
                'navDestinations' => Destination::published()->ordered()->get(['id', 'slug', 'name', 'short_name', 'summary', 'card_image']),
                'toursIndexUrl' => Route::has('tours.index') ? route('tours.index') : null,
            ]);
        }

        $view->with($this->request->attributes->get('navigation'));
    }
}
