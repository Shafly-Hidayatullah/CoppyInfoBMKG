<?php
// 5026231175 create_weather_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weathers', function (Blueprint $table) {
            $table->id('weatherId');
            // Pastikan tabel 'locations' sudah ada
            $table->foreignId('locationId')->constrained('locations', 'locationId')->onDelete('cascade');
            $table->double('temperature');
            $table->double('humidity');
            $table->double('wind_speed');
            $table->string('weather_condition');
            $table->string('weather_icon')->nullable();
            $table->date('forecast_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weathers');
    }
};
