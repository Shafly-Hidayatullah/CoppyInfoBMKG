<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weathers', function (Blueprint $table) {
            $table->id('weatherId');

            $table->foreignId('locationId')
                  ->constrained('locations', 'locationId')
                  ->onDelete('cascade');

            $table->double('temperature');
            $table->double('humidity');
            $table->double('wind_speed');
            $table->string('weather_condition');
            $table->string('weather_icon')->nullable(); // Boleh kosong
            $table->date('forecast_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weathers');
    }
};
