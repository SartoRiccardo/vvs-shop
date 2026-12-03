@php
    // [column, default translation key] — column is nullable, empty keeps the default.
    // [column, translation key, human label]
    $storefrontCopyFields = [
        ['submit_label', 'submit-vote', 'Submit button text'],
        ['countdown_label', 'countdown-label', 'Countdown label'],
        ['poll_ended', 'poll-ended', 'Poll ended message'],
        ['vote_registered', 'vote-registered', 'Vote registered message'],
        ['already_voted', 'already-voted', 'Already voted message'],
        ['verify_first', 'verify-first', 'Verify first message'],
        ['option_invalid', 'option-invalid', 'Invalid option message'],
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
        ['oauth_failed', 'oauth-failed', 'OAuth failed message'],
        ['oauth_no_email', 'oauth-no-email', 'No email shared message'],

        // newsletter
        ['newsletter_question', 'newsletter-question', 'Newsletter question'],
        ['newsletter_yes', 'newsletter-yes', 'Yes option label'],
        ['newsletter_yes_note', 'newsletter-yes-note', 'Yes option note'],
        ['newsletter_no', 'newsletter-no', 'No option label'],
        ['newsletter_plug_title', 'newsletter-plug-title', 'Newsletter plug title'],
        ['newsletter_plug_subtitle', 'newsletter-plug-subtitle', 'Newsletter plug subtitle'],
        ['newsletter_subscribed_note', 'newsletter-subscribed', 'Already subscribed note'],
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
<div class="box-shadow mt-3.5 rounded bg-white p-4 dark:bg-gray-900">
    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
        Storefront copy
    </p>

    <p class="mb-4 text-xs text-gray-500">
        Leave empty to use the default text. HTML is rendered where the page renders it.
    </p>

    @foreach ($storefrontCopyFields as [$column, $key, $label])
        <x-admin::form.control-group>
            <x-admin::form.control-group.label>
                {{ $label }}
            </x-admin::form.control-group.label>

            <x-admin::form.control-group.control
                type="textarea"
                :rows="1"
                name="{{ $column }}"
                :value="old('{{ $column }}', $poll?->{$column})"
                :label="$column"
                :placeholder="$copyDefault($column, $key)"
            />

            <x-admin::form.control-group.error control-name="{{ $column }}" />
        </x-admin::form.control-group>
    @endforeach
</div>

<!-- Email copy -->
<div class="box-shadow mt-2 rounded bg-white p-4 dark:bg-gray-900">
    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
        Verification email copy
    </p>

    <p class="mb-4 text-xs text-gray-500">
        Sent to voters when they request a verification code.
    </p>

    @foreach ($emailCopyFields as [$column, $key, $label])
        <x-admin::form.control-group>
            <x-admin::form.control-group.label>
                {{ $label }}
            </x-admin::form.control-group.label>

            <x-admin::form.control-group.control
                type="textarea"
                :rows="1"
                name="{{ $column }}"
                :value="old('{{ $column }}', $poll?->{$column})"
                :label="$column"
                :placeholder="$copyDefault($column, $key)"
            />

            <x-admin::form.control-group.error control-name="{{ $column }}" />
        </x-admin::form.control-group>
    @endforeach
</div>
