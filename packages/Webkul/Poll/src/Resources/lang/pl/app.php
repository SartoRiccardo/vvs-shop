<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Aby zagłosować, najpierw zweryfikuj swój adres e-mail. Wybierz metodę:',
            'or' => 'lub',
            'email-label' => 'Twój adres e-mail',
            'send-code' => 'Wyślij kod weryfikacyjny',
            'verification-code' => 'Kod weryfikacyjny',
            'verify-code' => 'Zweryfikuj kod',
            'resend-code' => 'Wyślij kod ponownie',
            'code-sent-to' => 'Wysłaliśmy 6-cyfrowy kod na :email. Wpisz go poniżej, aby zweryfikować adres e-mail.',
            'voting-as' => 'Głosujesz jako',
            'not-you' => 'To nie ty?',
            'newsletter-checkbox' => 'Dodaj mnie do newslettera',
            'countdown-label' => 'Ankieta kończy się za',

            'poll-ended' => 'Ankieta została zakończona. Oto wyniki!',
            'winner' => 'Zwycięzca',

            'countdown' => [
                'days' => 'Dni',
                'hours' => 'Godziny',
                'minutes' => 'Minuty',
                'seconds' => 'Sekundy',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Czy chcesz zostać powiadomiony, kto wygra?',
            'newsletter-yes' => 'Tak, zapisz mnie do newslettera!',
            'newsletter-yes-note' => 'Jeśli zapiszesz się do newslettera, twój głos w przyszłych ankietach będzie się <strong>liczył podwójnie</strong>!',
            'newsletter-no' => 'Nie...',
            'newsletter-subscribed' => 'Ponieważ jesteś zapisany do newslettera, twój głos liczy się <strong>podwójnie</strong>!',
            'submit-vote' => 'Zagłosuj',

            'code-sent' => 'Kod weryfikacyjny wysłany! Sprawdź skrzynkę odbiorczą.',
            'code-already-sent' => 'Kod weryfikacyjny został już wysłany. Sprawdź skrzynkę odbiorczą.',
            'code-invalid' => 'Nieprawidłowy lub wygasły kod weryfikacyjny.',
            'email-verified' => 'Adres e-mail zweryfikowany!',
            'verify-first' => 'Zweryfikuj adres e-mail przed głosowaniem.',
            'already-voted' => 'Już zagłosowałeś w tej ankiecie.',
            'option-invalid' => 'Wybierz prawidłową opcję.',
            'vote-registered' => 'Twój głos został zarejestrowany. Dzięki!',
            'oauth-failed' => 'Uwierzytelnianie nie powiodło się. Spróbuj ponownie.',
            'oauth-no-email' => 'Dostawca nie udostępnił twojego adresu e-mail.',

            'verification-email' => [
                'subject' => 'Twój kod weryfikacyjny',
                'intro' => 'Głosujesz w ankiecie „:question”. Użyj poniższego kodu, aby zweryfikować adres e-mail:',
                'expires' => 'Ten kod wygasa po 15 minutach. Jeśli o niego nie prosiłeś, zignoruj tę wiadomość.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Ankiety',
        ],

        'menu' => [
            'polls' => 'Ankiety',
        ],

        'polls' => [
            'index' => [
                'title' => 'Ankiety',
                'create-btn' => 'Utwórz ankietę',
            ],

            'create' => [
                'title' => 'Utwórz ankietę',
            ],

            'edit' => [
                'title' => 'Edytuj ankietę',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Pytanie',
                'slug' => 'Slug URL',
                'status' => 'Status',
                'votes' => 'Głosy',
            ],

            'save-btn' => 'Zapisz',
            'general' => 'Ogólne',
            'question' => 'Pytanie',
            'description' => 'Opis (dozwolony HTML)',
            'slug' => 'Slug URL',
            'status' => 'Status',
            'ends-at' => 'Data zakończenia',
            'options' => 'Opcje',
            'options-hint' => 'Jedna opcja na pole (wymagane co najmniej 2).',
            'options-min' => 'Wymagane są co najmniej 2 opcje.',
            'created' => 'Ankieta została utworzona.',
            'updated' => 'Ankieta została zaktualizowana.',
            'deleted' => 'Ankieta została usunięta.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Włącz Discord',

                'client-id' => [
                    'title' => 'Identyfikator klienta Discord',
                    'title-info' => 'Identyfikator klienta aplikacji OAuth2 Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Klucz tajny klienta Discord',
                    'title-info' => 'Klucz tajny klienta aplikacji OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'Adres URL przekierowania Discord',
                    'title-info' => 'Zarejestrowany adres URL przekierowania OAuth2. Do głosowania zarejestruj adres callback ankiety: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
