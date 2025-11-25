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
        Timestamp::updateOrCreate(['timestampId' => 1,  'year' => 2025, 'month' => 11, 'day' => 18, 'hour' => 10, 'minute' => 30, 'second' => 0]);
        Timestamp::updateOrCreate(['timestampId' => 2,  'year' => 2025, 'month' => 11, 'day' => 17, 'hour' => 15, 'minute' => 45, 'second' => 12]);
        Timestamp::updateOrCreate(['timestampId' => 3,  'year' => 2025, 'month' => 11, 'day' => 16, 'hour' => 8,  'minute' => 0,  'second' => 0]);

        Timestamp::updateOrCreate(['timestampId' => 4,  'year' => 2025, 'month' => 11, 'day' => 15, 'hour' => 21, 'minute' => 10, 'second' => 5]);
        Timestamp::updateOrCreate(['timestampId' => 5,  'year' => 2025, 'month' => 11, 'day' => 14, 'hour' => 3,  'minute' => 25, 'second' => 50]);
        Timestamp::updateOrCreate(['timestampId' => 6,  'year' => 2025, 'month' => 11, 'day' => 13, 'hour' => 12, 'minute' => 5,  'second' => 33]);
        Timestamp::updateOrCreate(['timestampId' => 7,  'year' => 2025, 'month' => 11, 'day' => 12, 'hour' => 9,  'minute' => 40, 'second' => 0]);
        Timestamp::updateOrCreate(['timestampId' => 8,  'year' => 2025, 'month' => 11, 'day' => 11, 'hour' => 18, 'minute' => 57, 'second' => 45]);
        Timestamp::updateOrCreate(['timestampId' => 9,  'year' => 2025, 'month' => 11, 'day' => 10, 'hour' => 6,  'minute' => 15, 'second' => 20]);
        Timestamp::updateOrCreate(['timestampId' => 10, 'year' => 2025, 'month' => 11, 'day' => 9,  'hour' => 14, 'minute' => 0,  'second' => 0]);
    }

}