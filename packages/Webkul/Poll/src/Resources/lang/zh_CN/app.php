<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => '投票前请先验证您的电子邮箱。请选择一种方式：',
            'or' => '或',
            'email-label' => '您的邮箱',
            'send-code' => '发送验证码',
            'verification-code' => '验证码',
            'verify-code' => '验证',
            'resend-code' => '重新发送验证码',
            'code-sent-to' => '我们已向 :email 发送了6位数字验证码。请在下方输入以验证您的邮箱。',
            'voting-as' => '投票身份：',
            'not-you' => '不是您？',
            'newsletter-checkbox' => '将我加入邮件列表',
            'countdown-label' => '投票将在',

            'poll-ended' => '投票已结束。以下是结果！',
            'winner' => '获胜者',

            'countdown' => [
                'days' => '天',
                'hours' => '小时',
                'minutes' => '分钟',
                'seconds' => '秒',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => '想被通知谁赢了吗？',
            'newsletter-yes' => '好的，帮我订阅邮件列表！',
            'newsletter-yes-note' => '如果你订阅邮件列表，你在未来投票中的票数将<strong>翻倍</strong>！',
            'newsletter-no' => '不用了...',
            'newsletter-subscribed' => '由于你已订阅邮件列表，你的票数<strong>翻倍计算</strong>！',
            'submit-vote' => '提交投票',

            'code-sent' => '验证码已发送！请查收您的收件箱。',
            'code-already-sent' => '验证码已发送。请查收您的收件箱。',
            'code-invalid' => '验证码无效或已过期。',
            'email-verified' => '邮箱验证成功！',
            'verify-first' => '投票前请先验证您的邮箱。',
            'already-voted' => '您在此投票中已经投过票了。',
            'option-invalid' => '请选择一个有效的选项。',
            'vote-registered' => '您的投票已记录。谢谢！',
            'oauth-failed' => '身份验证失败，请重试。',
            'oauth-no-email' => '提供商未共享您的邮箱地址。',

            'verification-email' => [
                'subject' => '您的验证码',
                'intro' => '您正在为投票「:question」投票。请使用以下验证码验证您的邮箱：',
                'expires' => '此验证码将在15分钟后过期。如果您没有请求，请忽略此邮件。',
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
                'create-btn' => '创建投票',
            ],

            'create' => [
                'title' => '创建投票',
            ],

            'edit' => [
                'title' => '编辑投票',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => '问题',
                'slug' => 'URL 别名',
                'status' => '状态',
                'votes' => '票数',
            ],

            'save-btn' => '保存',
            'general' => '常规',
            'question' => '问题',
            'description' => '描述（允许HTML）',
            'slug' => 'URL 别名',
            'status' => '状态',
            'ends-at' => '结束日期',
            'options' => '选项',
            'options-hint' => '每个字段一个选项（至少需要2个）。',
            'options-min' => '至少需要2个选项。',
            'created' => '投票创建成功。',
            'updated' => '投票更新成功。',
            'deleted' => '投票删除成功。',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => '启用 Discord',

                'client-id' => [
                    'title' => 'Discord 客户端 ID',
                    'title-info' => 'Discord OAuth2 应用的客户端 ID（Discord 开发者门户）。',
                ],

                'client-secret' => [
                    'title' => 'Discord 客户端密钥',
                    'title-info' => 'Discord OAuth2 应用的客户端密钥。',
                ],

                'redirect' => [
                    'title' => 'Discord 重定向 URL',
                    'title-info' => '已注册的 OAuth2 重定向 URL。如需投票，请注册投票回调 URL：{url}/poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
