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
        Schema::create('robots', function (Blueprint $table) {
            $table->id();$table->string('name'); // Contoh: "Arm 4-Axis Unit A"
            $table->string('serial_number')->unique(); // Contoh: "ESP32-ROBO-001"
            $table->enum('status', ['Connected', 'Disconnected', 'Maintenance'])->default('Disconnected');$table->integer('battery_or_power')->default(100); // Daya / Watt
            $table->text('description')->nullable();$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('robots');
    }
};