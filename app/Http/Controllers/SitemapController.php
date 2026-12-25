<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Tour;
use App\Support\Blog;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('services'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('contact'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('blog.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tours.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ]);

        if (config('site.booking_terms_published') && Route::has('booking-terms')) {
            $urls->push(['loc' => route('booking-terms'), 'changefreq' => 'yearly', 'priority' => '0.3']);
        }

        $urls = $urls
            ->concat(Blog::all()->map(fn (array $post) => [
                'loc' => route('blog.show', $post['slug']),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]))
            ->concat(Destination::published()->ordered()->get()->map(fn (Destination $destination) => [
                'loc' => route('destinations.show', $destination->slug),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ]))
            ->concat(Tour::published()->ordered()->get()->map(fn (Tour $tour) => [
                'loc' => route('tours.show', $tour),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ]))
            ->values();

        return response()->view('sitemap', compact('urls'), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
