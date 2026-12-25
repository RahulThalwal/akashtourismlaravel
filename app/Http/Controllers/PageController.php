<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Support\WhatsApp;
use Illuminate\View\View;

/** The simple pages: Services, About, Contact, Privacy and Booking terms. */
class PageController extends Controller
{
    public function services(): View
    {
        return view('pages.services', [
            // Three tours to start from; their card photos must differ from the hero photo.
            'tours' => Tour::published()->with('prices')->orderByDesc('is_featured')->ordered()->take(3)->get(),
            'whatsappUrl' => WhatsApp::link(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['whatsappUrl' => WhatsApp::link()]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['whatsappUrl' => WhatsApp::link()]);
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /** Built, but returns 404 until the owner supplies the terms and sets booking_terms_published. */
    public function terms(): View
    {
        abort_unless(config('site.booking_terms_published'), 404);

        return view('pages.terms');
    }
}
