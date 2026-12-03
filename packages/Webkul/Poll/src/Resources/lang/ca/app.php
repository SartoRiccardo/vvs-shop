<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Per votar, primer has de verificar el teu correu electrònic. Tria un mètode:',
            'or' => 'o',
            'email-label' => 'El teu correu electrònic',
            'send-code' => 'Envia el codi de verificació',
            'verification-code' => 'Codi de verificació',
            'verify-code' => 'Verifica el codi',
            'resend-code' => 'Reenvia el codi',
            'code-sent-to' => 'Hem enviat un codi de 6 dígits a :email. Introdueix-lo a continuació per verificar el teu correu.',
            'voting-as' => 'Votant com',
            'not-you' => 'No ets tu?',
            'newsletter-checkbox' => 'Afegeix-me a la llista de butlletins',
            'countdown-label' => 'L’enquesta acaba en',

            'poll-ended' => 'L’enquesta ha acabat. Aquí teniu els resultats!',
            'winner' => 'Guanyador',

            'countdown' => [
                'days' => 'Dies',
                'hours' => 'Hores',
                'minutes' => 'Minuts',
                'seconds' => 'Segons',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Vols ser avisat de qui guanya?',
            'newsletter-yes' => 'Sí, subscriviu-me al butlletí!',
            'newsletter-yes-note' => 'Si us subscrriu al butlletí, el vostre vot a les futures enquestes <strong>comptarà doble</strong>!',
            'newsletter-no' => 'No...',
            'newsletter-subscribed' => 'Com que ja esteu subscrit al butlletí, el vostre vot <strong>compta doble</strong>!',
            'submit-vote' => 'Envia el vot',

            'code-sent' => 'Codi de verificació enviat! Consulta la teva bústia.',
            'code-already-sent' => 'Ja s’ha enviat un codi de verificació. Consulta la teva bústia.',
            'code-invalid' => 'Codi de verificació no vàlid o caducat.',
            'email-verified' => 'Correu verificat!',
            'verify-first' => 'Verifica el teu correu electrònic abans de votar.',
            'already-voted' => 'Ja has votat en aquesta enquesta.',
            'option-invalid' => 'Tria una opció vàlida.',
            'vote-registered' => 'El teu vot ha estat registrat. Gràcies!',
            'oauth-failed' => 'Ha fallat l\'autenticació. Torna-ho a provar.',
            'oauth-no-email' => 'El proveïdor no ha compartit la teva adreça de correu.',

            'verification-email' => [
                'subject' => 'El teu codi de verificació',
                'intro' => 'Estàs votant a l’enquesta «:question». Utilitza el codi següent per verificar el teu correu:',
                'expires' => 'Aquest codi caduca en 15 minuts. Si no l’has demanat, ignora aquest correu.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Enquestes',
        ],

        'menu' => [
            'polls' => 'Enquestes',
        ],

        'polls' => [
            'index' => [
                'title' => 'Enquestes',
                'create-btn' => 'Crea enquesta',
            ],

            'create' => [
                'title' => 'Crea enquesta',
            ],

            'edit' => [
                'title' => 'Edita l’enquesta',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Pregunta',
                'slug' => 'Slug URL',
                'status' => 'Estat',
                'votes' => 'Vots',
            ],

            'save-btn' => 'Desa',
            'general' => 'General',
            'question' => 'Pregunta',
            'description' => 'Descripció (es permet HTML)',
            'slug' => 'Slug URL',
            'status' => 'Estat',
            'ends-at' => 'Data de finalització',
            'options' => 'Opcions',
            'options-hint' => 'Una opció per camp (calen almenys 2).',
            'options-min' => 'Calen com a mínim 2 opcions.',
            'created' => 'Enquesta creada correctament.',
            'updated' => 'Enquesta actualitzada correctament.',
            'deleted' => 'Enquesta eliminada correctament.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Activa Discord',

                'client-id' => [
                    'title' => 'ID de client de Discord',
                    'title-info' => 'ID de client de l\'aplicació OAuth2 de Discord (portal de desenvolupadors de Discord).',
                ],

                'client-secret' => [
                    'title' => 'Secret de client de Discord',
                    'title-info' => 'Secret de client de l\'aplicació OAuth2 de Discord.',
                ],

                'redirect' => [
                    'title' => 'URL de redirecció de Discord',
                    'title-info' => 'URL de redirecció OAuth2 registrada. Per votar, registra la URL de callback de l\'enquesta: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
