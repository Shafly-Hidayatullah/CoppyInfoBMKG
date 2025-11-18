<?php
// [cite: 10]
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Timestamp', function (Blueprint $table) {
            $table->integer('timestampId')->primary();
            $table->integer('year');
            $table->integer('month');
            $table->integer('day');
            $table->integer('hour');
            $table->integer('minute');
            $table->integer('second');
        });
    }
    // ... down()
};