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
            $table->string('image_happy')->nullable()->after('result_html');
            $table->string('image_sad')->nullable()->after('image_happy');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poll_options', function (Blueprint $table) {
            $table->dropColumn(['image_happy', 'image_sad']);
        });
    }
};
