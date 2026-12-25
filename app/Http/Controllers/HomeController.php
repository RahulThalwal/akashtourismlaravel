<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Tour;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Up to four published tours, featured ones first. Drafts never appear.
        $tours = Tour::published()
            ->with('prices')
            ->orderByDesc('is_featured')
            ->ordered()
            ->take(4)
            ->get();

        return view('pages.home', [
            'tours' => $tours,
            'goldenTriangle' => Tour::published()->where('slug', 'golden-triangle-tour')->first(),
            'faqs' => Faq::visible()->where('group', 'home')->get(),
            'claims' => config('site.claims'),
        ]);
    }
}
