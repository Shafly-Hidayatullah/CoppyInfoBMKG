<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('climates', function (Blueprint $table) {
            $table->id('climateId');

            // Perbaikan: Syntax lebih ringkas & aman
            // Pastikan tabel 'locations' sudah dibuat sebelumnya
            $table->foreignId('locationId')
                  ->constrained('locations', 'locationId') // Referensi ke tabel locations kolom locationId
                  ->onDelete('cascade');

            $table->float('rainfall_amount');
            $table->integer('rainy_days');
            $table->date('record_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('climates');
    }
};
