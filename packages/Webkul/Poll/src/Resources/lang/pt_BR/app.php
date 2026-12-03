<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Para votar, primeiro verifique seu e-mail. Escolha um método:',
            'or' => 'ou',
            'email-label' => 'Seu e-mail',
            'send-code' => 'Enviar código de verificação',
            'verification-code' => 'Código de verificação',
            'verify-code' => 'Verificar código',
            'resend-code' => 'Reenviar código',
            'code-sent-to' => 'Enviamos um código de 6 dígitos para :email. Insira-o abaixo para verificar seu e-mail.',
            'voting-as' => 'Votando como',
            'not-you' => 'Não é você?',
            'newsletter-checkbox' => 'Adicionar-me à lista de newsletter',
            'countdown-label' => 'A enquete termina em',

            'poll-ended' => 'A enquete terminou. Aqui estão os resultados!',
            'winner' => 'Vencedor',

            'countdown' => [
                'days' => 'Dias',
                'hours' => 'Horas',
                'minutes' => 'Minutos',
                'seconds' => 'Segundos',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Gostaria de ser avisado de quem ganha?',
            'newsletter-yes' => 'Sim, inscreva-me no newsletter!',
            'newsletter-yes-note' => 'Se você se inscrever no newsletter, seu voto em enquetes futuras <strong>vale o dobro</strong>!',
            'newsletter-no' => 'Não...',
            'newsletter-subscribed' => 'Como você já está inscrito no newsletter, seu voto <strong>vale o dobro</strong>!',
            'submit-vote' => 'Enviar voto',

            'code-sent' => 'Código de verificação enviado! Verifique sua caixa de entrada.',
            'code-already-sent' => 'Um código de verificação já foi enviado. Verifique sua caixa de entrada.',
            'code-invalid' => 'Código de verificação inválido ou expirado.',
            'email-verified' => 'E-mail verificado!',
            'verify-first' => 'Verifique seu e-mail antes de votar.',
            'already-voted' => 'Você já votou nesta enquete.',
            'option-invalid' => 'Selecione uma opção válida.',
            'vote-registered' => 'Seu voto foi registrado. Obrigado!',
            'oauth-failed' => 'Falha na autenticação. Tente novamente.',
            'oauth-no-email' => 'O provedor não compartilhou seu endereço de e-mail.',

            'verification-email' => [
                'subject' => 'Seu código de verificação',
                'intro' => 'Você está votando na enquete ":question". Use o código abaixo para verificar seu e-mail:',
                'expires' => 'Este código expira em 15 minutos. Se você não o solicitou, ignore este e-mail.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Enquetes',
        ],

        'menu' => [
            'polls' => 'Enquetes',
        ],

        'polls' => [
            'index' => [
                'title' => 'Enquetes',
                'create-btn' => 'Criar enquete',
            ],

            'create' => [
                'title' => 'Criar enquete',
            ],

            'edit' => [
                'title' => 'Editar enquete',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Pergunta',
                'slug' => 'Slug da URL',
                'status' => 'Status',
                'votes' => 'Votos',
            ],

            'save-btn' => 'Salvar',
            'general' => 'Geral',
            'question' => 'Pergunta',
            'description' => 'Descrição (HTML permitido)',
            'slug' => 'Slug da URL',
            'status' => 'Status',
            'ends-at' => 'Data de término',
            'options' => 'Opções',
            'options-hint' => 'Uma opção por campo (mínimo de 2 obrigatório).',
            'options-min' => 'Pelo menos 2 opções são necessárias.',
            'created' => 'Enquete criada com sucesso.',
            'updated' => 'Enquete atualizada com sucesso.',
            'deleted' => 'Enquete excluída com sucesso.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Ativar Discord',

                'client-id' => [
                    'title' => 'ID do cliente do Discord',
                    'title-info' => 'ID do cliente do aplicativo OAuth2 do Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Segredo do cliente do Discord',
                    'title-info' => 'Segredo do cliente do aplicativo OAuth2 do Discord.',
                ],

                'redirect' => [
                    'title' => 'URL de redirecionamento do Discord',
                    'title-info' => 'URL de redirecionamento OAuth2 registrada. Para votar em enquetes, registre a URL de callback da enquete: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
