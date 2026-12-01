@php
    // [column, default translation key] — column is nullable, empty keeps the default.
    $pollCopyFields = [
        ['submit_label', 'submit-vote'],
        ['newsletter_question', 'newsletter-question'],
        ['newsletter_yes', 'newsletter-yes'],
        ['newsletter_yes_note', 'newsletter-yes-note'],
        ['newsletter_no', 'newsletter-no'],
        ['newsletter_plug_title', 'newsletter-plug-title'],
        ['newsletter_plug_subtitle', 'newsletter-plug-subtitle'],
        ['newsletter_subscribed_note', 'newsletter-subscribed'],
        ['vote_registered', 'vote-registered'],
        ['already_voted', 'already-voted'],
        ['verify_first', 'verify-first'],
        ['option_invalid', 'option-invalid'],
        ['verify_intro', 'verify-intro'],
        ['divider_label', 'or'],
        ['email_label', 'email-label'],
        ['send_code_label', 'send-code'],
        ['code_sent_to', 'code-sent-to'],
        ['code_sent', 'code-sent'],
        ['code_already_sent', 'code-already-sent'],
        ['code_invalid', 'code-invalid'],
        ['email_verified', 'email-verified'],
        ['code_label', 'verification-code'],
        ['verify_code_label', 'verify-code'],
        ['resend_code', 'resend-code'],
        ['oauth_failed', 'oauth-failed'],
        ['oauth_no_email', 'oauth-no-email'],
        ['email_subject', 'verification-email.subject'],
        ['email_intro', 'verification-email.intro'],
        ['email_expires', 'verification-email.expires'],
    ];

    $pollCopyDefault = function ($column, $key) use ($poll) {
        $default = $poll?->copy($column) ?? trans('poll::app.shop.poll.'.$key);

        return is_array($default) ? '' : $default;
    };
@endphp

<!-- Copy -->
<div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
        Poll copy
    </p>

    <p class="mb-4 text-xs text-gray-500">
        Leave empty to use the default text. HTML is rendered where the page renders it.
    </p>

    @foreach ($pollCopyFields as [$column, $key])
        <x-admin::form.control-group>
            <x-admin::form.control-group.label>
                {{ $column }}
            </x-admin::form.control-group.label>

            <x-admin::form.control-group.control
                type="textarea"
                :rows="1"
                name="{{ $column }}"
                :value="old('{{ $column }}', $poll?->{$column})"
                :label="$column"
                :placeholder="$pollCopyDefault($column, $key)"
            />

            <x-admin::form.control-group.error control-name="{{ $column }}" />
        </x-admin::form.control-group>
    @endforeach
</div>
