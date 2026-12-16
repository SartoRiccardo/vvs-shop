<?php

namespace Webkul\Marketing\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Marketing\Contracts\Campaign;

class NewsletterMail extends Mailable
{
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        public string $email,
        public Campaign $campaign
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address($this->email),
            ],
            subject: $this->campaign->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            htmlString: $this->parsedContent(),
        );
    }

    /**
     * Template tokens, replaced per recipient:
     *
     *   {{subscribers.name|Default}}  — subscriber/customer name or fallback
     *   {{verify_link:/poll/slug}}    — signed magic link that verifies the
     *                                   recipient's email on click (30 days)
     *   {{unsubscribe}}               — one-click unsubscribe link
     */
    protected function parsedContent(): string
    {
        $content = $this->campaign->email_template->content;

        $content = preg_replace_callback(
            '/{{\s*subscribers\.name\|([^}]*)}}/',
            function ($matches) {
                return $this->subscriberName() ?: trim($matches[1]);
            },
            $content
        );

        $content = str_replace('{{unsubscribe}}', $this->unsubscribeUrl(), $content);

        $content = preg_replace_callback(
            '/{{\s*verify_link:([^}]*)}}/',
            function ($matches) {
                $slug = basename(trim(parse_url($matches[1], PHP_URL_PATH) ?? ''));

                return \URL::temporarySignedRoute(
                    'shop.poll.email_login',
                    now()->addDays(30),
                    ['slug' => $slug, 'email' => $this->email]
                );
            },
            $content
        );

        return $content;
    }

    /**
     * The recipient's display name, if we know one.
     */
    protected function subscriberName(): string
    {
        $subscriber = \Webkul\Core\Models\SubscribersList::where('email', $this->email)->first();

        return (string) $subscriber?->customer?->name;
    }

    /**
     * One-click unsubscribe (Bagisto's token route). Empty when the
     * subscriber row is missing — nothing to unsubscribe from.
     */
    protected function unsubscribeUrl(): string
    {
        $token = \Webkul\Core\Models\SubscribersList::where('email', $this->email)->value('token');

        return $token ? \URL::route('shop.subscription.destroy', $token) : '';
    }
}
