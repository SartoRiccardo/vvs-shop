<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'ඡන්දය දීමට, පළමුව ඔබේ ඊමේල් සත්‍යාපනය කරන්න. ක්‍රමයක් තෝරන්න:',
            'or' => 'හෝ',
            'email-label' => 'ඔබේ ඊමේල්',
            'send-code' => 'සත්‍යාපන කේතය යවන්න',
            'verification-code' => 'සත්‍යාපන කේතය',
            'verify-code' => 'කේතය සත්‍යාපනය කරන්න',
            'resend-code' => 'කේතය නැවත යවන්න',
            'code-sent-to' => 'අපි :email වෙත ඉලක්කම් 6 ක කේතයක් යවා ඇත. ඔබේ ඊමේල් සත්‍යාපනයට පහතින් එය ඇතුළත් කරන්න.',
            'voting-as' => 'ඡන්දය දෙන්නේ',
            'not-you' => 'ඔබ නොවේද?',
            'newsletter-checkbox' => 'පුවත් ලිපිය ලැයිස්තුවට මා එකතු කරන්න',
            'countdown-label' => 'මත විමසීම අවසන් වන්නේ',

            'poll-ended' => 'මත විමසීම අවසන් විය. මෙන්න ප්‍රතිඵල!',
            'winner' => 'ජයග්‍රාහකයා',

            'countdown' => [
                'days' => 'දින',
                'hours' => 'පැය',
                'minutes' => 'මිනිත්තු',
                'seconds' => 'තත්පර',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'ජයග්‍රාහකයා දැනුම්දීමට ඔබ කැමතිද?',
            'newsletter-yes' => 'ඔව්, මා පුවත් ලිපියට එකතු කරන්න!',
            'newsletter-yes-note' => 'පුවත් ලිපියට එකතු වුවොත්, අනාගත මත විමසීම්වල ඔබේ ඡන්දය <strong>දෙගුණයක් ගණන් වේ</strong>!',
            'newsletter-no' => 'නැහැ...',
            'newsletter-subscribed' => 'ඔබ පුවත් ලිපියට එකතු වී ඇති නිසා, ඔබේ ඡන්දය <strong>දෙගුණයක් ගණන් වේ</strong>!',
            'submit-vote' => 'ඡන්දය යොමු කරන්න',

            'code-sent' => 'සත්‍යාපන කේතය යවා ඇත! ඔබේ එන ලිපි පිරික්සුම බලන්න.',
            'code-already-sent' => 'සත්‍යාපන කේතයක් දැනටමත් යවා ඇත. ඔබේ එන ලිපි පිරික්සුම බලන්න.',
            'code-invalid' => 'වලංගු නොවන හෝ කල් ඉකුත් වූ සත්‍යාපන කේතයකි.',
            'email-verified' => 'ඊමේල් සත්‍යාපිතයි!',
            'verify-first' => 'ඡන්දය දීමට පෙර කරුණාකර ඔබේ ඊමේල් සත්‍යාපනය කරන්න.',
            'already-voted' => 'ඔබ මෙම මත විමසීමේදී දැනටමත් ඡන්දය දී ඇත.',
            'option-invalid' => 'කරුණාකර වලංගු විකල්පයක් තෝරන්න.',
            'vote-registered' => 'ඔබේ ඡන්දය ලියාපදිංචි විය. ස්තූතියි!',
            'oauth-failed' => 'සත්‍යාපනය අසාර්ථක විය. නැවත උත්සාහ කරන්න.',
            'oauth-no-email' => 'සැපයෙකු ඔබේ ඊමේල් ලිපිනය බෙදාගෙන නොමැත.',

            'verification-email' => [
                'subject' => 'ඔබේ සත්‍යාපන කේතය',
                'intro' => 'ඔබ ":question" මත විමසීමේදී ඡන්දය දෙමින් සිටී. ඔබේ ඊමේල් සත්‍යාපනයට පහත කේතය භාවිත කරන්න:',
                'expires' => 'මෙම කේතය මිනිත්තු 15 කින් කල් ඉකුත් වේ. ඔබ එය ඉල්ලා නොසිටී නම්, මෙම ඊමේල් නොසලකන්න.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'මත විමසීම්',
        ],

        'menu' => [
            'polls' => 'මත විමසීම්',
        ],

        'polls' => [
            'index' => [
                'title' => 'මත විමසීම්',
                'create-btn' => 'මත විමසීමක් සාදන්න',
            ],

            'create' => [
                'title' => 'මත විමසීමක් සාදන්න',
            ],

            'edit' => [
                'title' => 'මත විමසීම සංස්කරණය කරන්න',
            ],
            'datagrid' => [
                'id' => 'හැඳුනුම',
                'question' => 'ප්‍රශ්නය',
                'slug' => 'URL ස්ලග්',
                'status' => 'තත්‍ත්වය',
                'votes' => 'ඡන්ද',
            ],

            'save-btn' => 'සුරකින්න',
            'general' => 'සාමාන්‍ය',
            'question' => 'ප්‍රශ්නය',
            'description' => 'විස්තරය (HTML අවසර)',
            'slug' => 'URL ස්ලග්',
            'status' => 'තත්‍ත්වය',
            'ends-at' => 'අවසන් දිනය',
            'options' => 'විකල්ප',
            'options-hint' => 'ක්ෂේත්‍රයකට විකල්පයක් (අවම වශයෙන් 2ක් අවශ්‍යයි).',
            'options-min' => 'අවම වශයෙන් විකල්ප 2ක් අවශ්‍ය වේ.',
            'created' => 'මත විමසීම සාර්ථකව සාදන ලදී.',
            'updated' => 'මත විමසීම සාර්ථකව යාවත්කාලීන කරන ලදී.',
            'deleted' => 'මත විමසීම සාර්ථකව මකා දමන ලදී.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord සබල කරන්න',

                'client-id' => [
                    'title' => 'Discord සේවාදායක හැඳුනුම',
                    'title-info' => 'Discord OAuth2 යෙදුමේ සේවාදායක හැඳුනුම (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Discord සේවාදායක රහස්‍ය යතුර',
                    'title-info' => 'Discord OAuth2 යෙදුමේ සේවාදායක රහස්‍ය යතුර.',
                ],

                'redirect' => [
                    'title' => 'Discord යළි යොමු URL',
                    'title-info' => 'ලියාපදිංචි OAuth2 යළි යොමු URL. ඡන්දය දීමට, මත විමසීමේ callback URL ලියාපදිංචි කරන්න: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
