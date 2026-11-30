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
        Schema::table('poll_options', function (Blueprint $table) {
            $table->string('image')->nullable()->after('label');
        });

        Schema::table('polls', function (Blueprint $table) {
            $table->text('description')->nullable()->after('question');
        });

        Schema::table('poll_votes', function (Blueprint $table) {
            $table->unsignedInteger('weight')->default(1)->after('channel_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poll_options', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('polls', function (Blueprint $table) {
            $table->text('description')->nullable()->after('question');
        });

        Schema::table('polls', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('poll_votes', function (Blueprint $table) {
            $table->dropColumn('weight');
        });
    }
};
