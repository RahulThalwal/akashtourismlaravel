<?php

namespace App\Support;

use App\Mail\LeadConfirmation;
use App\Mail\LeadReceived;
use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends the two emails for a lead that is already saved.
 *
 * config('site.leads.mail_mode'):
 *   "sync"  sends during the request. No queue worker needed.
 *   "queue" pushes both emails onto the queue. Needs a worker or a cron job.
 *
 * A failure is logged with the lead id and the error type only (never the guest's
 * details) and never reaches the visitor.
 */
class LeadNotifier
{
    public function send(Lead $lead): void
    {
        $this->deliver($lead, config('site.leads.notify_email'), new LeadReceived($lead), 'team');
        $this->deliver($lead, $lead->email, new LeadConfirmation($lead), 'guest');
    }

    private function deliver(Lead $lead, string $to, Mailable $mail, string $recipient): void
    {
        try {
            $pending = Mail::to($to);

            config('site.leads.mail_mode') === 'queue' ? $pending->queue($mail) : $pending->send($mail);
        } catch (Throwable $exception) {
            Log::error('Enquiry email could not be sent.', [
                'lead_id' => $lead->id,
                'recipient' => $recipient,
                'exception' => get_class($exception),
            ]);
        }
    }
}
