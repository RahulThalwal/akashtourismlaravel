<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Tour;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The tours list, every tour page and the destination pages (Phase 3A). */
class ToursAndDestinationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /** A tour card's link, which, unlike the menu links, appears only in the results. */
    private function card(string $slug): string
    {
        return 'class="tour-card__link" href="'.route('tours.show', $slug).'"';
    }

    private function publishAll(): void
    {
        Tour::query()->update(['published_at' => now()->subDay()]);
    }

    public function test_seeded_tours_are_drafts(): void
    {
        $this->assertSame(0, Tour::published()->count());
        $this->get('/tours')->assertOk()->assertSee('No tours');
    }

    public function test_tours_list_shows_every_published_tour(): void
    {
        $this->publishAll();

        $response = $this->get('/tours')
            ->assertOk()
            ->assertSee('7 tours')
            ->assertSee('Not sure which tour? Tell us your dates')
            ->assertDontSee('Clear filters');

        foreach (Tour::all() as $tour) {
            $response->assertSee($tour->url(), false);
        }
    }

    public function test_tours_list_filters_by_length_region_and_interest(): void
    {
        $this->publishAll();

        $this->get('/tours?length=week')
            ->assertOk()
            ->assertSee('4 tours of 7')
            ->assertSee('Clear filters')
            ->assertSee($this->card('himachal-tour-package'), false)
            ->assertDontSee($this->card('rajasthan-private-tour'), false);

        $this->get('/tours?region=himalaya')
            ->assertSee('2 tours of 7')
            ->assertSee($this->card('kashmir-tour-package'), false);

        $this->get('/tours?interest=wildlife')
            ->assertSee('1 tour of 7')
            ->assertSee($this->card('golden-triangle-ranthambore'), false);
    }

    public function test_tours_list_shows_an_empty_state_and_ignores_unknown_filters(): void
    {
        $this->publishAll();

        $this->get('/tours?length=long&region=himalaya')
            ->assertOk()
            ->assertSee('No tours of 7')
            ->assertSee('No tour matches all of these choices');

        $this->get('/tours?length=<script>&region[]=x')
            ->assertOk()
            ->assertSee('7 tours')
            ->assertDontSee('<script>', false);
    }

    public function test_every_published_tour_has_a_page(): void
    {
        $this->publishAll();

        foreach (Tour::all() as $tour) {
            $this->get($tour->url())->assertOk()->assertSee($tour->name);
        }
    }

    public function test_tour_page_shows_notes_and_links_its_destinations(): void
    {
        $this->publishAll();

        $this->get(route('tours.show', 'golden-triangle-tour'))
            ->assertSee('Good to know')
            ->assertSee('Places on this trip')
            ->assertSee(route('destinations.show', 'agra'), false)
            ->assertSee('class="text-link" href="'.route('tours.show', 'golden-triangle-varanasi').'"', false);

        // Extensions belong to the Golden Triangle only.
        $this->get(route('tours.show', 'himachal-tour-package'))
            ->assertDontSee('class="text-link" href="'.route('tours.show', 'golden-triangle-varanasi').'"', false);
    }

    public function test_new_itineraries(): void
    {
        $this->publishAll();

        $himachal = Tour::where('slug', 'himachal-tour-package')->first();
        $this->assertSame(6, $himachal->days);
        $this->assertSame(5, $himachal->nights);
        $this->assertCount(6, $himachal->itinerary);
        $this->assertNull($himachal->fromPrice());
        $this->get($himachal->url())->assertSee('Price on request')->assertDontSee('31,500');

        $rajasthan = Tour::where('slug', 'rajasthan-private-tour')->first();
        $this->assertSame('Jaipur', $rajasthan->start_city);
        $this->assertSame('Udaipur', $rajasthan->end_city);
        $this->assertCount(10, $rajasthan->itinerary);

        $this->assertCount(8, Tour::where('slug', 'golden-triangle-varanasi')->first()->itinerary);

        $this->get(route('tours.show', 'taj-mahal-day-trip-from-delhi'))->assertSee('8 hours in the car');
        $this->get(route('tours.show', 'golden-triangle-ranthambore'))->assertSee('October to June');
        $this->get(route('tours.show', 'kashmir-tour-package'))->assertSee('travel advice');
    }

    public function test_no_guide_claims_while_unconfirmed(): void
    {
        $this->publishAll();

        $this->get('/')->assertDontSee('hotels and guides');
        $this->get(route('tours.show', 'golden-triangle-varanasi'))->assertDontSee('guide');
    }

    public function test_seeder_refreshes_draft_tours_and_leaves_approved_tours_alone(): void
    {
        $draft = Tour::where('slug', 'himachal-tour-package')->first();
        $draft->update(['summary' => 'Edited draft']);

        $approved = Tour::where('slug', 'kashmir-tour-package')->first();
        $approved->update(['summary' => 'Owner text', 'itinerary_is_draft' => false, 'published_at' => now()->subDay()]);

        $this->seed(TourSeeder::class);

        $this->assertNotSame('Edited draft', $draft->fresh()->summary);
        $this->assertSame('Owner text', $approved->fresh()->summary);
        $this->assertNotNull($approved->fresh()->published_at);
        $this->assertNull($draft->fresh()->published_at);
    }

    public function test_destination_pages_keep_their_urls_and_list_matching_published_tours(): void
    {
        Tour::where('slug', 'golden-triangle-tour')->update(['published_at' => now()->subDay()]);

        $this->get('/agra')
            ->assertOk()
            ->assertSee('What to see')
            ->assertSee('Questions about Agra')
            ->assertSee($this->card('golden-triangle-tour'), false)
            ->assertDontSee($this->card('taj-mahal-day-trip-from-delhi'), false);

        $this->get('/jammu-kashmir')
            ->assertOk()
            ->assertSee('We plan trips here on request');

        foreach (['/delhi', '/rajasthan-tour', '/himachal-pradesh'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->assertSame(url('/rajasthan-tour'), route('destinations.rajasthan'));
        $this->assertSame(url('/delhi'), route('destinations.delhi'));
        $this->assertSame(url('/jammu-kashmir'), route('destinations.jammu-kashmir'));
        $this->assertSame(url('/himachal-pradesh'), route('destinations.himachal-pradesh'));
        $this->get('/not-a-destination')->assertNotFound();
    }

    public function test_destination_page_never_shows_a_photo_twice(): void
    {
        $this->publishAll();
        Destination::where('slug', 'agra')->update(['hero_image' => 'taj-day']);

        $html = $this->get('/agra')->assertOk()->getContent();

        foreach (array_keys(config('photos')) as $key) {
            $this->assertLessThanOrEqual(1, substr_count($html, 'images/photos/'.$key.'-480.webp'), $key);
        }
    }

    public function test_no_page_repeats_a_photo_or_shows_an_empty_photo_box(): void
    {
        $this->publishAll();

        $urls = ['/', '/tours', '/delhi', '/agra', '/rajasthan-tour', '/himachal-pradesh', '/jammu-kashmir'];
        foreach (Tour::all() as $tour) {
            $urls[] = $tour->url();
        }

        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('#src="[^"]*images/photos/([a-z-]+)-\d+\.webp"#', $html, $matches);

            foreach (array_count_values($matches[1]) as $key => $count) {
                $this->assertSame(1, $count, "$key appears $count times on $url");
            }
            $this->assertStringNotContainsString('role="presentation"', $html, $url);
        }
    }
}
