<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Pour voter, vous devez d\'abord vérifier votre adresse e-mail. Choisissez une méthode :',
            'or' => 'ou',
            'email-label' => 'Votre e-mail',
            'send-code' => 'Envoyer le code de vérification',
            'verification-code' => 'Code de vérification',
            'verify-code' => 'Vérifier le code',
            'resend-code' => 'Renvoyer le code',
            'code-sent-to' => 'Nous avons envoyé un code à 6 chiffres à :email. Saisissez-le ci-dessous pour vérifier votre adresse.',
            'voting-as' => 'Vote en tant que',
            'not-you' => 'Ce n\'est pas vous ?',
            'newsletter-checkbox' => 'M\'ajouter à la newsletter',
            'countdown-label' => 'Le sondage se termine dans',
            'poll-ended' => 'Ce sondage est terminé. Voici les résultats !',

            'winner' => 'Vainqueur',

            'countdown' => [
                'days' => 'Jours',
                'hours' => 'Heures',
                'minutes' => 'Minutes',
                'seconds' => 'Secondes',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Souhaitez-vous être averti(e) de qui gagne ?',
            'newsletter-yes' => 'Oui, abonnez-moi à la newsletter !',
            'newsletter-yes-note' => 'Si vous vous abonnez à la newsletter, votre vote comptera <strong>double</strong> dans les futurs sondages !',
            'newsletter-no' => 'Non...',
            'newsletter-subscribed' => 'Comme vous êtes abonné(e) à la newsletter, votre vote <strong>compte double</strong> !',
            'submit-vote' => 'Soumettre le vote',

            'code-sent' => 'Code de vérification envoyé ! Consultez votre boîte de réception.',
            'code-already-sent' => 'Un code de vérification a déjà été envoyé. Consultez votre boîte de réception.',
            'code-invalid' => 'Code de vérification invalide ou expiré.',
            'email-verified' => 'Adresse e-mail vérifiée !',
            'verify-first' => 'Veuillez vérifier votre adresse e-mail avant de voter.',
            'already-voted' => 'Vous avez déjà voté dans ce sondage.',
            'option-invalid' => 'Veuillez choisir une option valide.',
            'vote-registered' => 'Votre vote a été enregistré. Merci !',
            'oauth-failed' => 'Échec de l\'authentification. Veuillez réessayer.',
            'oauth-no-email' => 'Le fournisseur n\'a pas partagé votre adresse e-mail.',

            'verification-email' => [
                'subject' => 'Votre code de vérification',
                'intro' => 'Vous votez dans le sondage « :question ». Utilisez le code ci-dessous pour vérifier votre adresse :',
                'expires' => 'Ce code expire dans 15 minutes. Si vous ne l\'avez pas demandé, ignorez cet e-mail.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Sondages',
        ],

        'menu' => [
            'polls' => 'Sondages',
        ],

        'polls' => [
            'index' => [
                'title' => 'Sondages',
                'create-btn' => 'Créer un sondage',
            ],

            'create' => [
                'title' => 'Créer un sondage',
            ],

            'edit' => [
                'title' => 'Modifier le sondage',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Question',
                'slug' => 'Slug URL',
                'status' => 'Statut',
                'votes' => 'Votes',
            ],

            'save-btn' => 'Enregistrer',
            'general' => 'Général',
            'question' => 'Question',
            'description' => 'Description (HTML autorisé)',
            'slug' => 'Slug URL',
            'status' => 'Statut',
            'ends-at' => 'Date de fin',
            'options' => 'Options',
            'options-hint' => 'Une option par champ (au moins 2 requis).',
            'options-min' => 'Au moins 2 options sont requises.',
            'created' => 'Sondage créé avec succès.',
            'updated' => 'Sondage mis à jour avec succès.',
            'deleted' => 'Sondage supprimé avec succès.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Activer Discord',

                'client-id' => [
                    'title' => 'ID client Discord',
                    'title-info' => 'ID client de l\'application OAuth2 Discord (portail développeurs Discord).',
                ],

                'client-secret' => [
                    'title' => 'Secret client Discord',
                    'title-info' => 'Secret client de l\'application OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'URL de redirection Discord',
                    'title-info' => 'URL de redirection OAuth2 enregistrée. Pour voter, enregistrez l\'URL de callback du sondage : /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
