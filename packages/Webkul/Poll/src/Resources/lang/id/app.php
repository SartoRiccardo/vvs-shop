<?php

return [
    'shop' => [
        'poll' => [
            'verify-intro' => 'Untuk memberi suara, verifikasi email Anda terlebih dahulu. Pilih metode:',
            'or' => 'atau',
            'email-label' => 'Email Anda',
            'send-code' => 'Kirim kode verifikasi',
            'verification-code' => 'Kode verifikasi',
            'verify-code' => 'Verifikasi kode',
            'resend-code' => 'Kirim ulang kode',
            'code-sent-to' => 'Kami mengirim kode 6 digit ke :email. Masukkan di bawah untuk memverifikasi email Anda.',
            'voting-as' => 'Memberi suara sebagai',
            'not-you' => 'Bukan Anda?',
            'newsletter-checkbox' => 'Tambahkan saya ke daftar buletin',
            'countdown-label' => 'Poling berakhir dalam',
            'poll-ended' => 'Poling telah berakhir. Berikut hasilnya!',

            'winner' => 'Pemenang',

            'countdown' => [
                'days' => 'Hari',
                'hours' => 'Jam',
                'minutes' => 'Menit',
                'seconds' => 'Detik',
            ],
            'newsletter-plug-title' => 'Wanna know when other polls or plushies are released?',
            'newsletter-plug-subtitle' => 'If you subscribe to the newsletter, your vote will <strong>count double</strong> in future polls!',
            'newsletter-question' => 'Ingin diberi tahu siapa pemenangnya?',
            'newsletter-yes' => 'Ya, daftarkan saya ke buletin!',
            'newsletter-yes-note' => 'Jika Anda berlangganan buletin, suara Anda di poling mendatang <strong>dihitung dua kali</strong>!',
            'newsletter-no' => 'Tidak...',
            'newsletter-subscribed' => 'Karena Anda berlangganan buletin, suara Anda <strong>dihitung dua kali</strong>!',
            'submit-vote' => 'Kirim suara',

            'code-sent' => 'Kode verifikasi terkirim! Periksa kotak masuk Anda.',
            'code-already-sent' => 'Kode verifikasi sudah dikirim. Periksa kotak masuk Anda.',
            'code-invalid' => 'Kode verifikasi tidak valid atau kedaluwarsa.',
            'email-verified' => 'Email terverifikasi!',
            'verify-first' => 'Verifikasi email Anda sebelum memberi suara.',
            'already-voted' => 'Anda sudah memberi suara dalam poling ini.',
            'option-invalid' => 'Pilih opsi yang valid.',
            'vote-registered' => 'Suara Anda telah dicatat. Terima kasih!',
            'oauth-failed' => 'Autentikasi gagal. Coba lagi.',
            'oauth-no-email' => 'Penyedia tidak membagikan alamat email Anda.',

            'verification-email' => [
                'subject' => 'Kode verifikasi Anda',
                'intro' => 'Anda memberi suara dalam poling ":question". Gunakan kode di bawah untuk memverifikasi email Anda:',
                'expires' => 'Kode ini kedaluwarsa dalam 15 menit. Jika Anda tidak memintanya, abaikan email ini.',
            ],
        ],
    ],
    'admin' => [
        'acl' => [
            'polls' => 'Poling',
        ],

        'menu' => [
            'polls' => 'Poling',
        ],

        'polls' => [
            'index' => [
                'title' => 'Poling',
                'create-btn' => 'Buat poling',
            ],

            'create' => [
                'title' => 'Buat poling',
            ],

            'edit' => [
                'title' => 'Ubah poling',
            ],
            'datagrid' => [
                'id' => 'ID',
                'question' => 'Pertanyaan',
                'slug' => 'Slug URL',
                'status' => 'Status',
                'votes' => 'Suara',
            ],

            'save-btn' => 'Simpan',
            'general' => 'Umum',
            'question' => 'Pertanyaan',
            'description' => 'Deskripsi (HTML diizinkan)',
            'slug' => 'Slug URL',
            'status' => 'Status',
            'ends-at' => 'Tanggal berakhir',
            'options' => 'Opsi',
            'options-hint' => 'Satu opsi per bidang (minimal 2 wajib).',
            'options-min' => 'Minimal 2 opsi diperlukan.',
            'created' => 'Poling berhasil dibuat.',
            'updated' => 'Poling berhasil diperbarui.',
            'deleted' => 'Poling berhasil dihapus.',
        ],

        'configuration' => [
            'discord' => [
                'enable-discord' => 'Aktifkan Discord',

                'client-id' => [
                    'title' => 'Client ID Discord',
                    'title-info' => 'Client ID aplikasi OAuth2 Discord (Discord Developer Portal).',
                ],

                'client-secret' => [
                    'title' => 'Client Secret Discord',
                    'title-info' => 'Client Secret aplikasi OAuth2 Discord.',
                ],

                'redirect' => [
                    'title' => 'URL Pengalihan Discord',
                    'title-info' => 'URL pengalihan OAuth2 yang terdaftar. Untuk memberi suara, daftarkan URL callback poling: /poll/oauth/discord/callback',
                ],
            ],
        ],
    ],
];
