@component('shop::emails.layout')
    <div style="margin-bottom: 34px;">
        <p style="font-size: 16px; color: #384860; line-height: 24px;">
            @lang('poll::app.shop.poll.verification-email.intro', ['question' => $question])
        </p>

        <p style="font-size: 32px; font-weight: 700; letter-spacing: 6px; color: #121A26; margin: 30px 0;">
            {{ $code }}
        </p>

        <p style="font-size: 14px; color: #777E90; line-height: 22px;">
            @lang('poll::app.shop.poll.verification-email.expires')
        </p>
    </div>
@endcomponent
