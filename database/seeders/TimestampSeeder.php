<?php

namespace Database\Seeders;

use App\Models\Timestamp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimestampSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Timestamp::create(['timestampId' => 1, 'year' => 2025, 'month' => 11, 'day' => 18, 'hour' => 10, 'minute' => 30, 'second' => 0]);
        Timestamp::create(['timestampId' => 2, 'year' => 2025, 'month' => 11, 'day' => 17, 'hour' => 15, 'minute' => 45, 'second' => 12]);
        Timestamp::create(['timestampId' => 3, 'year' => 2025, 'month' => 11, 'day' => 16, 'hour' => 8, 'minute' => 0, 'second' => 0]);
        // Tambahkan data waktu lain
    }
}