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
    public function __construct(public int $code, public Poll $poll, public string $email) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address($this->email),
            ],
            subject: $this->poll->copy('email_subject'),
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
                'intro' => str_replace(':question', $this->poll->question, $this->poll->copy('email_intro')),
                'expires' => $this->poll->copy('email_expires'),
            ],
        );
    }
}
