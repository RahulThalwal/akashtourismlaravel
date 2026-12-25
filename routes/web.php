<?php

use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

Route::view('/services', 'services')->name('services');
Route::view('/about', 'about')->name('about');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/contact', 'contact')->name('contact');
Route::view('/airport-pickup-drop-service', 'airpot')->name('airport-pickup-drop-service');

// Destination pages keep their old URLs. These names are still used by older views.
foreach ([
    'rajasthan-tour' => 'destinations.rajasthan',
    'delhi' => 'destinations.delhi',
    'jammu-kashmir' => 'destinations.jammu-kashmir',
    'himachal-pradesh' => 'destinations.himachal-pradesh',
] as $slug => $name) {
    Route::get('/'.$slug, [DestinationController::class, 'show'])->defaults('slug', $slug)->name($name);
}
// Enquiries. Both forms save a lead first, then email; see LeadController.
Route::post('/contact', [LeadController::class, 'store'])
    ->defaults('lead_type', 'contact')
    ->middleware('throttle:leads')
    ->name('contact.submit');
Route::get('/get-a-quote', [LeadController::class, 'create'])->name('quote.create');
Route::post('/get-a-quote', [LeadController::class, 'store'])
    ->defaults('lead_type', 'tour')
    ->middleware('throttle:leads')
    ->name('quote.store');
Route::get('/thank-you', [LeadController::class, 'thankYou'])->name('thank-you');

// Local previews of the shared components. Never registered in production.
if (app()->environment('local', 'testing')) {
    Route::view('/_preview/components', 'preview.components')->name('preview.components');
}


$blogs = require resource_path('views/blog/data.php');

Route::get('/', HomeController::class)->name('home');

// One view serves every published tour; drafts return 404.
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');

Route::get('/blog', function () use ($blogs) {
    $latestBlogs = collect($blogs)->sortByDesc(fn (array $blog) => strtotime($blog['date']))->all();

    return view('blog.index', ['blogs' => $latestBlogs]);
})->name('blog.index');

Route::get('/blog/{slug}', function (string $slug) use ($blogs) {
    abort_unless(isset($blogs[$slug]), 404);

    return view('blog.show', ['blog' => $blogs[$slug], 'slug' => $slug]);
})->name('blog.show');

// Every destination page: /delhi, /agra, /rajasthan-tour, /jammu-kashmir, /himachal-pradesh.
// Keep this last: it matches any single word not taken above.
Route::get('/{slug}', [DestinationController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('destinations.show');
