<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'To vote, please verify your email first. Choose a method below:',
            'or' => 'or',
            'email-label' => 'Your email',
            'send-code' => 'Send verification code',
            'verification-code' => 'Verification code',
            'verify-code' => 'Verify code',
            'resend-code' => 'Resend code',
            'code-sent-to' => 'We sent a 6-digit code to :email. Enter it below to verify your email.',
            'voting-as' => 'Voting as',
            'not-you' => 'Not you?',
            'newsletter-checkbox' => 'Add me to the newsletter list',
            'countdown-label' => 'Poll ends in',

            'poll-ended' => 'This poll has ended. Here are the results!',
            'winner' => 'Winner',

            'countdown' => [
                'days' => 'Days',
                'hours' => 'Hours',
                'minutes' => 'Minutes',
                'seconds' => 'Seconds',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Would you like to be notified of who wins?',
            'newsletter-yes' => 'Yes, subscribe me to the newsletter!',
            'newsletter-yes-note' => 'If you subscribe to the newsletter, your vote in future polls will <strong>count twice as much</strong>!',
            'newsletter-no' => 'No...',
            'newsletter-subscribed' => 'Since you are subscribed to the newsletter, your vote <strong>counts twice as much</strong>!',
            'submit-vote' => 'Submit vote',

            'code-sent' => 'Verification code sent! Check your inbox.',
            'code-already-sent' => 'A verification code was already sent. Please check your inbox.',
            'code-invalid' => 'Invalid or expired verification code.',
            'email-verified' => 'Email verified!',
            'verify-first' => 'Please verify your email before voting.',
            'already-voted' => 'You have already voted in this poll.',
            'option-invalid' => 'Please select a valid option.',
            'vote-registered' => 'Your vote has been registered. Thanks!',
            'oauth-failed' => 'Authentication failed. Please try again.',
            'oauth-no-email' => 'The provider did not share your email address.',

            'verification-email' => [
                'subject' => 'Your verification code',
                'intro' => 'You are voting in the poll ":question". Use the code below to verify your email:',
                'expires' => 'This code expires in 15 minutes. If you did not request it, you can ignore this email.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Polls',
        ],

        'menu' => [
            'polls' => 'Polls',
        ],

        'polls' => [
            'index' => [
                'title' => 'Polls',
                'create-btn' => 'Create Poll',
            ],

            'create' => [
                'title' => 'Create Poll',
            ],

            'edit' => [
                'title' => 'Edit Poll',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Question',
                'slug' => 'URL Slug',
                'status' => 'Status',
                'votes' => 'Votes',
            ],

            'save-btn' => 'Save',
            'general' => 'General',
            'question' => 'Question',
            'description' => 'Description (HTML allowed)',
            'slug' => 'URL Slug',
            'status' => 'Status',
            'ends-at' => 'End date',
            'hide-from-seo' => 'Hide from search engines',
            'options' => 'Options',
            'options-hint' => 'One option per field (at least 2 required).',
            'options-min' => 'At least 2 options are required.',
            'created' => 'Poll created successfully.',
            'updated' => 'Poll updated successfully.',
            'deleted' => 'Poll deleted successfully.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Enable Discord',

                'client-id' => [
                    'title' => 'Discord Client ID',
                    'title-info' => 'Discord OAuth2 application client ID (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Discord Client Secret',
                    'title-info' => 'Discord OAuth2 application client secret.',
                ],

                'redirect' => [
                    'title' => 'Discord Redirect URL',
                    'title-info' => 'Registered OAuth2 redirect URL. For poll voting, register the poll callback URL: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
