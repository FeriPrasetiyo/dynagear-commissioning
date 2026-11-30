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
    Schema::create('report_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('commissioning_report_id')->constrained()->onDelete('cascade');
        $table->string('station_description'); // e.g., Empty Bunch Shredded Conveyor No. 1
        $table->string('serial_number');
        $table->string('ratio')->nullable();
        $table->string('alignment_output')->nullable();
        $table->string('alignment_input')->nullable();
        $table->string('temp_c')->nullable();
        $table->string('oil_qty_l')->nullable();
        $table->string('acc_output')->nullable();
        $table->string('acc_input')->nullable();
        $table->string('power_kw')->nullable();
        $table->string('volt_rs')->nullable();
        $table->string('volt_st')->nullable();
        $table->string('volt_tr')->nullable();
        $table->string('current_load_a')->nullable();
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_items');
    }
};
