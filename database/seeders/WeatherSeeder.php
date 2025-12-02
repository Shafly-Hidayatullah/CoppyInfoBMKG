<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WeatherSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $data = [
            [
                'locationId' => 1,
                'temperature' => 30.1,
                'humidity' => 75.2,
                'wind_speed' => 3.4,
                'weather_condition' => 'Sunny',
                'weather_icon' => 'sunny.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 2,
                'temperature' => 28.7,
                'humidity' => 80.0,
                'wind_speed' => 2.9,
                'weather_condition' => 'Cloudy',
                'weather_icon' => 'cloudy.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 3,
                'temperature' => 26.5,
                'humidity' => 88.1,
                'wind_speed' => 4.2,
                'weather_condition' => 'Rainy',
                'weather_icon' => 'rainy.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 4,
                'temperature' => 27.3,
                'humidity' => 82.4,
                'wind_speed' => 5.0,
                'weather_condition' => 'Windy',
                'weather_icon' => 'windy.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 5,
                'temperature' => 31.0,
                'humidity' => 70.2,
                'wind_speed' => 3.0,
                'weather_condition' => 'Sunny',
                'weather_icon' => 'sunny.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 6,
                'temperature' => 25.8,
                'humidity' => 90.5,
                'wind_speed' => 2.7,
                'weather_condition' => 'Thunderstorm',
                'weather_icon' => 'thunder.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 7,
                'temperature' => 29.4,
                'humidity' => 77.0,
                'wind_speed' => 3.6,
                'weather_condition' => 'Partly Cloudy',
                'weather_icon' => 'partly_cloudy.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 8,
                'temperature' => 27.9,
                'humidity' => 85.3,
                'wind_speed' => 4.4,
                'weather_condition' => 'Rainy',
                'weather_icon' => 'rainy.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 9,
                'temperature' => 32.2,
                'humidity' => 68.2,
                'wind_speed' => 2.5,
                'weather_condition' => 'Hot',
                'weather_icon' => 'hot.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'locationId' => 10,
                'temperature' => 24.7,
                'humidity' => 92.0,
                'wind_speed' => 5.1,
                'weather_condition' => 'Storm',
                'weather_icon' => 'storm.png',
                'forecast_date' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('weathers')->insert($data);
    }
}
