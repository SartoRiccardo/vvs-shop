<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            $table->text('newsletter_plug_title')->nullable()->after('newsletter_no');
            $table->text('newsletter_plug_subtitle')->nullable()->after('newsletter_plug_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            $table->dropColumn(['newsletter_plug_title', 'newsletter_plug_subtitle']);
        });
    }
};
