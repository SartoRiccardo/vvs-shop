<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Чтобы проголосовать, сначала подтвердите свой адрес электронной почты. Выберите способ:',
            'or' => 'или',
            'email-label' => 'Ваш адрес эл. почты',
            'send-code' => 'Отправить код подтверждения',
            'verification-code' => 'Код подтверждения',
            'verify-code' => 'Подтвердить код',
            'resend-code' => 'Отправить код ещё раз',
            'code-sent-to' => 'Мы отправили 6-значный код на :email. Введите его ниже, чтобы подтвердить адрес эл. почты.',
            'voting-as' => 'Голосуете как',
            'not-you' => 'Это не вы?',
            'newsletter-checkbox' => 'Добавить меня в список рассылки',
            'countdown-label' => 'Опрос закончится через',

            'poll-ended' => 'Опрос завершён. Вот результаты!',
            'winner' => 'Победитель',

            'countdown' => [
                'days' => 'Дни',
                'hours' => 'Часы',
                'minutes' => 'Минуты',
                'seconds' => 'Секунды',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Хотите узнать, кто победит?',
            'newsletter-yes' => 'Да, подпишите меня на рассылку!',
            'newsletter-yes-note' => 'Если вы подпишетесь на рассылку, ваш голос в будущих опросах будет <strong>считаться дважды</strong>!',
            'newsletter-no' => 'Нет...',
            'newsletter-subscribed' => 'Поскольку вы подписаны на рассылку, ваш голос <strong>считается дважды</strong>!',
            'submit-vote' => 'Отправить голос',

            'code-sent' => 'Код подтверждения отправлен! Проверьте входящие.',
            'code-already-sent' => 'Код подтверждения уже был отправлен. Проверьте входящие.',
            'code-invalid' => 'Неверный или истёкший код подтверждения.',
            'email-verified' => 'Адрес эл. почты подтверждён!',
            'verify-first' => 'Подтвердите адрес эл. почты перед голосованием.',
            'already-voted' => 'Вы уже проголосовали в этом опросе.',
            'option-invalid' => 'Выберите допустимый вариант.',
            'vote-registered' => 'Ваш голос учтён. Спасибо!',
            'oauth-failed' => 'Ошибка аутентификации. Попробуйте снова.',
            'oauth-no-email' => 'Поставщик не передал ваш адрес эл. почты.',

            'verification-email' => [
                'subject' => 'Ваш код подтверждения',
                'intro' => 'Вы голосуете в опросе «:question». Используйте приведённый ниже код для подтверждения адреса эл. почты:',
                'expires' => 'Срок действия кода истекает через 15 минут. Если вы его не запрашивали, просто проигнорируйте это письмо.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Опросы',
        ],

        'menu' => [
            'polls' => 'Опросы',
        ],

        'polls' => [
            'index' => [
                'title' => 'Опросы',
                'create-btn' => 'Создать опрос',
            ],

            'create' => [
                'title' => 'Создать опрос',
            ],

            'edit' => [
                'title' => 'Редактировать опрос',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Вопрос',
                'slug' => 'URL-слаг',
                'status' => 'Статус',
                'votes' => 'Голоса',
            ],

            'save-btn' => 'Сохранить',
            'general' => 'Общее',
            'question' => 'Вопрос',
            'description' => 'Описание (разрешён HTML)',
            'slug' => 'URL-слаг',
            'status' => 'Статус',
            'ends-at' => 'Дата окончания',
            'options' => 'Варианты',
            'options-hint' => 'По одному варианту на поле (не менее 2).',
            'options-min' => 'Требуется не менее 2 вариантов.',
            'created' => 'Опрос успешно создан.',
            'updated' => 'Опрос успешно обновлён.',
            'deleted' => 'Опрос успешно удалён.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Включить Discord',

                'client-id' => [
                    'title' => 'ID клиента Discord',
                    'title-info' => 'ID клиента приложения OAuth2 Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Секрет клиента Discord',
                    'title-info' => 'Секрет клиента приложения OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'URL перенаправления Discord',
                    'title-info' => 'Зарегистрированный URL перенаправления OAuth2. Для голосования зарегистрируйте URL обратного вызова опроса: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
