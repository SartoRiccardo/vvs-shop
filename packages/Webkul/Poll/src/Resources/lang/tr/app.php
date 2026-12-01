<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Oy vermek için önce e-posta adresinizi doğrulamanız gerekir. Bir yöntem seçin:',
            'or' => 'veya',
            'email-label' => 'E-posta adresiniz',
            'send-code' => 'Doğrulama kodu gönder',
            'verification-code' => 'Doğrulama kodu',
            'verify-code' => 'Kodu doğrula',
            'resend-code' => 'Kodu yeniden gönder',
            'code-sent-to' => ':email adresine 6 haneli bir kod gönderdik. E-postanızı doğrulamak için aşağıya girin.',
            'voting-as' => 'Oy veren',
            'not-you' => 'Sen değil misin?',
            'newsletter-checkbox' => 'Bültene beni ekle',
            'countdown-label' => 'Anket bitiyor',

            'countdown' => [
                'days' => 'Gün',
                'hours' => 'Saat',
                'minutes' => 'Dakika',
                'seconds' => 'Saniye',
            ],
            'newsletter-plug-title' => 'Wanna be notified when the results come in?',
            'newsletter-plug-subtitle' => 'You will be sent the result via email! Also, in future polls, your vote will <strong>count double</strong>!',
            'newsletter-question' => 'Kazananı öğrenmek ister misin?',
            'newsletter-yes' => 'Evet, beni bültene abone et!',
            'newsletter-yes-note' => 'Bültene abone olursanız, oyunuz gelecekteki anketlerde <strong>iki kat sayılır</strong>!',
            'newsletter-no' => 'Hayır...',
            'newsletter-subscribed' => 'Bültene abone olduğunuz için oyunuz <strong>iki kat sayılır</strong>!',
            'submit-vote' => 'Oyu gönder',

            'code-sent' => 'Doğrulama kodu gönderildi! Gelen kutunuzu kontrol edin.',
            'code-already-sent' => 'Bir doğrulama kodu zaten gönderildi. Gelen kutunuzu kontrol edin.',
            'code-invalid' => 'Geçersiz veya süresi dolmuş doğrulama kodu.',
            'email-verified' => 'E-posta doğrulandı!',
            'verify-first' => 'Oy vermeden önce lütfen e-posta adresinizi doğrulayın.',
            'already-voted' => 'Bu ankette zaten oy verdiniz.',
            'option-invalid' => 'Geçerli bir seçenek seçin.',
            'vote-registered' => 'Oyunuz kaydedildi. Teşekkürler!',
            'oauth-failed' => 'Kimlik doğrulama başarısız. Tekrar deneyin.',
            'oauth-no-email' => 'Sağlayıcı e-posta adresinizi paylaşmadı.',

            'verification-email' => [
                'subject' => 'Doğrulama kodunuz',
                'intro' => '":question" anketinde oy veriyorsunuz. E-postanızı doğrulamak için aşağıdaki kodu kullanın:',
                'expires' => 'Bu kodun süresi 15 dakika sonra doluyor. Siz istemediyseniz bu e-postayı yok sayın.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Anketler',
        ],

        'menu' => [
            'polls' => 'Anketler',
        ],

        'polls' => [
            'index' => [
                'title' => 'Anketler',
                'create-btn' => 'Anket oluştur',
            ],

            'create' => [
                'title' => 'Anket oluştur',
            ],

            'edit' => [
                'title' => 'Anketi düzenle',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Soru',
                'slug' => 'URL kısaltması',
                'status' => 'Durum',
                'votes' => 'Oylar',
            ],

            'save-btn' => 'Kaydet',
            'general' => 'Genel',
            'question' => 'Soru',
            'description' => 'Açıklama (HTML kullanılabilir)',
            'slug' => 'URL kısaltması',
            'status' => 'Durum',
            'options' => 'Seçenekler',
            'options-hint' => 'Her alana bir seçenek (en az 2 gerekli).',
            'options-min' => 'En az 2 seçenek gereklidir.',
            'created' => 'Anket başarıyla oluşturuldu.',
            'updated' => 'Anket başarıyla güncellendi.',
            'deleted' => 'Anket başarıyla silindi.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord\'u etkinleştir',

                'client-id' => [
                    'title' => 'Discord İstemci Kimliği',
                    'title-info' => 'Discord OAuth2 uygulamasının istemci kimliği (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Discord İstemci Gizli Anahtarı',
                    'title-info' => 'Discord OAuth2 uygulamasının istemci gizli anahtarı.',
                ],

                'redirect' => [
                    'title' => 'Discord Yönlendirme URL\'si',
                    'title-info' => 'Kayıtlı OAuth2 yönlendirme URL\'si. Oy vermek için anket geri arama URL\'sini kaydedin: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
