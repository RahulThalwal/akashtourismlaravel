<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The rebuilt homepage and the tour page (Phase 2). */
class HomeAndTourPagesTest extends TestCase
{
    use RefreshDatabase;

    private const UNCONFIRMED_CLAIMS = [
        'The car is yours all day.',
        'The price we quote is the price you pay.',
        'Message us on WhatsApp during the trip.',
        'You have the name, number and car details before you land.',
        'Your local guide meets you at the gate.',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function publish(string $slug): Tour
    {
        $tour = Tour::where('slug', $slug)->firstOrFail();
        $tour->update(['published_at' => now()->subDay()]);

        return $tour;
    }

    public function test_homepage_shows_the_design_sections_and_published_tours_only(): void
    {
        $this->publish('golden-triangle-tour');

        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Discover North India at Your Own Pace, with Journeys Made Just for You.')
            ->assertSee('<p>'.config('site.tagline').'</p>', false)
            ->assertSee('Popular private tours')
            ->assertSee('Start a quote')
            ->assertSee('Where do you want to go?')
            ->assertSee('Visiting India from abroad')
            ->assertSee('What one day looks like')
            ->assertSee('Before you book')
            ->assertSee('Tell us about your trip')
            ->assertSee('6 days')
            ->assertSee(route('tours.show', 'golden-triangle-tour'), false)
            ->assertDontSee('Taj Mahal day trip</a>', false)
            ->assertDontSee('aria-label="Breadcrumb"', false);

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_homepage_photos_are_webp_with_alt_text(): void
    {
        $this->get('/')
            ->assertSee('images/photos/hero-800.webp', false)
            ->assertSee('srcset=', false)
            ->assertSee('alt="The Taj Mahal in Agra rising from river mist at sunrise"', false)
            ->assertSee('alt="A woman looking at the Taj Mahal through a carved red archway"', false)
            ->assertDontSee('.jpg"', false);
    }

    public function test_unconfirmed_claims_and_the_dinner_line_are_hidden(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (self::UNCONFIRMED_CLAIMS as $claim) {
            $response->assertDontSee($claim);
        }

        $response->assertDontSee('dinner')
            ->assertSee('<h3 class="steps__title">Travel</h3>', false);
    }

    public function test_each_claim_appears_once_the_owner_confirms_it(): void
    {
        config(['site.claims' => array_fill_keys(array_keys(config('site.claims')), true)]);

        $response = $this->get('/')->assertOk();

        foreach (self::UNCONFIRMED_CLAIMS as $claim) {
            $response->assertSee($claim);
        }
    }

    public function test_the_enquiry_bar_carries_place_month_and_people_into_the_quote_form(): void
    {
        $this->publish('golden-triangle-tour');
        $month = now()->addMonths(2)->format('Y-m');

        // A plain GET form, so it works without JavaScript.
        $this->get('/')
            ->assertSee('method="get" action="'.route('quote.create').'" aria-label="Start a quote"', false)
            ->assertSee('name="people"', false);

        $this->get(route('quote.create', ['trip' => 'tour:golden-triangle-tour', 'travel_month' => $month, 'people' => '4']))
            ->assertOk()
            ->assertSee('<option value="tour:golden-triangle-tour" selected>', false)
            ->assertSee('<option value="'.$month.'" selected>', false)
            ->assertSee('value="4" id="lead-adults" name="adults"', false);
    }

    public function test_the_quote_page_ignores_values_that_are_not_on_its_lists(): void
    {
        $this->get(route('quote.create', ['trip' => '<script>', 'travel_month' => '1999-01', 'people' => '99']))
            ->assertOk()
            ->assertDontSee('<script>', false)
            ->assertDontSee('1999-01')
            ->assertDontSee('value="99"', false)
            ->assertSee('value="2" id="lead-adults" name="adults"', false);
    }

    public function test_no_photo_appears_twice_on_the_homepage(): void
    {
        Tour::query()->update(['published_at' => now()->subDay()]);

        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/\ssrc="[^"]*images\/photos\/([a-z-]+)-\d+\.webp"/', $html, $matches);

        $this->assertNotEmpty($matches[1]);
        $this->assertSame(array_unique($matches[1]), $matches[1]);
        // Every tour card on the homepage has a photo.
        $this->assertStringNotContainsString('tour-card--no-photo', $html);
    }

    public function test_homepage_without_published_tours_leaves_the_tour_parts_out(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Popular private tours')
            ->assertDontSee('href="#tours"', false);
    }

    public function test_golden_triangle_page_follows_the_tour_layout(): void
    {
        $this->publish('golden-triangle-tour');

        $response = $this->get(route('tours.show', 'golden-triangle-tour'))
            ->assertOk()
            ->assertSee('Golden Triangle tour</h1>', false)
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee('Delhi, Agra, Jaipur, Delhi')
            ->assertSee('6 days / 5 nights, private')
            ->assertSee('Price on request')
            ->assertSee('The Taj Mahal is closed on Fridays, so the plan is arranged around it.')
            ->assertSee('route-line--strip', false)
            ->assertSee('Day 6')
            ->assertSee('Drive to Delhi and fly home')
            ->assertSee('Overnight in Agra')
            ->assertSee('Not included')
            ->assertSee('Questions about this tour')
            ->assertSee('<option value="tour:golden-triangle-tour" selected>', false)
            ->assertSee(rawurlencode('Golden Triangle tour'), false)
            ->assertSee('class="tour-quote"', false)
            ->assertDontSee('id="prices-title"', false)
            ->assertDontSee('Other private tours');

        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));

        // Gallery and day photos: each photo once on the page.
        foreach (['jaipur', 'taj-day', 'taj-gate', 'hero'] as $photo) {
            $this->assertSame(1, substr_count($html, 'images/photos/'.$photo.'-480.webp'), $photo.' should appear once');
        }
    }

    public function test_confirmed_prices_show_in_a_table(): void
    {
        $this->publish('kashmir-tour-package');

        $this->get(route('tours.show', 'kashmir-tour-package'))
            ->assertOk()
            ->assertSee('From ₹28,900 per person')
            ->assertSee('id="prices-title"', false)
            ->assertSee('<table>', false);
    }

    public function test_an_unconfirmed_price_shows_price_on_request_everywhere(): void
    {
        $this->publish('himachal-tour-package');

        $this->get(route('tours.show', 'himachal-tour-package'))
            ->assertOk()
            ->assertSee('Price on request')
            ->assertDontSee('31,500')
            ->assertDontSee('id="prices-title"', false);

        $this->get('/')
            ->assertSee('Himachal')
            ->assertDontSee('31,500');
    }

    public function test_tour_cards_carry_one_short_factual_line(): void
    {
        $this->publish('golden-triangle-tour');

        $this->get('/')
            ->assertSee('Best for a first trip to India.')
            ->assertSee('The Taj Mahal at sunrise, Agra Fort, and the forts and bazaars of Jaipur.');
    }

    public function test_routes_with_four_or_more_stops_become_a_list_on_phones(): void
    {
        $this->publish('golden-triangle-tour');

        // Delhi, Agra, Jaipur, Delhi: four stops.
        $this->get(route('tours.show', 'golden-triangle-tour'))->assertSee('route-line--long', false);

        // Tour cards list each place once, in a line: no drive-time strip.
        $this->get('/')->assertSee('Delhi, Agra, Jaipur</p>', false)->assertDontSee('route-line--long', false);
    }

    public function test_draft_and_unknown_tours_return_404(): void
    {
        $this->get(route('tours.show', 'taj-mahal-day-trip-from-delhi'))->assertNotFound();
        $this->get('/tours/no-such-tour')->assertNotFound();

        Tour::where('slug', 'golden-triangle-tour')->update(['published_at' => now()->addDay()]);
        $this->get(route('tours.show', 'golden-triangle-tour'))->assertNotFound();
    }

    public function test_related_tours_and_extensions_appear_only_when_published(): void
    {
        $this->publish('golden-triangle-tour');
        $this->publish('golden-triangle-ranthambore');
        $this->publish('taj-mahal-day-trip-from-delhi');

        $this->get(route('tours.show', 'golden-triangle-tour'))
            ->assertSee('Other private tours')
            ->assertSee('class="tour-card__link" href="'.route('tours.show', 'taj-mahal-day-trip-from-delhi').'"', false)
            ->assertSee('<a href="'.route('tours.show', 'golden-triangle-ranthambore').'">', false)
            ->assertDontSee(route('tours.show', 'golden-triangle-varanasi'), false);
    }

    public function test_the_tour_menu_links_to_tour_pages(): void
    {
        $this->publish('golden-triangle-tour');

        $this->get(route('quote.create'))->assertSee('href="'.route('tours.show', 'golden-triangle-tour').'"', false);
    }
}
