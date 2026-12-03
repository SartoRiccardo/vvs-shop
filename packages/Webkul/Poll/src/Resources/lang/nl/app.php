<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Om te stemmen moet je eerst je e-mailadres verifiëren. Kies een methode:',
            'or' => 'of',
            'email-label' => 'Je e-mailadres',
            'send-code' => 'Verificatiecode versturen',
            'verification-code' => 'Verificatiecode',
            'verify-code' => 'Code verifiëren',
            'resend-code' => 'Code opnieuw versturen',
            'code-sent-to' => 'We hebben een 6-cijferige code gestuurd naar :email. Voer deze hieronder in om je e-mailadres te verifiëren.',
            'voting-as' => 'Stemmen als',
            'not-you' => 'Ben jij het niet?',
            'newsletter-checkbox' => 'Voeg mij toe aan de nieuwsbrief',
            'countdown-label' => 'Peiling eindigt over',
            'poll-ended' => 'Deze peiling is afgelopen. Hier zijn de resultaten!',

            'winner' => 'Winnaar',

            'countdown' => [
                'days' => 'Dagen',
                'hours' => 'Uren',
                'minutes' => 'Minuten',
                'seconds' => 'Seconden',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Wil je een bericht ontvangen over wie wint?',
            'newsletter-yes' => 'Ja, schrijf mij in voor de nieuwsbrief!',
            'newsletter-yes-note' => 'Als je je aanmeldt voor de nieuwsbrief, telt je stem bij toekomstige peilingen <strong>dubbel</strong>!',
            'newsletter-no' => 'Nee...',
            'newsletter-subscribed' => 'Omdat je bent aangemeld voor de nieuwsbrief, telt je stem <strong>dubbel</strong>!',
            'submit-vote' => 'Stem uitbrengen',

            'code-sent' => 'Verificatiecode verzonden! Bekijk je inbox.',
            'code-already-sent' => 'Er is al een verificatiecode verzonden. Bekijk je inbox.',
            'code-invalid' => 'Ongeldige of verlopen verificatiecode.',
            'email-verified' => 'E-mailadres geverifieerd!',
            'verify-first' => 'Verifieer eerst je e-mailadres voordat je stemt.',
            'already-voted' => 'Je hebt al gestemd in deze peiling.',
            'option-invalid' => 'Kies een geldige optie.',
            'vote-registered' => 'Je stem is geregistreerd. Bedankt!',
            'oauth-failed' => 'Verificatie mislukt. Probeer het opnieuw.',
            'oauth-no-email' => 'De provider heeft je e-mailadres niet gedeeld.',

            'verification-email' => [
                'subject' => 'Je verificatiecode',
                'intro' => 'Je stemt in de peiling ":question". Gebruik de onderstaande code om je e-mailadres te verifiëren:',
                'expires' => 'Deze code verloopt over 15 minuten. Als je deze niet hebt aangevraagd, negeer deze e-mail dan.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Peilingen',
        ],

        'menu' => [
            'polls' => 'Peilingen',
        ],

        'polls' => [
            'index' => [
                'title' => 'Peilingen',
                'create-btn' => 'Peiling maken',
            ],

            'create' => [
                'title' => 'Peiling maken',
            ],

            'edit' => [
                'title' => 'Peiling bewerken',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Vraag',
                'slug' => 'URL-slug',
                'status' => 'Status',
                'votes' => 'Stemmen',
            ],

            'save-btn' => 'Opslaan',
            'general' => 'Algemeen',
            'question' => 'Vraag',
            'description' => 'Omschrijving (HTML toegestaan)',
            'slug' => 'URL-slug',
            'status' => 'Status',
            'ends-at' => 'Einddatum',
            'options' => 'Opties',
            'options-hint' => 'Eén optie per veld (minimaal 2 verplicht).',
            'options-min' => 'Er zijn minimaal 2 opties vereist.',
            'created' => 'Peiling succesvol aangemaakt.',
            'updated' => 'Peiling succesvol bijgewerkt.',
            'deleted' => 'Peiling succesvol verwijderd.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord inschakelen',

                'client-id' => [
                    'title' => 'Discord Client-ID',
                    'title-info' => 'Client-ID van de Discord-OAuth2-applicatie (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Discord Client Secret',
                    'title-info' => 'Client Secret van de Discord-OAuth2-applicatie.',
                ],

                'redirect' => [
                    'title' => 'Discord doorverwijzings-URL',
                    'title-info' => 'Geregistreerde OAuth2 doorverwijzings-URL. Voor het stemmen, registreer de peiling-callback-URL: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
