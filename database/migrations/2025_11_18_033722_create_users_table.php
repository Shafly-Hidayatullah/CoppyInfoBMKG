<?php
// 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('User', function (Blueprint $table) {
            $table->integer('userId')->primary();
            $table->integer('locationId')->nullable();
            $table->integer('timestampId')->nullable();

            $table->foreign('locationId')->references('locationId')->on('Location');
            $table->foreign('timestampId')->references('timestampId')->on('Timestamp');
        });
    }
    // ... down()
};