<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('moisture'); // Menyimpan persentase kelembapan
            $table->boolean('pump_status'); // Menyimpan status pompa (0 mati, 1 nyala)
            $table->string('trigger_type'); // Mencatat alasan data disimpan ('time' atau 'event')
            $table->timestamps(); // Otomatis mencatat Jam dan Tanggal
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
