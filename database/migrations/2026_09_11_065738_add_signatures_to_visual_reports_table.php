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
        $table->string('dikerjakan_oleh_nama')->default('Nino Wananda');
        $table->string('dikerjakan_oleh_jabatan')->default('Product Support');
        $table->string('disetujui_oleh_nama')->default('Agus Rianto');
        $table->string('disetujui_oleh_jabatan')->default('Mill Manager');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visual_reports', function (Blueprint $table) {
            //
        });
    }
};
