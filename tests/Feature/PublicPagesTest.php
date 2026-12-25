<?php

namespace Tests\Feature;

use App\Models\Tour;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public static function publicUrls(): array
    {
        return [
            'home' => ['/'],
            'services' => ['/services'],
            'about' => ['/about'],
            'contact' => ['/contact'],
            'privacy' => ['/privacy'],
            'blog' => ['/blog'],
            'blog post' => ['/blog/agra-beyond-taj'],
            'restored delhi food trail post' => ['/blog/delhi-food-trail'],
            'delhi' => ['/delhi'],
            'agra' => ['/agra'],
            'rajasthan' => ['/rajasthan-tour'],
            'himachal' => ['/himachal-pradesh'],
            'kashmir' => ['/jammu-kashmir'],
            'every other blog post' => ['/blog/places-to-visit-in-rajasthan'],
            'nirmal purja post' => ['/blog/who-is-nirmal-purja-nimsdai'],
            'islands post' => ['/blog/skip-the-maldives-5-hidden-island-alternatives'],
            'kashmir post' => ['/blog/kashmir-slow-travel'],
            'himachal post' => ['/blog/himachal-cafe-trail'],
            'tours' => ['/tours'],
            'get a quote' => ['/get-a-quote'],
            'thank you' => ['/thank-you'],
        ];
    }

    #[DataProvider('publicUrls')]
    public function test_public_url_returns_200(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_component_preview_renders_every_shared_component(): void
    {
        $this->get(route('preview.components'))
            ->assertOk()
            ->assertSee('class="tour-card', false)
            ->assertSee('From ₹28,900 per person')
            ->assertSee('Price on request')
            ->assertSee('class="faq__item" open', false)
            ->assertSee('route-line--strip', false)
            ->assertSee('class="mobile-bar"', false);

        $this->get(route('preview.components', ['state' => 'errors']))
            ->assertOk()
            ->assertSee('Please check 3 things')
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_unknown_pages_return_404(): void
    {
        $this->get('/no-such-place')->assertNotFound();
    }

    public function test_sitemap_contains_current_pages_and_only_published_records(): void
    {
        Tour::where('slug', 'golden-triangle-tour')->update(['published_at' => now()->subDay()]);

        $xml = $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->getContent();

        $this->assertNotFalse(simplexml_load_string($xml));
        $this->assertStringContainsString('<loc>'.route('home').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('tours.index').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('destinations.show', 'delhi').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('blog.show', 'delhi-food-trail').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('tours.show', 'golden-triangle-tour').'</loc>', $xml);
        $this->assertStringNotContainsString('/airport-pickup-drop-service', $xml);
        $this->assertStringNotContainsString('/tours/taj-mahal-day-trip-from-delhi', $xml);
        $this->assertStringNotContainsString('/booking-terms', $xml);
    }

    public function test_new_layout_has_one_h1_a_skip_link_and_a_breadcrumb(): void
    {
        $html = $this->get(route('quote.create'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('class="skip-link" href="#main"', $html);
        $this->assertStringContainsString('aria-label="Breadcrumb"', $html);
        $this->assertStringContainsString('<main id="main"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
    }

    public function test_menus_list_published_records_only(): void
    {
        $this->get(route('quote.create'))
            ->assertSee('Jammu &amp; Kashmir', false)
            ->assertDontSee('Golden Triangle with Ranthambore');

        Tour::where('slug', 'golden-triangle-ranthambore')->update(['published_at' => now()->subMinute()]);

        $this->get(route('quote.create'))->assertSee('Golden Triangle with Ranthambore');
    }

    public function test_a_tour_published_in_the_future_stays_hidden(): void
    {
        Tour::where('slug', 'golden-triangle-ranthambore')->update(['published_at' => now()->addDay()]);

        $this->get(route('quote.create'))->assertDontSee('Golden Triangle with Ranthambore');
    }

    public function test_contact_details_come_from_config(): void
    {
        config(['site.phone' => '+911111111111', 'site.phone_display' => '+91 11111 11111', 'site.whatsapp' => '911111111111', 'site.email' => 'hello@example.test']);

        $this->get(route('quote.create'))
            ->assertSee('tel:+911111111111', false)
            ->assertSee('hello@example.test')
            ->assertDontSee('9459232875');
    }

    public function test_homepage_shows_our_own_faqs_not_goa_or_kerala(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Do I need a visa for India?')
            ->assertDontSee('Goa')
            ->assertDontSee('Kerala')
            ->assertDontSee('Andaman');
    }

    public function test_unconfirmed_text_never_appears_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')->assertOk()->assertDontSee('[CONFIRM', false)->assertDontSee('How do I pay');
        $this->get(route('thank-you'))->assertOk()->assertDontSee('[CONFIRM', false);
        $this->get(route('quote.create'))->assertOk()->assertDontSee('[CONFIRM', false);
    }

    public function test_unconfirmed_text_is_marked_on_local_previews(): void
    {
        $this->get(route('thank-you'))->assertSee('[CONFIRM: reply time', false);
    }

    public function test_no_old_wrong_contact_details_remain_in_views(): void
    {
        $views = collect(\Illuminate\Support\Facades\File::allFiles(resource_path('views')))
            ->map(fn ($file) => $file->getContents())
            ->implode("\n");

        $this->assertStringNotContainsString('wanderly', $views);
        $this->assertStringNotContainsString('akashtourism.in', $views);
        $this->assertStringNotContainsString('9876543210', $views);
    }
}
