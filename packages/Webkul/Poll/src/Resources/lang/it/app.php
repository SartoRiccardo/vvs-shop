<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Per votare, devi prima verificare la tua email. Scegli un metodo:',
            'or' => 'oppure',
            'email-label' => 'La tua email',
            'send-code' => 'Invia codice di verifica',
            'verification-code' => 'Codice di verifica',
            'verify-code' => 'Verifica codice',
            'resend-code' => 'Reinvia codice',
            'code-sent-to' => 'Abbiamo inviato un codice di 6 cifre a :email. Inseriscilo qui sotto per verificare la tua email.',
            'voting-as' => 'Voti come',
            'not-you' => 'Non sei tu?',
            'newsletter-checkbox' => 'Aggiungimi alla newsletter',
            'countdown-label' => 'Il sondaggio termina tra',

            'poll-ended' => 'Questo sondaggio è terminato. Ecco i risultati!',
            'winner' => 'Vincitore',

            'countdown' => [
                'days' => 'Giorni',
                'hours' => 'Ore',
                'minutes' => 'Minuti',
                'seconds' => 'Secondi',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Vuoi essere avvisato su chi vincerà?',
            'newsletter-yes' => 'Sì, iscrivimi alla newsletter!',
            'newsletter-yes-note' => 'Se ti iscrivi alla newsletter, il tuo voto nei futuri sondaggi <strong>varrà doppio</strong>!',
            'newsletter-no' => 'No...',
            'newsletter-subscribed' => 'Dato che sei iscritto alla newsletter, il tuo voto <strong>vale doppio</strong>!',
            'submit-vote' => 'Invia voto',

            'code-sent' => 'Codice di verifica inviato! Controlla la tua casella di posta.',
            'code-already-sent' => 'Un codice di verifica è già stato inviato. Controlla la tua casella di posta.',
            'code-invalid' => 'Codice di verifica non valido o scaduto.',
            'email-verified' => 'Email verificata!',
            'verify-first' => 'Verifica la tua email prima di votare.',
            'already-voted' => 'Hai già votato in questo sondaggio.',
            'option-invalid' => 'Seleziona un\'opzione valida.',
            'vote-registered' => 'Il tuo voto è stato registrato. Grazie!',
            'oauth-failed' => 'Autenticazione non riuscita. Riprova.',
            'oauth-no-email' => 'Il provider non ha condiviso il tuo indirizzo email.',

            'verification-email' => [
                'subject' => 'Il tuo codice di verifica',
                'intro' => 'Stai votando nel sondaggio ":question". Usa il codice qui sotto per verificare la tua email:',
                'expires' => 'Questo codice scade tra 15 minuti. Se non l\'hai richiesto, ignora questa email.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Sondaggi',
        ],

        'menu' => [
            'polls' => 'Sondaggi',
        ],

        'polls' => [
            'index' => [
                'title' => 'Sondaggi',
                'create-btn' => 'Crea sondaggio',
            ],

            'create' => [
                'title' => 'Crea sondaggio',
            ],

            'edit' => [
                'title' => 'Modifica sondaggio',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Domanda',
                'slug' => 'Slug URL',
                'status' => 'Stato',
                'votes' => 'Voti',
            ],

            'save-btn' => 'Salva',
            'general' => 'Generale',
            'question' => 'Domanda',
            'description' => 'Descrizione (HTML consentito)',
            'slug' => 'Slug URL',
            'status' => 'Stato',
            'ends-at' => 'Data di fine',
            'options' => 'Opzioni',
            'options-hint' => 'Un\'opzione per campo (almeno 2 richieste).',
            'options-min' => 'Sono richieste almeno 2 opzioni.',
            'created' => 'Sondaggio creato correttamente.',
            'updated' => 'Sondaggio aggiornato correttamente.',
            'deleted' => 'Sondaggio eliminato correttamente.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Abilita Discord',

                'client-id' => [
                    'title' => 'Client ID Discord',
                    'title-info' => 'Client ID dell\'app OAuth2 di Discord (portale sviluppatori Discord).',
                ],

                'client-secret' => [
                    'title' => 'Client Secret Discord',
                    'title-info' => 'Client Secret dell\'app OAuth2 di Discord.',
                ],

                'redirect' => [
                    'title' => 'URL di reindirizzamento Discord',
                    'title-info' => 'URL di reindirizzamento OAuth2 registrato. Per votare nei sondaggi, registra l\'URL di callback del sondaggio: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
