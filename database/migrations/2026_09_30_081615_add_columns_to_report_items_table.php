<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_items', function (Blueprint $table) {
            $table->string('deskripsi')->nullable();
            $table->string('type_gearbox')->nullable();
            $table->string('station')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('report_items', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'type_gearbox', 'station']);
        });
    }
};
