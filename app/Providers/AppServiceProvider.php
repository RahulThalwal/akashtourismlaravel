<?php

namespace App\Providers;

use App\View\Composers\NavigationComposer;
use App\View\Composers\NotFoundComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'pages.*', 'tours.*', 'destinations.*', 'blog.*', 'errors::404', 'errors.404', 'preview.*'], NavigationComposer::class);
        View::composer(['errors::404', 'errors.404'], NotFoundComposer::class);

        // Enquiry forms: a few tries a minute per visitor, and a daily cap against floods.
        RateLimiter::for('leads', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'You have sent several enquiries in a short time. Please wait a few minutes, or message us on WhatsApp.';

                return $request->expectsJson()
                    ? response()->json(['message' => $message], 429)
                    : back()->withInput($request->except(['_token']))->withErrors(['form' => $message]);
            };

            return [
                Limit::perMinute(5)->by('minute:'.$request->ip())->response($tooMany),
                Limit::perDay(30)->by('day:'.$request->ip())->response($tooMany),
            ];
        });
    }
}
