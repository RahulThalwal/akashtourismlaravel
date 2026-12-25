<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The guest's confirmation, with a copy of what they sent. */
class LeadConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('site.email'), config('site.name'))],
            subject: 'We have your enquiry - '.config('site.name'),
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.lead-confirmation');
    }
}
