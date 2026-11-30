<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('electromotors', function (Blueprint $table) {
            $table->id();
            $table->string('merk_motor');
            $table->string('type_motor')->nullable();
            $table->string('power_kw')->nullable();
            $table->string('serial_motor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electromotors');
    }
};