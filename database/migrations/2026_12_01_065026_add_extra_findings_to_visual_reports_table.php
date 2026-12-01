<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visual_reports', function (Blueprint $table) {
            $table->json('extra_findings')->nullable()->after('recommendation_2');
        });
    }

    public function down(): void
    {
        Schema::table('visual_reports', function (Blueprint $table) {
            $table->dropColumn('extra_findings');
        });
    }
};