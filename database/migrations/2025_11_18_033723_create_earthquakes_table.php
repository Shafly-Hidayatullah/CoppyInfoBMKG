<?php
// 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Earthquake', function (Blueprint $table) {
            $table->integer('earthquakeId')->primary();
            $table->integer('locationId');
            $table->integer('depth');
            $table->integer('timestampId');
            $table->boolean('tsunami_potential');
            $table->double('magnitude');
            $table->double('affected_distance');

            $table->foreign('locationId')->references('locationId')->on('Location')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('timestampId')->references('timestampId')->on('Timestamp')->onDelete('cascade')->onUpdate('cascade');
        });
    }
    // ... down()
};
