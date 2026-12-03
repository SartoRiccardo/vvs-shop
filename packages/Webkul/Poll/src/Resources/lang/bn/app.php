<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'ভোট দিতে হলে প্রথমে আপনার ইমেল যাচাই করুন। একটি পদ্ধতি বেছে নিন:',
            'or' => 'অথবা',
            'email-label' => 'আপনার ইমেল',
            'send-code' => 'যাচাই কোড পাঠান',
            'verification-code' => 'যাচাই কোড',
            'verify-code' => 'কোড যাচাই করুন',
            'resend-code' => 'কোড আবার পাঠান',
            'code-sent-to' => 'আমরা :email-এ ৬ সংখ্যার একটি কোড পাঠিয়েছি। আপনার ইমেল যাচাই করতে নিচে লিখুন।',
            'voting-as' => 'ভোট দিচ্ছেন',
            'not-you' => 'আপনি নন?',
            'newsletter-checkbox' => 'নিউজলেটার তালিকায় আমাকে যোগ করুন',
            'countdown-label' => 'পোল শেষ হবে',

            'poll-ended' => 'পোল শেষ হয়েছে। এখানে ফলাফল!',
            'winner' => 'বিজয়ী',

            'countdown' => [
                'days' => 'দিন',
                'hours' => 'ঘন্টা',
                'minutes' => 'মিনিট',
                'seconds' => 'সেকেন্ড',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'কে জিতেছে জানতে চান?',
            'newsletter-yes' => 'হ্যাঁ, আমাকে নিউজলেটারে যোগ করুন!',
            'newsletter-yes-note' => 'নিউজলেটারে সদস্যতা নিলে ভবিষ্যতের পোলে আপনার ভোট <strong>দ্বিগুণ গণনা হবে</strong>!',
            'newsletter-no' => 'না...',
            'newsletter-subscribed' => 'যেহেতু আপনি নিউজলেটারে সদস্য, আপনার ভোট <strong>দ্বিগুণ গণনা হয়</strong>!',
            'submit-vote' => 'ভোট জমা দিন',

            'code-sent' => 'যাচাই কোড পাঠানো হয়েছে! আপনার ইনবক্স দেখুন।',
            'code-already-sent' => 'যাচাই কোড ইতিমধ্যেই পাঠানো হয়েছে। আপনার ইনবক্স দেখুন।',
            'code-invalid' => 'অবৈধ বা মেয়াদোত্তীর্ণ যাচাই কোড।',
            'email-verified' => 'ইমেল যাচাই হয়েছে!',
            'verify-first' => 'ভোট দেওয়ার আগে অনুগ্রহ করে আপনার ইমেল যাচাই করুন।',
            'already-voted' => 'আপনি এই পোলে ইতিমধ্যেই ভোট দিয়েছেন।',
            'option-invalid' => 'অনুগ্রহ করে একটি বৈধ বিকল্প নির্বাচন করুন।',
            'vote-registered' => 'আপনার ভোট নথিভুক্ত হয়েছে। ধন্যবাদ!',
            'oauth-failed' => 'প্রমাণীকরণ ব্যর্থ হয়েছে। আবার চেষ্টা করুন।',
            'oauth-no-email' => 'প্রদানকারী আপনার ইমেল ঠিকানা শেয়ার করেনি।',

            'verification-email' => [
                'subject' => 'আপনার যাচাই কোড',
                'intro' => 'আপনি ":question" পোলে ভোট দিচ্ছেন। আপনার ইমেল যাচাই করতে নিচের কোডটি ব্যবহার করুন:',
                'expires' => 'এই কোডটি ১৫ মিনিটের মধ্যে মেয়াদ শেষ হবে। আপনি যদি এটি চান না হয়ে থাকলে এই ইমেল উপেক্ষা করুন।',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'পোল',
        ],

        'menu' => [
            'polls' => 'পোল',
        ],

        'polls' => [
            'index' => [
                'title' => 'পোল',
                'create-btn' => 'পোল তৈরি করুন',
            ],

            'create' => [
                'title' => 'পোল তৈরি করুন',
            ],

            'edit' => [
                'title' => 'পোল সম্পাদনা করুন',
            ],
            'datagrid' => [
                'id' => 'আইডি',
                'question' => 'প্রশ্ন',
                'slug' => 'URL স্লাগ',
                'status' => 'স্থিতি',
                'votes' => 'ভোট',
            ],

            'save-btn' => 'সংরক্ষণ করুন',
            'general' => 'সাধারণ',
            'question' => 'প্রশ্ন',
            'description' => 'বিবরণ (HTML অনুমোদিত)',
            'slug' => 'URL স্লাগ',
            'status' => 'স্থিতি',
            'ends-at' => 'শেষ তারিখ',
            'options' => 'বিকল্প',
            'options-hint' => 'প্রতি ফিল্ডে একটি বিকল্প (কমপক্ষে ২টি প্রয়োজন)।',
            'options-min' => 'কমপক্ষে ২টি বিকল্প প্রয়োজন।',
            'created' => 'পোল সফলভাবে তৈরি হয়েছে।',
            'updated' => 'পোল সফলভাবে আপডেট হয়েছে।',
            'deleted' => 'পোল সফলভাবে মুছে ফেলা হয়েছে।',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discord সক্রিয় করুন',

                'client-id' => [
                    'title' => 'Discord ক্লায়েন্ট আইডি',
                    'title-info' => 'Discord OAuth2 অ্যাপের ক্লায়েন্ট আইডি (Discord Developer Portal)।',
                ],

                'client-secret' => [
                    'title' => 'Discord ক্লায়েন্ট সিক্রেট',
                    'title-info' => 'Discord OAuth2 অ্যাপের ক্লায়েন্ট সিক্রেট।',
                ],

                'redirect' => [
                    'title' => 'Discord রিডাইরেক্ট URL',
                    'title-info' => 'নিবন্ধিত OAuth2 রিডাইরেক্ট URL। ভোট দিতে পোল কলব্যাক URL নিবন্ধন করুন: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
