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
            // Custom HTML shown to the voter after they pick this option
            // (image, copy, whatever). Null falls back to the option image.
            $table->text('result_html')->nullable()->after('image');
        });

        Schema::table('poll_options', function (Blueprint $table) {
            $table->dropColumn('result_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poll_options', function (Blueprint $table) {
            $table->string('result_image')->nullable()->after('image');
        });

        Schema::table('poll_options', function (Blueprint $table) {
            $table->dropColumn('result_html');
        });
    }
};
