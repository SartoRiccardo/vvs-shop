<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'כדי להצביע, עליך תחילה לאמת את כתובת האימייל שלך. בחר שיטה:',
            'or' => 'או',
            'email-label' => 'האימייל שלך',
            'send-code' => 'שלח קוד אימות',
            'verification-code' => 'קוד אימות',
            'verify-code' => 'אימות הקוד',
            'resend-code' => 'שלח את הקוד שוב',
            'code-sent-to' => 'שלחנו קוד בן 6 ספרות אל :email. הזן אותו למטה כדי לאמת את כתובת האימייל.',
            'voting-as' => 'מצביע/ה בשם',
            'not-you' => 'לא את/ה?',
            'newsletter-checkbox' => 'הוסיפו אותי לרשימת הניוזלטר',
            'countdown-label' => 'הסקר מסתיים בעוד',

            'poll-ended' => 'הסקר הסתיים. הנה התוצאות!',
            'winner' => 'מנצח',

            'countdown' => [
                'days' => 'ימים',
                'hours' => 'שעות',
                'minutes' => 'דקות',
                'seconds' => 'שניות',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'רוצה לדעת מי ניצח?',
            'newsletter-yes' => 'כן, רשמו אותי לניוזלטר!',
            'newsletter-yes-note' => 'אם תירשמו לניוזלטר, ההצבעה שלכם בסקרים הבאים תיספר <strong>פי שניים</strong>!',
            'newsletter-no' => 'לא...',
            'newsletter-subscribed' => 'מכיוון שאתם רשומים לניוזלטר, ההצבעה שלכם <strong>נספרת פי שניים</strong>!',
            'submit-vote' => 'שליחת ההצבעה',

            'code-sent' => 'קוד האימות נשלח! בדוק/י את תיבת הדואר הנכנס.',
            'code-already-sent' => 'קוד אימות כבר נשלח. בדוק/י את תיבת הדואר הנכנס.',
            'code-invalid' => 'קוד אימות לא תקף או שפג תוקפו.',
            'email-verified' => 'כתובת האימייל אומתה!',
            'verify-first' => 'נא לאמת את כתובת האימייל לפני ההצבעה.',
            'already-voted' => 'כבר הצבעת בסקר הזה.',
            'option-invalid' => 'נא לבחור באפשרות תקפה.',
            'vote-registered' => 'ההצבעה שלך נרשמה. תודה!',
            'oauth-failed' => 'האימות נכשל. נסה/י שוב.',
            'oauth-no-email' => 'ספק השירות לא שיתף את כתובת האימייל שלך.',

            'verification-email' => [
                'subject' => 'קוד האימות שלך',
                'intro' => 'את/המצביע/ה בסקר „:question“. השתמש/י בקוד למטה כדי לאמת את כתובת האימייל:',
                'expires' => 'תוקף הקוד פג בעוד 15 דקות. אם לא ביקשת אותו, התעלם/י מהאימייל הזה.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'סקרים',
        ],

        'menu' => [
            'polls' => 'סקרים',
        ],

        'polls' => [
            'index' => [
                'title' => 'סקרים',
                'create-btn' => 'צור סקר',
            ],

            'create' => [
                'title' => 'צור סקר',
            ],

            'edit' => [
                'title' => 'ערוך סקר',
            ],
            'datagrid' => [
                'id' => 'מזהה',
                'question' => 'שאלה',
                'slug' => 'כתובת URL מקוצרת',
                'status' => 'סטטוס',
                'votes' => 'הצבעות',
            ],

            'save-btn' => 'שמור',
            'general' => 'כללי',
            'question' => 'שאלה',
            'description' => 'תיאור (HTML מותר)',
            'slug' => 'כתובת URL מקוצרת',
            'status' => 'סטטוס',
            'ends-at' => 'תאריך סיום',
            'options' => 'אפשרויות',
            'options-hint' => 'אפשרות אחת לכל שדה (נדרשות לפחות 2).',
            'options-min' => 'נדרשות לפחות 2 אפשרויות.',
            'created' => 'הסקר נוצר בהצלחה.',
            'updated' => 'הסקר עודכן בהצלחה.',
            'deleted' => 'הסקר נמחק בהצלחה.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'הפעלת Discord',

                'client-id' => [
                    'title' => 'מזהה לקוח של Discord',
                    'title-info' => 'מזהה לקוח של אפליקציית OAuth2 של Discord (פורטל המפתחים של Discord).',
                ],

                'client-secret' => [
                    'title' => 'סוד לקוח של Discord',
                    'title-info' => 'סוד לקוח של אפליקציית OAuth2 של Discord.',
                ],

                'redirect' => [
                    'title' => 'כתובת הפניה של Discord',
                    'title-info' => 'כתובת הפניה רשומה ב-OAuth2. להצבעה בסקרים, רשמו את כתובת ה-callback של הסקר: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
