<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Penting agar DB::table bisa jalan

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil semua seeder spesifik Anda di sini
        $this->call([
            // 1. PENTING: Seed tabel master (tanpa foreign key) terlebih dahulu
            LocationSeeder::class,
            TimestampSeeder::class,

            // 2. Baru seed tabel transaksi (yang memiliki foreign key)
            EarthquakeSeeder::class,
            AirQualitySeeder::class,
            WeatherSeeder::class,
            VolcanoSeeder::class,
            ClimateSeeder::class,
            // Tambahkan seeder lain jika ada (misal: Volcano, Climate, dll)
        ]);
    }
}