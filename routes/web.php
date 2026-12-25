<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/booking-terms', [PageController::class, 'terms'])->name('booking-terms');

// The airport transfer page was removed; its old URL goes to the tours list.
Route::permanentRedirect('/airport-pickup-drop-service', '/tours');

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
    Route::view('/_preview/500', 'errors.500')->name('preview.500');
}


Route::get('/', HomeController::class)->name('home');

// One view serves every published tour; drafts return 404.
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Every destination page: /delhi, /agra, /rajasthan-tour, /jammu-kashmir, /himachal-pradesh.
// Keep this last: it matches any single word not taken above.
Route::get('/{slug}', [DestinationController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('destinations.show');
