<?php

namespace Tests\Feature;

use App\Models\Lead;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** The two old forms (contact page and old home page) now save a lead and go to the thank-you page. */
class ContactSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Mail::fake();
    }

    public function test_old_contact_page_form_saves_a_lead(): void
    {
        $this->get('/contact')
            ->assertSee('name="consent"', false)
            ->assertSee('name="website"', false);

        $this->from('/contact')
            ->post(route('contact.submit'), [
                'name' => 'Avery Guest',
                'email' => 'avery@example.com',
                'message' => 'I would like to plan a trip.',
                'consent' => '1',
            ])
            ->assertRedirect(route('thank-you'));

        $this->assertSame('contact', Lead::sole()->type);
    }

    public function test_old_home_page_form_saves_a_lead(): void
    {
        $this->get('/')->assertSee('id="jc-consent"', false);

        $this->from('/')
            ->post(route('contact.submit'), [
                'name' => 'Avery Guest',
                'email' => 'avery@example.com',
                'message' => 'I would like to plan a trip.',
                'consent' => '1',
            ])
            ->assertRedirect(route('thank-you'));

        $this->assertSame(1, Lead::count());
    }

    public function test_old_form_without_consent_goes_back_with_the_error(): void
    {
        $this->from('/')
            ->post(route('contact.submit'), [
                'name' => 'Avery Guest',
                'email' => 'avery@example.com',
                'message' => 'Hello',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('consent');

        $this->get('/')->assertSee('Please agree to the privacy policy');
        $this->assertSame(0, Lead::count());
    }
}
