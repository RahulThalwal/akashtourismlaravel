<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Tour;
use App\Support\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Blog::all();
        // The large first post is the newest one about a place we travel to.
        $first = $posts->first(fn (array $post) => $post['tour'] !== null) ?? $posts->first();

        return view('blog.index', [
            'first' => $first,
            'posts' => $posts->reject(fn (array $post) => $post['slug'] === $first['slug'])->values(),
        ]);
    }

    /** Every old post URL keeps working. On-topic posts link one tour and one destination. */
    public function show(string $slug): View
    {
        $post = Blog::find($slug);
        abort_if($post === null, 404);

        $tour = isset($post['tour'])
            ? Tour::published()->with('prices')->where('slug', $post['tour'])->first()
            : null;
        $destination = isset($post['destination'])
            ? Destination::published()->where('slug', $post['destination'])->first()
            : null;

        return view('blog.show', [
            'post' => $post,
            'tour' => $tour,
            // The tour card hides its photo if it is the post's own photo.
            'tourPhoto' => $tour && $tour->card_image !== $post['photo'],
            'destination' => $destination,
            'more' => Blog::all()->reject(fn ($other) => $other['slug'] === $slug)->take(2)->values(),
        ]);
    }
}
