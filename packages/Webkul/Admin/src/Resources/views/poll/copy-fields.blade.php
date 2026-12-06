@php
    // [column, translation key, human label] — column is nullable, empty keeps the default.
    $pollCopyGroups = [
        'Vote form' => [
            ['submit_label', 'submit-vote', 'Submit button text'],
            ['newsletter_question', 'newsletter-question', 'Newsletter question'],
            ['newsletter_yes', 'newsletter-yes', 'Yes option label'],
            ['newsletter_yes_note', 'newsletter-yes-note', 'Yes option note'],
            ['newsletter_no', 'newsletter-no', 'No option label'],
            ['newsletter_subscribed_note', 'newsletter-subscribed', 'Already subscribed note'],
            ['newsletter_plug_title', 'newsletter-plug-title', 'Newsletter plug title'],
            ['newsletter_plug_subtitle', 'newsletter-plug-subtitle', 'Newsletter plug subtitle'],
        ],
        'Countdown & results' => [
            ['countdown_label', 'countdown-label', 'Countdown label'],
            ['poll_ended', 'poll-ended', 'Poll ended message'],
            ['vote_registered', 'vote-registered', 'Vote registered message'],
            ['already_voted', 'already-voted', 'Already voted message'],
        ],
        'Email verification' => [
            ['verify_intro', 'verify-intro', 'Verification intro'],
            ['divider_label', 'or', 'Divider label'],
            ['email_label', 'email-label', 'Email field label'],
            ['send_code_label', 'send-code', 'Send code button'],
            ['code_sent_to', 'code-sent-to', 'Code sent message'],
            ['code_sent', 'code-sent', 'Code sent confirmation'],
            ['code_already_sent', 'code-already-sent', 'Code already sent message'],
            ['code_invalid', 'code-invalid', 'Invalid code message'],
            ['email_verified', 'email-verified', 'Email verified message'],
            ['code_label', 'verification-code', 'Code field label'],
            ['verify_code_label', 'verify-code', 'Verify code button'],
            ['resend_code', 'resend-code', 'Resend code link'],
            ['verify_first', 'verify-first', 'Verify first message'],
            ['option_invalid', 'option-invalid', 'Invalid option message'],
            ['oauth_failed', 'oauth-failed', 'OAuth failed message'],
            ['oauth_no_email', 'oauth-no-email', 'No email shared message'],
        ],
    ];

    $emailCopyFields = [
        ['email_subject', 'verification-email.subject', 'Email subject'],
        ['email_intro', 'verification-email.intro', 'Email intro'],
        ['email_expires', 'verification-email.expires', 'Email expiry note'],
    ];

    $copyDefault = function ($column, $key) use ($poll) {
        $default = $poll?->copy($column) ?? trans('poll::app.shop.poll.'.$key);

        return is_array($default) ? '' : $default;
    };
@endphp

<!-- Storefront copy -->
<div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
        Storefront copy
    </p>

    <p class="mb-4 text-xs text-gray-500">
        Leave empty to use the default text. HTML is rendered where the page renders it.
    </p>

    @foreach ($pollCopyGroups as $heading => $fields)
        <p class="mb-2 mt-6 text-sm font-semibold uppercase tracking-wide text-gray-500">
            {{ $heading }}
        </p>

        @foreach ($fields as [$column, $key, $label])
            @include('admin::poll.copy-field', ['column' => $column, 'key' => $key, 'label' => $label])
        @endforeach
    @endforeach
</div>

<!-- Verification email copy -->
<div class="box-shadow mt-2 rounded bg-white p-4 dark:bg-gray-900">
    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
        Verification email copy
    </p>

    <p class="mb-4 text-xs text-gray-500">
        Sent to voters when they request a verification code.
    </p>

    @foreach ($emailCopyFields as [$column, $key, $label])
        @include('admin::poll.copy-field', ['column' => $column, 'key' => $key, 'label' => $label])
    @endforeach
</div>
