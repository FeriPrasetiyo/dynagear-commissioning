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
    Schema::create('visual_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('commissioning_report_id')->constrained()->onDelete('cascade');
        $table->string('application'); // e.g., Moving Floor Spreader Screw No. 2
        $table->string('merk_gearbox')->nullable();
        $table->string('type_gearbox')->nullable();
        $table->string('ratio')->nullable();
        $table->string('serial_gearbox')->nullable();
        $table->string('merk_motor')->nullable();
        $table->string('type_motor')->nullable();
        $table->string('power_kw')->nullable();
        $table->string('serial_motor')->nullable();
        $table->string('accessories')->nullable();
        
        // Foto dan Rekomendasi Unit
        $table->string('unit_image')->nullable();
        $table->string('finding_title_1')->nullable(); // e.g., Coupling Misalignment
        $table->string('finding_image_1')->nullable();
        $table->text('recommendation_1')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visual_reports');
    }
};
