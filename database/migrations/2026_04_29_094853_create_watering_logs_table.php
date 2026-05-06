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
        Schema::create('watering_logs', function (Blueprint $table) {
            $table->id();
            // Nyatet kelembapan saat itu (0-100%)
            $table->integer('moisture_level');

            // Nyatet apakah saat itu pompa lagi nyiram atau nggak
            $table->boolean('is_watering');

            // created_at akan otomatis nyatet TANGGAL dan JAM kejadian
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watering_logs');
    }
};
