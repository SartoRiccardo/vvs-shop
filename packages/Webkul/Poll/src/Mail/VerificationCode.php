<?php

namespace Webkul\Poll\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Poll\Models\Poll;
use Webkul\Shop\Mail\Mailable;

class VerificationCode extends Mailable
{
    /**
     * Create a mailable instance.
     */
    public function __construct(public int $code, public Poll $poll) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address(request()->input('email')),
            ],
            subject: trans('poll::app.shop.poll.verification-email.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'poll::mail.verification-code',
            with: [
                'code' => $this->code,
                'question' => $this->poll->question,
            ],
        );
    }
}
