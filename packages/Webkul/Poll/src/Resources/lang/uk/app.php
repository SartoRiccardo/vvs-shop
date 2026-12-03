<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Щоб проголосувати, спочатку підтвердьте свою адресу електронної пошти. Виберіть спосіб:',
            'or' => 'або',
            'email-label' => 'Ваша адреса ел. пошти',
            'send-code' => 'Надіслати код підтвердження',
            'verification-code' => 'Код підтвердження',
            'verify-code' => 'Підтвердити код',
            'resend-code' => 'Надіслати код ще раз',
            'code-sent-to' => 'Ми надіслали 6-значний код на :email. Введіть його нижче, щоб підтвердити адресу ел. пошти.',
            'voting-as' => 'Голосуєте як',
            'not-you' => 'Це не ви?',
            'newsletter-checkbox' => 'Додати мене до списку розсилки',
            'countdown-label' => 'Опитування закінчиться через',
            'poll-ended' => 'Опитування завершено. Ось результати!',

            'winner' => 'Переможець',

            'countdown' => [
                'days' => 'Дні',
                'hours' => 'Години',
                'minutes' => 'Хвилини',
                'seconds' => 'Секунди',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Хочете дізнатися, хто переможе?',
            'newsletter-yes' => 'Так, підпишіть мене на розсилку!',
            'newsletter-yes-note' => 'Якщо ви підпишетеся на розсилку, ваш голос у майбутніх опитуваннях <strong>рахуватиметься двічі</strong>!',
            'newsletter-no' => 'Ні...',
            'newsletter-subscribed' => 'Оскільки ви підписані на розсилку, ваш голос <strong>рахується двічі</strong>!',
            'submit-vote' => 'Надіслати голос',

            'code-sent' => 'Код підтвердження надіслано! Перевірте вхідні.',
            'code-already-sent' => 'Код підтвердження вже надіслано. Перевірте вхідні.',
            'code-invalid' => 'Невірний або прострочений код підтвердження.',
            'email-verified' => 'Адресу ел. пошти підтверджено!',
            'verify-first' => 'Підтвердьте адресу ел. пошти перед голосуванням.',
            'already-voted' => 'Ви вже проголосували в цьому опитуванні.',
            'option-invalid' => 'Виберіть допустимий варіант.',
            'vote-registered' => 'Ваш голос зареєстровано. Дякуємо!',
            'oauth-failed' => 'Помилка автентифікації. Спробуйте ще раз.',
            'oauth-no-email' => 'Постачальник не передав вашу адресу ел. пошти.',

            'verification-email' => [
                'subject' => 'Ваш код підтвердження',
                'intro' => 'Ви голосуєте в опитуванні «:question». Використайте наведений нижче код для підтвердження адреси ел. пошти:',
                'expires' => 'Строк дії коду закінчується через 15 хвилин. Якщо ви його не запитували, просто проігноруйте цей лист.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Опитування',
        ],

        'menu' => [
            'polls' => 'Опитування',
        ],

        'polls' => [
            'index' => [
                'title' => 'Опитування',
                'create-btn' => 'Створити опитування',
            ],

            'create' => [
                'title' => 'Створити опитування',
            ],

            'edit' => [
                'title' => 'Редагувати опитування',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Питання',
                'slug' => 'URL-слаг',
                'status' => 'Статус',
                'votes' => 'Голоси',
            ],

            'save-btn' => 'Зберегти',
            'general' => 'Загальне',
            'question' => 'Питання',
            'description' => 'Опис (дозволено HTML)',
            'slug' => 'URL-слаг',
            'status' => 'Статус',
            'ends-at' => 'Дата завершення',
            'options' => 'Варіанти',
            'options-hint' => 'По одному варіанту на поле (щонайменше 2).',
            'options-min' => 'Потрібно щонайменше 2 варіанти.',
            'created' => 'Опитування успішно створено.',
            'updated' => 'Опитування успішно оновлено.',
            'deleted' => 'Опитування успішно видалено.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Увімкнути Discord',

                'client-id' => [
                    'title' => 'ID клієнта Discord',
                    'title-info' => 'ID клієнта застосунку OAuth2 Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Секрет клієнта Discord',
                    'title-info' => 'Секрет клієнта застосунку OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'URL перенаправлення Discord',
                    'title-info' => 'Зареєстрований URL перенаправлення OAuth2. Для голосування зареєструйте URL зворотного виклику опитування: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
