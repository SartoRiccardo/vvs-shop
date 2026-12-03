<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'برای رأی دادن، ابتدا ایمیل خود را تأیید کنید. یک روش را انتخاب کنید:',
            'or' => 'یا',
            'email-label' => 'ایمیل شما',
            'send-code' => 'ارسال کد تأیید',
            'verification-code' => 'کد تأیید',
            'verify-code' => 'تأیید کد',
            'resend-code' => 'ارسال مجدد کد',
            'code-sent-to' => 'ما یک کد ۶ رقمی به :email ارسال کردیم. برای تأیید ایمیل، آن را در زیر وارد کنید.',
            'voting-as' => 'رأی دادن به عنوان',
            'not-you' => 'شما نیستید؟',
            'newsletter-checkbox' => 'مرا به فهرست خبرنامه اضافه کن',
            'countdown-label' => 'نظرسنجی تا',

            'poll-ended' => 'این نظرسنجی به پایان رسیده است. این هم نتایج!',
            'winner' => 'برنده',

            'countdown' => [
                'days' => 'روز',
                'hours' => 'ساعت',
                'minutes' => 'دقیقه',
                'seconds' => 'ثانیه',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'آیا می‌خواهید از نتیجه باخبر شوید؟',
            'newsletter-yes' => 'بله، مرا در خبرنامه عضو کن!',
            'newsletter-yes-note' => 'اگر در خبرنامه عضو شوید، رأی شما در نظرسنجی‌های بعدی <strong>دو برابر محاسبه می‌شود</strong>!',
            'newsletter-no' => 'نه...',
            'newsletter-subscribed' => 'چون در خبرنامه عضو هستید، رأی شما <strong>دو برابر محاسبه می‌شود</strong>!',
            'submit-vote' => 'ثبت رأی',

            'code-sent' => 'کد تأیید ارسال شد! صندوق ورودی خود را بررسی کنید.',
            'code-already-sent' => 'کد تأیید قبلاً ارسال شده است. صندوق ورودی خود را بررسی کنید.',
            'code-invalid' => 'کد تأیید نامعتبر یا منقضی شده است.',
            'email-verified' => 'ایمیل تأیید شد!',
            'verify-first' => 'لطفاً قبل از رأی دادن، ایمیل خود را تأیید کنید.',
            'already-voted' => 'شما قبلاً در این نظرسنجی رأی داده‌اید.',
            'option-invalid' => 'لطفاً یک گزینه معتبر انتخاب کنید.',
            'vote-registered' => 'رأی شما ثبت شد. متشکریم!',
            'oauth-failed' => 'احراز هویت ناموفق بود. دوباره تلاش کنید.',
            'oauth-no-email' => 'سرویس‌دهنده ایمیل شما را به اشتراک نگذاشت.',

            'verification-email' => [
                'subject' => 'کد تأیید شما',
                'intro' => 'شما در نظرسنجی «:question» رأی می‌دهید. برای تأیید ایمیل از کد زیر استفاده کنید:',
                'expires' => 'این کد پس از ۱۵ دقیقه منقضی می‌شود. اگر آن را درخواست نکرده‌اید، این ایمیل را نادیده بگیرید.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'نظرسنجی‌ها',
        ],

        'menu' => [
            'polls' => 'نظرسنجی‌ها',
        ],

        'polls' => [
            'index' => [
                'title' => 'نظرسنجی‌ها',
                'create-btn' => 'ایجاد نظرسنجی',
            ],

            'create' => [
                'title' => 'ایجاد نظرسنجی',
            ],

            'edit' => [
                'title' => 'ویرایش نظرسنجی',
            ],
            'datagrid' => [
                'id' => 'شناسه',
                'question' => 'سؤال',
                'slug' => 'نامک URL',
                'status' => 'وضعیت',
                'votes' => 'آرا',
            ],

            'save-btn' => 'ذخیره',
            'general' => 'عمومی',
            'question' => 'سؤال',
            'description' => 'توضیحات (HTML مجاز است)',
            'slug' => 'نامک URL',
            'status' => 'وضعیت',
            'ends-at' => 'تاریخ پایان',
            'options' => 'گزینه‌ها',
            'options-hint' => 'هر فیلد یک گزینه (حداقل ۲ گزینه لازم است).',
            'options-min' => 'حداقل ۲ گزینه لازم است.',
            'created' => 'نظرسنجی با موفقیت ایجاد شد.',
            'updated' => 'نظرسنجی با موفقیت به‌روزرسانی شد.',
            'deleted' => 'نظرسنجی با موفقیت حذف شد.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'فعال‌سازی Discord',

                'client-id' => [
                    'title' => 'شناسه کلاینت Discord',
                    'title-info' => 'شناسه کلاینت برنامه OAuth2 دیسکورد (پورتال توسعه‌دهندگان Discord).',
                ],

                'client-secret' => [
                    'title' => 'رمز کلاینت Discord',
                    'title-info' => 'رمز کلاینت برنامه OAuth2 دیسکورد.',
                ],

                'redirect' => [
                    'title' => 'آدرس بازگردانی Discord',
                    'title-info' => 'آدرس بازگردانی OAuth2 ثبت‌شده. برای رأی دادن، آدرس بازگشت نظرسنجی را ثبت کنید: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
