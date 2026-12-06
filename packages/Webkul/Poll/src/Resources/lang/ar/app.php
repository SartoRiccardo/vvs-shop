<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'للتصويت، يجب أولاً تأكيد بريدك الإلكتروني. اختر طريقة:',
            'or' => 'أو',
            'email-label' => 'بريدك الإلكتروني',
            'send-code' => 'إرسال رمز التحقق',
            'verification-code' => 'رمز التحقق',
            'verify-code' => 'تأكيد الرمز',
            'resend-code' => 'إعادة إرسال الرمز',
            'code-sent-to' => 'أرسلنا رمزاً من 6 أرقام إلى :email. أدخله أدناه لتأكيد بريدك الإلكتروني.',
            'voting-as' => 'تصويت باسم',
            'not-you' => 'لست أنت؟',
            'newsletter-checkbox' => 'أضفني إلى قائمة النشرة البريدية',
            'countdown-label' => 'ينتهي الاستطلاع بعد',

            'poll-ended' => 'انتهى هذا الاستطلاع. إليك النتائج!',
            'winner' => 'الفائز',

            'countdown' => [
                'days' => 'أيام',
                'hours' => 'ساعات',
                'minutes' => 'دقائق',
                'seconds' => 'ثوان',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'هل تود أن تُخطَر بمن يفوز؟',
            'newsletter-yes' => 'نعم، اشترك في النشرة البريدية!',
            'newsletter-yes-note' => 'إذا اشتركت في النشرة البريدية، فسيُحتسب صوتك <strong>ضعفين</strong> في الاستطلاعات القادمة!',
            'newsletter-no' => 'لا...',
            'newsletter-subscribed' => 'بما أنك مشترك في النشرة البريدية، يُحتسب صوتك <strong>ضعفين</strong>!',
            'submit-vote' => 'إرسال التصويت',

            'code-sent' => 'تم إرسال رمز التحقق! تحقق من صندوق الوارد.',
            'code-already-sent' => 'تم إرسال رمز التحقق بالفعل. تحقق من صندوق الوارد.',
            'code-invalid' => 'رمز التحقق غير صالح أو منتهي الصلاحية.',
            'email-verified' => 'تم تأكيد البريد الإلكتروني!',
            'verify-first' => 'يرجى تأكيد بريدك الإلكتروني قبل التصويت.',
            'already-voted' => 'لقد صوّتت بالفعل في هذا الاستطلاع.',
            'option-invalid' => 'يرجى اختيار خيار صالح.',
            'vote-registered' => 'تم تسجيل صوتك. شكراً!',
            'oauth-failed' => 'فشلت المصادقة. حاول مرة أخرى.',
            'oauth-no-email' => 'لم يشارك مقدم الخدمة بريدك الإلكتروني.',

            'verification-email' => [
                'subject' => 'رمز التحقق الخاص بك',
                'intro' => 'أنت تصوّت في الاستطلاع «:question». استخدم الرمز أدناه لتأكيد بريدك الإلكتروني:',
                'expires' => 'تنتهي صلاحية هذا الرمز بعد 15 دقيقة. إذا لم تطلبه، فتجاهل هذه الرسالة.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'استطلاعات الرأي',
        ],

        'menu' => [
            'polls' => 'استطلاعات الرأي',
        ],

        'polls' => [
            'index' => [
                'title' => 'استطلاعات الرأي',
                'create-btn' => 'إنشاء استطلاع',
            ],

            'create' => [
                'title' => 'إنشاء استطلاع',
            ],

            'edit' => [
                'title' => 'تعديل الاستطلاع',
            ],
            'datagrid' => [
                'id' => 'المعرف',
                'question' => 'السؤال',
                'slug' => 'الرابط المختصر',
                'status' => 'الحالة',
                'votes' => 'الأصوات',
            ],

            'save-btn' => 'حفظ',
            'general' => 'عام',
            'question' => 'السؤال',
            'description' => 'الوصف (يسمح بـ HTML)',
            'slug' => 'الرابط المختصر',
            'status' => 'الحالة',
            'ends-at' => 'تاريخ الانتهاء',
            'options' => 'الخيارات',
            'options-hint' => 'خيار واحد لكل حقل (مطلوب خياران على الأقل).',
            'options-min' => 'مطلوب خياران على الأقل.',
            'created' => 'تم إنشاء الاستطلاع بنجاح.',
            'updated' => 'تم تحديث الاستطلاع بنجاح.',
            'deleted' => 'تم حذف الاستطلاع بنجاح.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'تمكين Discord',

                'client-id' => [
                    'title' => 'معرف عميل Discord',
                    'title-info' => 'معرف عميل تطبيق OAuth2 الخاص بديسكورد (بوابة مطوري Discord).',
                ],

                'client-secret' => [
                    'title' => 'سر عميل Discord',
                    'title-info' => 'سر عميل تطبيق OAuth2 الخاص بديسكورد.',
                ],

                'redirect' => [
                    'title' => 'عنوان URL لإعادة التوجيه الخاص بـ Discord',
                    'title-info' => 'عنوان URL لإعادة التوجيه المسجل في OAuth2. للتصويت، سجل عنوان URL الخاص باستدعاء الاستطلاع: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
