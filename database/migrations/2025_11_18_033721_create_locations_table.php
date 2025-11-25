<?php
// [cite: 10]
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Location', function (Blueprint $table) {
            $table->integer('locationId')->primary();
            $table->string('province', 100);
            $table->string('city', 100);
            $table->string('district', 100);
            $table->string('latitude', 50);
            $table->string('longitude', 50);
        });
    }
    // ... down()
};