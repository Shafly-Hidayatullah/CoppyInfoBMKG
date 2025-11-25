<?php

namespace Database\Seeders;

use App\Models\AirQuality;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirQualitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        AirQuality::updateOrCreate([
            'air_qualityId' => 1,
            'locationId' => 1, // Surabaya
            'timestampId' => 1, // 10:30
            'pm25_value' => 45.5
        ]);

        AirQuality::updateOrCreate([
            'air_qualityId' => 2,
            'locationId' => 2, // Jakarta
            'timestampId' => 2, // 15:45
            'pm25_value' => 88.2
        ]);
    }
}