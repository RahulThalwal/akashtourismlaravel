<?php

namespace Tests\Feature;

use App\Mail\LeadConfirmation;
use App\Mail\LeadReceived;
use App\Models\Lead;
use App\Models\Tour;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Tour::where('slug', 'golden-triangle-tour')->update(['published_at' => now()->subDay()]);
        config(['site.leads.mail_mode' => 'sync', 'site.leads.notify_email' => 'team@example.test']);
    }

    private function validQuote(array $overrides = []): array
    {
        return array_merge([
            'trip' => 'tour:golden-triangle-tour',
            'travel_month' => now()->addMonths(3)->format('Y-m'),
            'flexible_dates' => '1',
            'adults' => '2',
            'children' => '1',
            'hotel_level' => 'superior',
            'name' => 'Avery Guest',
            'email' => 'avery@example.com',
            'country' => 'United Kingdom',
            'phone' => '+44 7700 900123',
            'message' => 'We would like a slow pace.',
            'consent' => '1',
            'page_url' => route('quote.create'),
        ], $overrides);
    }

    public function test_quote_form_saves_the_lead_and_redirects_to_thank_you(): void
    {
        Mail::fake();

        $this->from(route('quote.create'))
            ->post(route('quote.store'), $this->validQuote())
            ->assertRedirect(route('thank-you'));

        $lead = Lead::sole();
        $this->assertSame('tour', $lead->type);
        $this->assertSame('new', $lead->status);
        $this->assertSame('golden-triangle-tour', $lead->tour->slug);
        $this->assertSame(2, $lead->adults);
        $this->assertSame(1, $lead->children);
        $this->assertTrue($lead->flexible_dates);
        $this->assertSame('superior', $lead->hotel_level);
        $this->assertSame(route('quote.create'), $lead->page_url);
        $this->assertNotNull($lead->consent_at);
    }

    public function test_a_destination_can_be_chosen_instead_of_a_tour(): void
    {
        Mail::fake();

        $this->post(route('quote.store'), $this->validQuote(['trip' => 'destination:agra']))
            ->assertRedirect(route('thank-you'));

        $this->assertSame('agra', Lead::sole()->destination->slug);
        $this->assertNull(Lead::sole()->tour_id);
    }

    public function test_contact_form_saves_a_contact_lead(): void
    {
        Mail::fake();

        $this->from(route('contact'))
            ->post(route('contact.submit'), [
                'name' => 'Avery Guest',
                'email' => 'avery@example.com',
                'message' => 'I would like to plan a trip.',
                'consent' => '1',
            ])
            ->assertRedirect(route('thank-you'));

        $this->assertSame('contact', Lead::sole()->type);
    }

    public function test_the_old_popup_gets_json(): void
    {
        Mail::fake();

        $this->postJson(route('contact.submit'), [
            'name' => 'Avery Guest',
            'email' => 'avery@example.com',
            'message' => 'Hello',
            'consent' => '1',
        ])->assertOk()->assertJson(['redirect' => route('thank-you')]);

        $this->assertSame(1, Lead::count());
    }

    public function test_invalid_input_shows_errors_beside_fields_and_keeps_typed_values(): void
    {
        $this->from(route('quote.create'))
            ->post(route('quote.store'), $this->validQuote(['name' => '', 'email' => 'not-an-email', 'consent' => null]))
            ->assertRedirect(route('quote.create'))
            ->assertSessionHasErrors(['name', 'email', 'consent'])
            ->assertSessionHasInput('email', 'not-an-email');

        $this->get(route('quote.create'))
            ->assertOk()
            ->assertSee('Please tell us your name.')
            ->assertSee('Please check your email address.', false)
            ->assertSee('value="not-an-email"', false)
            ->assertSee('id="lead-email-error"', false)
            ->assertSee('aria-describedby="lead-email-error"', false);

        $this->assertSame(0, Lead::count());
    }

    public function test_contact_form_needs_a_message(): void
    {
        $this->post(route('contact.submit'), ['name' => 'A', 'email' => 'a@example.com', 'consent' => '1'])
            ->assertSessionHasErrors('message');
    }

    public function test_a_draft_tour_cannot_be_chosen(): void
    {
        $this->post(route('quote.store'), $this->validQuote(['trip' => 'tour:rajasthan-private-tour']))
            ->assertSessionHasErrors('trip');

        $this->assertSame(0, Lead::count());
    }

    public function test_a_past_month_is_rejected(): void
    {
        $this->post(route('quote.store'), $this->validQuote(['travel_month' => now()->subMonth()->format('Y-m')]))
            ->assertSessionHasErrors('travel_month');
    }

    public function test_both_emails_are_sent_in_sync_mode(): void
    {
        Mail::fake();

        $this->post(route('quote.store'), $this->validQuote());

        Mail::assertSent(LeadReceived::class, fn ($mail) => $mail->hasTo('team@example.test') && $mail->hasReplyTo('avery@example.com'));
        Mail::assertSent(LeadConfirmation::class, fn ($mail) => $mail->hasTo('avery@example.com'));
    }

    public function test_both_emails_are_queued_in_queue_mode(): void
    {
        Mail::fake();
        config(['site.leads.mail_mode' => 'queue']);

        $this->post(route('quote.store'), $this->validQuote());

        Mail::assertQueued(LeadReceived::class);
        Mail::assertQueued(LeadConfirmation::class);
    }

    public function test_a_mail_failure_still_saves_the_lead_and_logs_no_personal_data(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Could not reach SMTP for avery@example.com'));
        Log::spy();

        $this->post(route('quote.store'), $this->validQuote())
            ->assertRedirect(route('thank-you'));

        $lead = Lead::sole();
        Log::shouldHaveReceived('error')->twice()->withArgs(function (string $message, array $context) use ($lead) {
            $logged = $message.json_encode($context);

            return $context['lead_id'] === $lead->id
                && $context['exception'] === \RuntimeException::class
                && ! str_contains($logged, 'avery')
                && ! str_contains($logged, 'Avery');
        });

        $this->get(route('thank-you'))->assertOk();
    }

    public function test_honeypot_submissions_are_not_saved(): void
    {
        Mail::fake();

        $this->post(route('quote.store'), $this->validQuote(['website' => 'https://spam.example']))
            ->assertRedirect(route('thank-you'));

        $this->assertSame(0, Lead::count());
        Mail::assertNothingSent();
    }

    public function test_enquiries_are_rate_limited(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $i) {
            $this->post(route('quote.store'), $this->validQuote(['email' => "guest{$i}@example.com"]))
                ->assertRedirect(route('thank-you'));
        }

        $this->from(route('quote.create'))
            ->post(route('quote.store'), $this->validQuote(['email' => 'guest6@example.com']))
            ->assertRedirect(route('quote.create'))
            ->assertSessionHasErrors('form');

        $this->assertSame(5, Lead::count());
    }

    public function test_forms_carry_the_csrf_token(): void
    {
        // Laravel skips the CSRF check while testing, so check the form and layout carry the token.
        $this->get(route('quote.create'))
            ->assertSee('name="_token"', false)
            ->assertSee('<meta name="csrf-token"', false);
    }

    public function test_campaign_tags_from_the_first_visit_are_stored(): void
    {
        Mail::fake();

        $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=spring&gclid=abc123')->assertOk();
        $this->post(route('quote.store'), $this->validQuote());

        $lead = Lead::sole();
        $this->assertSame('google', $lead->utm_source);
        $this->assertSame('cpc', $lead->utm_medium);
        $this->assertSame('spring', $lead->utm_campaign);
        $this->assertSame('abc123', $lead->gclid);
    }

    public function test_thank_you_names_the_tour_in_the_whatsapp_link_and_never_the_guest(): void
    {
        Mail::fake();

        $this->post(route('quote.store'), $this->validQuote())
            ->assertRedirect(route('thank-you'));

        $this->get(route('thank-you'))
            ->assertOk()
            ->assertSee('Golden Triangle tour')
            ->assertSee('https://wa.me/919459232875?text=', false)
            ->assertSee(rawurlencode('Golden Triangle tour'), false)
            ->assertDontSee('avery@example.com');
    }

    public function test_thank_you_suggests_other_full_tour_cards(): void
    {
        Mail::fake();
        $other = Tour::where('slug', 'himachal-tour-package')->firstOrFail();
        $other->update(['published_at' => now()->subDay()]);

        $this->post(route('quote.store'), $this->validQuote());

        $this->get(route('thank-you'))
            ->assertOk()
            ->assertSee('While you wait')
            ->assertSee('<span class="tour-card__badge">'.$other->days.' days</span>', false)
            ->assertSee('Price on request')
            ->assertDontSee('31,500')
            ->assertDontSee('class="tour-card__link" href="'.route('quote.create', ['tour' => 'golden-triangle-tour']).'"', false);
    }

    public function test_the_quote_page_preselects_a_tour_from_the_query_string(): void
    {
        $this->get(route('quote.create', ['tour' => 'golden-triangle-tour']))
            ->assertOk()
            ->assertSee('<option value="tour:golden-triangle-tour" selected>', false);
    }
}
