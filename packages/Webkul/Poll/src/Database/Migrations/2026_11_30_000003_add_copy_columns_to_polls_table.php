<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Copy fields editable per poll. Null falls back to the package
     * translations (see Poll::copy()).
     */
    public const COLUMNS = [
        // Newsletter section
        'newsletter_question',
        'newsletter_yes',
        'newsletter_yes_note',
        'newsletter_no',
        'newsletter_subscribed_note',
        'submit_label',

        // Results / flashes
        'vote_registered',
        'already_voted',
        'verify_first',
        'option_invalid',

        // Email verification
        'verify_intro',
        'divider_label',
        'email_label',
        'send_code_label',
        'code_sent_to',
        'code_sent',
        'code_already_sent',
        'code_invalid',
        'email_verified',
        'code_label',
        'verify_code_label',
        'resend_code',
        'oauth_failed',
        'oauth_no_email',

        // Verification email
        'email_subject',
        'email_intro',
        'email_expires',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                $table->text($column)->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            $table->dropColumn(self::COLUMNS);
        });
    }
};
