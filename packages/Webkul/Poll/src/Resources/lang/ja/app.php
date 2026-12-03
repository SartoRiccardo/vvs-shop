<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => '投票するには、まずメールアドレスを認証してください。方法を選択してください:',
            'or' => 'または',
            'email-label' => 'メールアドレス',
            'send-code' => '認証コードを送信',
            'verification-code' => '認証コード',
            'verify-code' => 'コードを認証',
            'resend-code' => 'コードを再送信',
            'code-sent-to' => ':email に6桁のコードを送信しました。メールアドレスを認証するには、以下に入力してください。',
            'voting-as' => '投票者:',
            'not-you' => '違う場合は',
            'newsletter-checkbox' => 'ニュースレターリストに追加する',
            'countdown-label' => '投票はあと',
            'poll-ended' => '投票は終了しました。結果はこちら！',

            'winner' => '勝者',

            'countdown' => [
                'days' => '日',
                'hours' => '時間',
                'minutes' => '分',
                'seconds' => '秒',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => '誰が勝つか通知を受け取りますか？',
            'newsletter-yes' => 'はい、ニュースレターに登録してください！',
            'newsletter-yes-note' => 'ニュースレターに登録すると、今後の投票であなたの票は<strong>2倍</strong>になります！',
            'newsletter-no' => 'いいえ...',
            'newsletter-subscribed' => 'ニュースレター登録済みのため、あなたの票は<strong>2倍</strong>としてカウントされます！',
            'submit-vote' => '投票を送信',

            'code-sent' => '認証コードを送信しました！受信箱を確認してください。',
            'code-already-sent' => '認証コードはすでに送信されています。受信箱を確認してください。',
            'code-invalid' => '認証コードが無効か、有効期限が切れています。',
            'email-verified' => 'メールアドレスが認証されました！',
            'verify-first' => '投票する前に、メールアドレスを認証してください。',
            'already-voted' => 'この投票ではすでに投票済みです。',
            'option-invalid' => '有効な選択肢を選んでください。',
            'vote-registered' => '投票が記録されました。ありがとうございます！',
            'oauth-failed' => '認証に失敗しました。もう一度お試しください。',
            'oauth-no-email' => 'プロバイダーがメールアドレスを共有しませんでした。',

            'verification-email' => [
                'subject' => '認証コード',
                'intro' => '「:question」の投票に参加しています。メールアドレスを認証するには、以下のコードを使用してください:',
                'expires' => 'このコードは15分で失効します。ご自身でリクエストしていない場合は、このメールは無視してください。',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => '投票',
        ],

        'menu' => [
            'polls' => '投票',
        ],

        'polls' => [
            'index' => [
                'title' => '投票',
                'create-btn' => '投票を作成',
            ],

            'create' => [
                'title' => '投票を作成',
            ],

            'edit' => [
                'title' => '投票を編集',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => '質問',
                'slug' => 'URLスラッグ',
                'status' => 'ステータス',
                'votes' => '投票数',
            ],

            'save-btn' => '保存',
            'general' => '一般',
            'question' => '質問',
            'description' => '説明（HTML可）',
            'slug' => 'URLスラッグ',
            'status' => 'ステータス',
            'ends-at' => '終了日',
            'options' => '選択肢',
            'options-hint' => '1フィールドに1つの選択肢（2つ以上必須）。',
            'options-min' => '2つ以上の選択肢が必要です。',
            'created' => '投票を作成しました。',
            'updated' => '投票を更新しました。',
            'deleted' => '投票を削除しました。',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Discordを有効にする',

                'client-id' => [
                    'title' => 'Discord クライアントID',
                    'title-info' => 'Discord OAuth2 アプリのクライアントID（Discord Developer Portal）。',
                ],

                'client-secret' => [
                    'title' => 'Discord クライアントシークレット',
                    'title-info' => 'Discord OAuth2 アプリのクライアントシークレット。',
                ],

                'redirect' => [
                    'title' => 'Discord リダイレクトURL',
                    'title-info' => '登録済みの OAuth2 リダイレクトURL。投票には投票用コールバックURLを登録してください: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
