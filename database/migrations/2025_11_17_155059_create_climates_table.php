<?php
// 5026231175 create_climates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('climates', function (Blueprint $table) {
            $table->id('climateId'); // Primary Key
            // Pastikan tabel 'locations' sudah ada sebelumnya. Jika belum, hapus baris foreignId di bawah ini dulu.
            $table->foreignId('locationId')->constrained('locations', 'locationId')->onDelete('cascade');
            $table->double('rainfall_amount');
            $table->integer('rainy_days');
            $table->date('record_date'); // Untuk filter tanggal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('climates');
    }
};
