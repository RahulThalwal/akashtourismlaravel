<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The team's copy of a new enquiry. Replying goes straight to the guest. */
class LeadReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }

    public function envelope(): Envelope
    {
        $about = $this->lead->subjectName();

        return new Envelope(
            replyTo: [new Address($this->lead->email, $this->lead->name)],
            subject: 'New enquiry'.($about ? ': '.$about : '').' (#'.$this->lead->id.')',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.lead-received');
    }
}
