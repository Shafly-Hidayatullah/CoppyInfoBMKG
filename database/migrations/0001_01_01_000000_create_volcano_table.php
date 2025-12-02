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
        // Membuat tabel Volcano dengan Foreign Key ke Location dan Timestamp
        Schema::create('Volcano', function (Blueprint $table) {
            $table->integer('volcanoId')->autoIncrement(); // Primary Key
            
            $table->string('volcano_name', 100);
            $table->integer('locationId'); // FK Column
            $table->integer('alert_level')->nullable();
            $table->string('current_status', 100)->nullable();
            $table->string('activity_type', 100)->nullable();
            $table->double('radius')->nullable();
            $table->integer('timestampId'); // FK Column

            // Definisi Foreign Key sesuai referensi source 
            $table->foreign('locationId')
                  ->references('locationId')
                  ->on('Location')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('timestampId')
                  ->references('timestampId')
                  ->on('Timestamp')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Volcano');
    }
};