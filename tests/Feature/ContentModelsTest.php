<?php

namespace Tests\Feature;

use App\Mail\LeadConfirmation;
use App\Mail\LeadReceived;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Tour;
use App\Models\TourPrice;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(7, Tour::count());
        $this->assertSame(0, Tour::published()->count(), 'Tours start as drafts.');
        // 12 homepage and tour questions, plus two for each of the five destinations.
        $this->assertSame(22, Faq::count());
        $this->assertSame(2, TourPrice::count());
    }

    public function test_only_old_prices_with_matching_length_are_carried_over(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('₹28,900', Tour::where('slug', 'kashmir-tour-package')->first()->fromPrice()->formatted());
        // Himachal's old price is kept but held back until the owner confirms the route.
        $himachal = Tour::where('slug', 'himachal-tour-package')->first();
        $this->assertNull($himachal->fromPrice());
        $this->assertTrue($himachal->prices()->sole()->needs_confirmation);
        $this->assertSame(31500, $himachal->prices()->sole()->price_per_person);
        $this->assertNull(Tour::where('slug', 'golden-triangle-tour')->first()->fromPrice());
        $this->assertNull(Tour::where('slug', 'rajasthan-private-tour')->first()->fromPrice());
        $this->assertSame('INR', TourPrice::first()->currency);
    }

    public function test_tour_formats(): void
    {
        $this->assertSame('6 days / 5 nights', (new Tour(['days' => 6, 'nights' => 5]))->durationLabel());
        $this->assertSame('1 day', (new Tour(['days' => 1, 'nights' => 0]))->durationLabel());
        $this->assertSame('12,34,567', TourPrice::indianGrouping(1234567));
        $this->assertSame('28,900', TourPrice::indianGrouping(28900));
        $this->assertSame('950', TourPrice::indianGrouping(950));
    }

    public function test_every_tour_with_agra_carries_the_friday_note(): void
    {
        $this->seed(DatabaseSeeder::class);

        Tour::with('itinerary')->get()->filter->visitsAgra()->each(function (Tour $tour) {
            $this->assertTrue(
                $tour->itinerary->contains(fn ($day) => str_contains($day->description, 'closed on Fridays'))
                    || collect($tour->notes)->contains(fn ($note) => str_contains($note, 'Friday')),
                "{$tour->slug} should mention that the Taj Mahal is closed on Fridays."
            );
        });
    }

    public function test_unconfirmed_faqs_are_hidden_in_production(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Faq::visible()->where('needs_confirmation', true)->exists());

        $this->app['env'] = 'production';

        $this->assertFalse(Faq::visible()->where('needs_confirmation', true)->exists());
        $this->assertTrue(Faq::visible()->exists());
    }

    public function test_emails_show_the_brand_and_a_copy_of_the_answers(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lead = Lead::create([
            'type' => 'tour', 'name' => 'Avery Guest', 'email' => 'avery@example.com',
            'tour_id' => Tour::where('slug', 'golden-triangle-tour')->value('id'),
            'travel_month' => '2027-03', 'adults' => 2, 'hotel_level' => 'superior', 'message' => 'Slow pace please.',
        ]);

        $guest = (new LeadConfirmation($lead))->render();
        $this->assertStringContainsString('Akash Journey', $guest);
        $this->assertStringContainsString('Golden Triangle tour', $guest);
        $this->assertStringContainsString('March 2027', $guest);
        $this->assertStringContainsString('4-star', $guest);
        $this->assertStringContainsString('Slow pace please.', $guest);
        $this->assertStringNotContainsString('Laravel', $guest);

        $team = (new LeadReceived($lead))->render();
        $this->assertStringContainsString('avery@example.com', $team);
    }
}
