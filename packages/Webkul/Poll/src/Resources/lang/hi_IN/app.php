<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'वोट करने के लिए, पहले अपना ईमेल सत्यापित करें। एक विधि चुनें:',
            'or' => 'या',
            'email-label' => 'आपका ईमेल',
            'send-code' => 'सत्यापन कोड भेजें',
            'verification-code' => 'सत्यापन कोड',
            'verify-code' => 'कोड सत्यापित करें',
            'resend-code' => 'कोड फिर से भेजें',
            'code-sent-to' => 'हमने :email पर 6 अंकों का कोड भेजा है। अपना ईमेल सत्यापित करने के लिए उसे नीचे दर्ज करें।',
            'voting-as' => 'वोट दे रहे हैं',
            'not-you' => 'आप नहीं हैं?',
            'newsletter-checkbox' => 'मुझे न्यूज़लेटर सूची में जोड़ें',
            'countdown-label' => 'पोल समाप्त होगा',
            'poll-ended' => 'पोल समाप्त हो गया। यहाँ परिणाम हैं!',

            'winner' => 'विजेता',

            'countdown' => [
                'days' => 'दिन',
                'hours' => 'घंटे',
                'minutes' => 'मिनट',
                'seconds' => 'सेकंड',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'क्या आप बताया जाना चाहेंगे कि कौन जीता?',
            'newsletter-yes' => 'हाँ, मुझे न्यूज़लेटर में जोड़ें!',
            'newsletter-yes-note' => 'अगर आप न्यूज़लेटर की सदस्यता लेते हैं, तो भविष्य के पोल में आपका वोट <strong>दोगुना गिना जाएगा</strong>!',
            'newsletter-no' => 'नहीं...',
            'newsletter-subscribed' => 'चूंकि आप न्यूज़लेटर के सदस्य हैं, आपका वोट <strong>दोगुना गिना जाता है</strong>!',
            'submit-vote' => 'वोट सबमिट करें',

            'code-sent' => 'सत्यापन कोड भेजा गया! अपना इनबॉक्स देखें।',
            'code-already-sent' => 'सत्यापन कोड पहले ही भेजा जा चुका है। अपना इनबॉक्स देखें।',
            'code-invalid' => 'अमान्य या समाप्त हो चुका सत्यापन कोड।',
            'email-verified' => 'ईमेल सत्यापित!',
            'verify-first' => 'कृपया वोट करने से पहले अपना ईमेल सत्यापित करें।',
            'already-voted' => 'आपने इस पोल में पहले ही वोट दे दिया है।',
            'option-invalid' => 'कृपया एक मान्य विकल्प चुनें।',
            'vote-registered' => 'आपका वोट दर्ज हो गया। धन्यवाद!',
            'oauth-failed' => 'प्रमाणीकरण विफल रहा। फिर से प्रयास करें।',
            'oauth-no-email' => 'प्रदाता ने आपका ईमेल पता साझा नहीं किया।',

            'verification-email' => [
                'subject' => 'आपका सत्यापन कोड',
                'intro' => 'आप पोल ":question" में वोट कर रहे हैं। अपना ईमेल सत्यापित करने के लिए नीचे दिया कोड उपयोग करें:',
                'expires' => 'यह कोड 15 मिनट में समाप्त हो जाएगा। यदि आपने इसका अनुरोध नहीं किया है, तो इस ईमेल को अनदेखा करें।',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'पोल',
        ],

        'menu' => [
            'polls' => 'पोल',
        ],

        'polls' => [
            'index' => [
                'title' => 'पोल',
                'create-btn' => 'पोल बनाएं',
            ],

            'create' => [
                'title' => 'पोल बनाएं',
            ],

            'edit' => [
                'title' => 'पोल संपादित करें',
            ],
            'datagrid' => [
                'id' => 'आईडी',
                'question' => 'प्रश्न',
                'slug' => 'URL स्लग',
                'status' => 'स्थिति',
                'votes' => 'वोट',
            ],

            'save-btn' => 'सहेजें',
            'general' => 'सामान्य',
            'question' => 'प्रश्न',
            'description' => 'विवरण (HTML की अनुमति है)',
            'slug' => 'URL स्लग',
            'status' => 'स्थिति',
            'ends-at' => 'समाप्ति तिथि',
            'options' => 'विकल्प',
            'options-hint' => 'प्रति फ़ील्ड एक विकल्प (कम से कम 2 आवश्यक)।',
            'options-min' => 'कम से कम 2 विकल्प आवश्यक हैं।',
            'created' => 'पोल सफलतापूर्वक बनाया गया।',
            'updated' => 'पोल सफलतापूर्वक अपडेट किया गया।',
            'deleted' => 'पोल सफलतापूर्वक हटाया गया।',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord सक्षम करें',

                'client-id' => [
                    'title' => 'Discord क्लाइंट आईडी',
                    'title-info' => 'Discord OAuth2 ऐप की क्लाइंट आईडी (Discord Developer Portal)।',
                ],

                'client-secret' => [
                    'title' => 'Discord क्लाइंट सीक्रेट',
                    'title-info' => 'Discord OAuth2 ऐप का क्लाइंट सीक्रेट।',
                ],

                'redirect' => [
                    'title' => 'Discord रीडायरेक्ट URL',
                    'title-info' => 'पंजीकृत OAuth2 रीडायरेक्ट URL। वोट करने के लिए पोल कॉलबैक URL पंजीकृत करें: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
