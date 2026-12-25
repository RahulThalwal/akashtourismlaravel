<?php

namespace Tests\Feature;

use App\Models\Tour;
use App\Support\Blog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Services, About, Contact, Privacy, Booking terms, the blog and the error pages (Phase 3B). */
class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_rebuilt_pages_use_the_new_layout_with_one_h1(): void
    {
        foreach (['/services', '/about', '/contact', '/privacy', '/blog', '/blog/delhi-food-trail'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, '<h1'), $url);
            $this->assertStringContainsString('class="site-header"', $html, $url);
            $this->assertStringNotContainsString('legacy', $html, $url);
            $this->assertStringNotContainsString('images.unsplash.com', $html, $url);
        }
    }

    public function test_header_and_footer_show_the_brand_logo(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, '<img src="'.asset('images/icon.png').'"'));
        $this->assertStringContainsString('class="site-header__logo"', $html);
        $this->assertStringContainsString('class="site-footer__name"', $html);
    }

    public function test_the_airport_page_redirects_to_tours(): void
    {
        $this->get('/airport-pickup-drop-service')->assertStatus(301)->assertRedirect('/tours');
    }

    public function test_booking_terms_stay_unpublished_until_switched_on(): void
    {
        $this->get('/booking-terms')->assertNotFound();
        $this->get('/')->assertDontSee('Booking terms');

        config(['site.booking_terms_published' => true]);

        $this->get('/booking-terms')->assertOk()->assertSee('Booking and cancellation terms');
        $this->get('/')->assertSee(route('booking-terms'), false);
    }

    public function test_contact_page_shows_the_form_and_contact_details(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('action="'.route('contact.submit').'"', false)
            ->assertSee(config('site.email'))
            ->assertSee(config('site.phone_display'));
    }

    public function test_about_hides_missing_facts_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/about')
            ->assertOk()
            ->assertDontSee('[CONFIRM')
            ->assertDontSee('Who you will talk to')
            ->assertDontSee('Our office');
    }

    public function test_every_blog_url_still_works_with_confirmed_photos_only(): void
    {
        foreach (Blog::all() as $post) {
            $response = $this->get('/blog/'.$post['slug'])->assertOk()->assertSee($post['title']);

            if ($post['photo']) {
                $this->assertNotNull(config('photos.'.$post['photo']), $post['slug']);
                $response->assertSee('images/photos/'.$post['photo'].'-', false);
            }
        }

        // Photos with no known owner or source are gone.
        $this->get('/blog/who-is-nirmal-purja-nimsdai')->assertDontSee('images/photos/', false);
        $this->assertNull(config('photos.blog-nirmal'));

        $this->get('/blog/no-such-post')->assertNotFound();
    }

    public function test_on_topic_posts_link_a_published_tour_and_their_destination(): void
    {
        Tour::where('slug', 'rajasthan-private-tour')->update(['published_at' => now()->subDay()]);

        $this->get('/blog/places-to-visit-in-rajasthan')
            ->assertSee('A private tour for this trip')
            ->assertSee('class="tour-card__link" href="'.route('tours.show', 'rajasthan-private-tour').'"', false)
            ->assertSee(route('destinations.show', 'rajasthan-tour'), false)
            ->assertSee('"@type":"BlogPosting"', false);

        // A draft tour is never linked.
        $this->get('/blog/himachal-cafe-trail')->assertDontSee('A private tour for this trip');
    }

    public function test_a_post_never_repeats_its_photo_in_the_tour_card(): void
    {
        Tour::where('slug', 'kashmir-tour-package')->update(['published_at' => now()->subDay()]);

        $html = $this->get('/blog/kashmir-slow-travel')->assertSee('A private tour for this trip')->getContent();

        $this->assertSame(1, preg_match_all('#src="[^"]*images/photos/dal-lake-\d+\.webp"#', $html));
    }

    public function test_404_page_is_branded_with_links_and_popular_tours(): void
    {
        Tour::query()->update(['published_at' => now()->subDay()]);

        $this->get('/tours/no-such-tour')
            ->assertNotFound()
            ->assertSee('We could not find that page')
            ->assertSee(route('contact'), false)
            ->assertSee('Popular private tours');
    }

    public function test_500_page_renders_without_the_database(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('Something went wrong on our side', $html);
        $this->assertStringContainsString(config('site.email'), $html);
    }

    public function test_no_old_brand_or_placeholder_details_remain(): void
    {
        $files = array_merge(
            glob(resource_path('views/**/*.blade.php')) ?: [],
            glob(resource_path('views/*/*/*.blade.php')) ?: [],
            glob(resource_path('content/*.php')) ?: [],
            glob(config_path('*.php')) ?: [],
            glob(database_path('seeders/*.php')) ?: [],
            [public_path('llms.txt')],
        );

        foreach ($files as $file) {
            $text = file_get_contents($file);
            foreach (['Akash Tourism', 'wanderly', 'akashtourism.in', '9876543210', 'airport-pickup-drop-service', 'meet you at arrivals', 'meets you at the airport', 'Airport pickup'] as $banned) {
                $this->assertStringNotContainsStringIgnoringCase($banned, $text, "$banned in $file");
            }
        }
    }

    public function test_privacy_states_no_retention_period_until_confirmed(): void
    {
        $this->app['env'] = 'production';

        $this->get('/privacy')->assertOk()->assertDontSee('How long we keep it')->assertDontSee('[CONFIRM');
    }
}
