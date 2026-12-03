<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Zum Abstimmen musst du zuerst deine E-Mail-Adresse bestätigen. Wähle eine Methode:',
            'or' => 'oder',
            'email-label' => 'Deine E-Mail-Adresse',
            'send-code' => 'Bestätigungscode senden',
            'verification-code' => 'Bestätigungscode',
            'verify-code' => 'Code bestätigen',
            'resend-code' => 'Code erneut senden',
            'code-sent-to' => 'Wir haben einen 6-stelligen Code an :email gesendet. Gib ihn unten ein, um deine E-Mail-Adresse zu bestätigen.',
            'voting-as' => 'Abstimmung als',
            'not-you' => 'Nicht du?',
            'newsletter-checkbox' => 'Zu dem Newsletter hinzufügen',
            'countdown-label' => 'Umfrage endet in',

            'poll-ended' => 'Diese Umfrage ist beendet. Hier sind die Ergebnisse!',
            'winner' => 'Gewinner',

            'countdown' => [
                'days' => 'Tage',
                'hours' => 'Stunden',
                'minutes' => 'Minuten',
                'seconds' => 'Sekunden',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Möchtest du benachrichtigt werden, wer gewinnt?',
            'newsletter-yes' => 'Ja, abonniere mich den Newsletter!',
            'newsletter-yes-note' => 'Wenn du den Newsletter abonnierst, zählt deine Stimme bei zukünftigen Umfragen <strong>doppelt</strong>!',
            'newsletter-no' => 'Nein...',
            'newsletter-subscribed' => 'Da du den Newsletter abonniert hast, zählt deine Stimme <strong>doppelt</strong>!',
            'submit-vote' => 'Stimme abgeben',

            'code-sent' => 'Bestätigungscode gesendet! Sieh in dein Postfach.',
            'code-already-sent' => 'Es wurde bereits ein Bestätigungscode gesendet. Bitte prüfe dein Postfach.',
            'code-invalid' => 'Ungültiger oder abgelaufener Bestätigungscode.',
            'email-verified' => 'E-Mail-Adresse bestätigt!',
            'verify-first' => 'Bitte bestätige zuerst deine E-Mail-Adresse, bevor du abstimmen kannst.',
            'already-voted' => 'Du hast in dieser Umfrage bereits abgestimmt.',
            'option-invalid' => 'Bitte wähle eine gültige Option.',
            'vote-registered' => 'Deine Stimme wurde registriert. Danke!',
            'oauth-failed' => 'Authentifizierung fehlgeschlagen. Bitte versuche es erneut.',
            'oauth-no-email' => 'Der Anbieter hat deine E-Mail-Adresse nicht übermittelt.',

            'verification-email' => [
                'subject' => 'Dein Bestätigungscode',
                'intro' => 'Du stimmst in der Umfrage „:question“ ab. Verwende den folgenden Code, um deine E-Mail-Adresse zu bestätigen:',
                'expires' => 'Dieser Code läuft in 15 Minuten ab. Falls du ihn nicht angefordert hast, ignoriere diese E-Mail.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Umfragen',
        ],

        'menu' => [
            'polls' => 'Umfragen',
        ],

        'polls' => [
            'index' => [
                'title' => 'Umfragen',
                'create-btn' => 'Umfrage erstellen',
            ],

            'create' => [
                'title' => 'Umfrage erstellen',
            ],

            'edit' => [
                'title' => 'Umfrage bearbeiten',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Frage',
                'slug' => 'URL-Slug',
                'status' => 'Status',
                'votes' => 'Stimmen',
            ],

            'save-btn' => 'Speichern',
            'general' => 'Allgemein',
            'question' => 'Frage',
            'description' => 'Beschreibung (HTML erlaubt)',
            'slug' => 'URL-Slug',
            'status' => 'Status',
            'ends-at' => 'Enddatum',
            'options' => 'Optionen',
            'options-hint' => 'Eine Option pro Feld (mindestens 2 erforderlich).',
            'options-min' => 'Mindestens 2 Optionen sind erforderlich.',
            'created' => 'Umfrage erfolgreich erstellt.',
            'updated' => 'Umfrage erfolgreich aktualisiert.',
            'deleted' => 'Umfrage erfolgreich gelöscht.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord aktivieren',

                'client-id' => [
                    'title' => 'Discord Client-ID',
                    'title-info' => 'Client-ID der Discord-OAuth2-Anwendung (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Discord Client-Secret',
                    'title-info' => 'Client-Secret der Discord-OAuth2-Anwendung.',
                ],

                'redirect' => [
                    'title' => 'Discord-Weiterleitungs-URL',
                    'title-info' => 'Registrierte OAuth2-Weiterleitungs-URL. Für die Abstimmung, registriere die Poll-Callback-URL: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
