<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('satellite_imageries', function (Blueprint $table) {
            $table->id('imageryId'); // Primary Key sesuai doc
            // Pastikan tabel locations sudah ada
            $table->foreignId('locationId')->constrained('locations', 'locationId')->onDelete('cascade');
            $table->double('temperature_surface'); // Sesuai doc: visualisasi suhu
            $table->dateTime('recorded_at'); // Representasi Timestamp
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('satellite_imageries');
    }
};
