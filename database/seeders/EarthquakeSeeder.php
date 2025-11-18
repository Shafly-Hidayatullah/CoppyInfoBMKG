<?php

namespace Database\Seeders;

use App\Models\Earthquake;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EarthquakeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Earthquake::create([
            'earthquakeId' => 1,
            'locationId' => 3, // Merujuk ke Bandung
            'depth' => 10,
            'timestampId' => 3, // Merujuk ke 08:00
            'tsunami_potential' => false,
            'magnitude' => 5.2,
            'affected_distance' => 50.0
        ]);
    }
}