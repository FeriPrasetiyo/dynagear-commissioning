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
        Schema::table('visual_reports', function (Blueprint $table) {
            $table->string('finding_title_2')->nullable()->after('recommendation_1');
            $table->string('finding_image_2')->nullable()->after('finding_title_2');
            $table->text('recommendation_2')->nullable()->after('finding_image_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visual_reports', function (Blueprint $table) {
            $table->dropColumn(['finding_title_2', 'finding_image_2', 'recommendation_2']);
        });
    }
};
