<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Para votar, primero debes verificar tu correo electrónico. Elige un método:',
            'or' => 'o',
            'email-label' => 'Tu correo electrónico',
            'send-code' => 'Enviar código de verificación',
            'verification-code' => 'Código de verificación',
            'verify-code' => 'Verificar código',
            'resend-code' => 'Reenviar código',
            'code-sent-to' => 'Hemos enviado un código de 6 dígitos a :email. Introdúcelo abajo para verificar tu correo.',
            'voting-as' => 'Votando como',
            'not-you' => '¿No eres tú?',
            'newsletter-checkbox' => 'Añadirme a la lista de newsletter',
            'countdown-label' => 'La encuesta termina en',

            'poll-ended' => 'Esta encuesta ha terminado. ¡Aquí están los resultados!',
            'winner' => 'Ganador',

            'countdown' => [
                'days' => 'Días',
                'hours' => 'Horas',
                'minutes' => 'Minutos',
                'seconds' => 'Segundos',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => '¿Te gustaría recibir un aviso de quién gana?',
            'newsletter-yes' => '¡Sí, suscríbeme al newsletter!',
            'newsletter-yes-note' => 'Si te suscribes al newsletter, tu voto en futuras encuestas <strong>cuenta el doble</strong>!',
            'newsletter-no' => 'No...',
            'newsletter-subscribed' => 'Como ya estás suscrito al newsletter, tu voto <strong>cuenta el doble</strong>!',
            'submit-vote' => 'Enviar voto',

            'code-sent' => '¡Código de verificación enviado! Revisa tu bandeja de entrada.',
            'code-already-sent' => 'Ya se ha enviado un código de verificación. Revisa tu bandeja de entrada.',
            'code-invalid' => 'Código de verificación no válido o caducado.',
            'email-verified' => '¡Correo verificado!',
            'verify-first' => 'Verifica tu correo electrónico antes de votar.',
            'already-voted' => 'Ya has votado en esta encuesta.',
            'option-invalid' => 'Selecciona una opción válida.',
            'vote-registered' => 'Tu voto ha sido registrado. ¡Gracias!',
            'oauth-failed' => 'Error de autenticación. Inténtalo de nuevo.',
            'oauth-no-email' => 'El proveedor no compartió tu dirección de correo.',

            'verification-email' => [
                'subject' => 'Tu código de verificación',
                'intro' => 'Estás votando en la encuesta «:question». Usa el siguiente código para verificar tu correo:',
                'expires' => 'Este código caduca en 15 minutos. Si no lo solicitaste, ignora este correo.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Encuestas',
        ],

        'menu' => [
            'polls' => 'Encuestas',
        ],

        'polls' => [
            'index' => [
                'title' => 'Encuestas',
                'create-btn' => 'Crear encuesta',
            ],

            'create' => [
                'title' => 'Crear encuesta',
            ],

            'edit' => [
                'title' => 'Editar encuesta',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Pregunta',
                'slug' => 'Slug de URL',
                'status' => 'Estado',
                'votes' => 'Votos',
            ],

            'save-btn' => 'Guardar',
            'general' => 'General',
            'question' => 'Pregunta',
            'description' => 'Descripción (se permite HTML)',
            'slug' => 'Slug de URL',
            'status' => 'Estado',
            'ends-at' => 'Fecha de fin',
            'options' => 'Opciones',
            'options-hint' => 'Una opción por campo (se requieren al menos 2).',
            'options-min' => 'Se requieren al menos 2 opciones.',
            'created' => 'Encuesta creada correctamente.',
            'updated' => 'Encuesta actualizada correctamente.',
            'deleted' => 'Encuesta eliminada correctamente.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Habilitar Discord',

                'client-id' => [
                    'title' => 'ID de cliente de Discord',
                    'title-info' => 'ID de cliente de la aplicación OAuth2 de Discord (portal de desarrolladores de Discord).',
                ],

                'client-secret' => [
                    'title' => 'Secreto de cliente de Discord',
                    'title-info' => 'Secreto de cliente de la aplicación OAuth2 de Discord.',
                ],

                'redirect' => [
                    'title' => 'URL de redirección de Discord',
                    'title-info' => 'URL de redirección OAuth2 registrada. Para votar en encuestas, registra la URL de callback de la encuesta: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
