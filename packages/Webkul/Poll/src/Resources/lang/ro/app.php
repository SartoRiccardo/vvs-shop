<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Pentru a vota, trebuie mai întâi să îți verifici adresa de e-mail. Alege o metodă:',
            'or' => 'sau',
            'email-label' => 'Adresa ta de e-mail',
            'send-code' => 'Trimite codul de verificare',
            'verification-code' => 'Cod de verificare',
            'verify-code' => 'Verifică codul',
            'resend-code' => 'Retrimite codul',
            'code-sent-to' => 'Am trimis un cod din 6 cifre la :email. Introdu-l mai jos pentru a-ți verifica adresa de e-mail.',
            'voting-as' => 'Votezi ca',
            'not-you' => 'Nu ești tu?',
            'newsletter-checkbox' => 'Adaugă-mă la newsletter',
            'countdown-label' => 'Sondajul se încheie în',
            'poll-ended' => 'Sondajul s-a încheiat. Iată rezultatele!',

            'winner' => 'Câștigător',

            'countdown' => [
                'days' => 'Zile',
                'hours' => 'Ore',
                'minutes' => 'Minute',
                'seconds' => 'Secunde',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Vrei să fii anunțat cine câștigă?',
            'newsletter-yes' => 'Da, abonează-mă la newsletter!',
            'newsletter-yes-note' => 'Dacă te abonezi la newsletter, votul tău în sondajele viitoare se <strong>numără dublu</strong>!',
            'newsletter-no' => 'Nu...',
            'newsletter-subscribed' => 'Deoarece ești abonat la newsletter, votul tău <strong>se numără dublu</strong>!',
            'submit-vote' => 'Trimite votul',

            'code-sent' => 'Cod de verificare trimis! Verifică-ți inbox-ul.',
            'code-already-sent' => 'Un cod de verificare a fost deja trimis. Verifică-ți inbox-ul.',
            'code-invalid' => 'Cod de verificare invalid sau expirat.',
            'email-verified' => 'Adresă de e-mail verificată!',
            'verify-first' => 'Verifică-ți adresa de e-mail înainte de a vota.',
            'already-voted' => 'Ai votat deja în acest sondaj.',
            'option-invalid' => 'Alege o opțiune validă.',
            'vote-registered' => 'Votul tău a fost înregistrat. Mulțumim!',
            'oauth-failed' => 'Autentificarea a eșuat. Încearcă din nou.',
            'oauth-no-email' => 'Furnizorul nuți-a partajat adresa de e-mail.',

            'verification-email' => [
                'subject' => 'Codul tău de verificare',
                'intro' => 'Votezi în sondajul „:question”. Folosește codul de mai jos pentru a-ți verifica adresa de e-mail:',
                'expires' => 'Acest cod expiră în 15 minute. Dacă nu l-ai solicitat, ignoră acest e-mail.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Sondaje',
        ],

        'menu' => [
            'polls' => 'Sondaje',
        ],

        'polls' => [
            'index' => [
                'title' => 'Sondaje',
                'create-btn' => 'Creează sondaj',
            ],

            'create' => [
                'title' => 'Creează sondaj',
            ],

            'edit' => [
                'title' => 'Editează sondajul',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Întrebare',
                'slug' => 'Slug URL',
                'status' => 'Stare',
                'votes' => 'Voturi',
            ],

            'save-btn' => 'Salvează',
            'general' => 'General',
            'question' => 'Întrebare',
            'description' => 'Descriere (HTML permis)',
            'slug' => 'Slug URL',
            'status' => 'Stare',
            'ends-at' => 'Data de sfârșit',
            'options' => 'Opțiuni',
            'options-hint' => 'O opțiune per câmp (cel puțin 2 necesare).',
            'options-min' => 'Sunt necesare cel puțin 2 opțiuni.',
            'created' => 'Sondaj creat cu succes.',
            'updated' => 'Sondaj actualizat cu succes.',
            'deleted' => 'Sondaj șters cu succes.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Activează Discord',

                'client-id' => [
                    'title' => 'ID client Discord',
                    'title-info' => 'ID client al aplicației OAuth2 Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Secret client Discord',
                    'title-info' => 'Secret client al aplicației OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'URL de redirecționare Discord',
                    'title-info' => 'URL de redirecționare OAuth2 înregistrat. Pentru votare, înregistrează URL-ul de callback al sondajului: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
