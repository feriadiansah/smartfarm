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
        Schema::create('device_settings', function (Blueprint $table) {
            $table->id();
            // Mode: 'otomatis' atau 'manual'
            $table->enum('mode', ['otomatis', 'manual'])->default('otomatis');

            // Status pompa manual: false (mati), true (nyala)
            $table->boolean('pump_status')->default(false);

            // Batas basah otomatis (misal: 80%). Bisa diubah dari web nanti!
            $table->integer('moisture_threshold')->default(80);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_settings');
    }
};
