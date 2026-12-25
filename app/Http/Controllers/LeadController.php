<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use App\Models\Tour;
use App\Support\LeadNotifier;
use App\Support\LeadOptions;
use App\Support\WhatsApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    /**
     * The "Get a quote" page. ?tour=slug or ?destination=slug preselects the trip.
     * The homepage enquiry bar sends ?trip=tour:slug&travel_month=Y-m&people=2: values that
     * are not on the form's own lists are ignored, so nothing from the URL is echoed back.
     */
    public function create(Request $request): View
    {
        $selected = match (true) {
            LeadOptions::trip($request->query('trip')) !== null => $request->query('trip'),
            is_string($request->query('tour')) => 'tour:'.$request->query('tour'),
            is_string($request->query('destination')) => 'destination:'.$request->query('destination'),
            default => null,
        };

        return view('pages.quote', [
            'selectedTrip' => $selected,
            'selectedMonth' => LeadOptions::month($request->query('travel_month')),
            'selectedPeople' => LeadOptions::peopleCount($request->query('people')),
        ]);
    }

    public function store(StoreLeadRequest $request, LeadNotifier $notifier): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $attribution = $request->session()->get('attribution', []);

        // Save first. Email comes after and can never lose the lead.
        $lead = Lead::create([
            'type' => $request->leadType(),
            'tour_id' => $request->selectedTour()?->id,
            'destination_id' => $request->selectedDestination()?->id,
            'travel_month' => $data['travel_month'] ?? null,
            'travel_date' => $data['travel_date'] ?? null,
            'flexible_dates' => $data['flexible_dates'],
            'adults' => $data['adults'] ?? null,
            'children' => $data['children'] ?? null,
            'hotel_level' => $data['hotel_level'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'country' => $data['country'] ?? null,
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'page_url' => $this->pageUrl($data['page_url'] ?? null, $request),
            'referrer' => $attribution['referrer'] ?? null,
            'utm_source' => $attribution['utm_source'] ?? null,
            'utm_medium' => $attribution['utm_medium'] ?? null,
            'utm_campaign' => $attribution['utm_campaign'] ?? null,
            'utm_term' => $attribution['utm_term'] ?? null,
            'utm_content' => $attribution['utm_content'] ?? null,
            'gclid' => $attribution['gclid'] ?? null,
            'consent_at' => now(),
        ]);

        $notifier->send($lead);

        // Only the id goes in the session, so the thank-you page can name the trip.
        $request->session()->flash('lead_id', $lead->id);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Thank you. Your enquiry has been sent.',
                'redirect' => route('thank-you'),
            ]);
        }

        return redirect()->route('thank-you');
    }

    public function thankYou(Request $request): View
    {
        $lead = Lead::with(['tour', 'destination'])->find($request->session()->get('lead_id'));
        $about = $lead?->subjectName();

        return view('pages.thank-you', [
            'about' => $about,
            // Two other published tours, not the one just asked about.
            'moreTours' => Tour::published()->ordered()->with('prices')
                ->when($lead?->tour_id, fn ($query, $id) => $query->whereKeyNot($id))
                ->take(2)->get(),
            'whatsappUrl' => WhatsApp::link(message: $about
                ? "Hello, I have just sent an enquiry about the {$about}."
                : 'Hello, I have just sent an enquiry on your website.'),
        ]);
    }

    /** The page the form was sent from, on this site only, without its query string. */
    private function pageUrl(?string $submitted, Request $request): ?string
    {
        $url = $submitted ?: $request->headers->get('referer');

        if (! $url || parse_url($url, PHP_URL_HOST) !== $request->getHost()) {
            return null;
        }

        return mb_substr(strtok($url, '?#'), 0, 500);
    }
}
