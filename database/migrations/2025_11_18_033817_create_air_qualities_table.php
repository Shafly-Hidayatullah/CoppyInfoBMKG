<?php
// [cite: 5, 6]
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Air_Quality', function (Blueprint $table) {
            $table->integer('air_qualityId')->primary();
            $table->integer('locationId');
            $table->integer('timestampId');
            $table->double('pm25_value');

            $table->foreign('locationId')->references('locationId')->on('Location')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('timestampId')->references('timestampId')->on('Timestamp')->onDelete('cascade')->onUpdate('cascade');
        });
    }
    // ... down()
};