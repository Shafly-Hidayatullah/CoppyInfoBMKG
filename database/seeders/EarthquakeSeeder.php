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
    $data = [
        [
            'earthquakeId' => 1,
            'locationId' => 1,
            'depth' => 12,
            'timestampId' => 1,
            'tsunami_potential' => false,
            'magnitude' => 4.8,
            'affected_distance' => 120.5,
        ],
        [
            'earthquakeId' => 2,
            'locationId' => 2,
            'depth' => 8,
            'timestampId' => 2,
            'tsunami_potential' => false,
            'magnitude' => 5.1,
            'affected_distance' => 98.2,
        ],
        [
            'earthquakeId' => 3,
            'locationId' => 3,
            'depth' => 5,
            'timestampId' => 3,
            'tsunami_potential' => true,
            'magnitude' => 6.0,
            'affected_distance' => 200.0,
        ],
        [
            'earthquakeId' => 4,
            'locationId' => 4,
            'depth' => 15,
            'timestampId' => 4,
            'tsunami_potential' => false,
            'magnitude' => 4.5,
            'affected_distance' => 75.0,
        ],
        [
            'earthquakeId' => 5,
            'locationId' => 5,
            'depth' => 20,
            'timestampId' => 5,
            'tsunami_potential' => false,
            'magnitude' => 5.8,
            'affected_distance' => 150.5,
        ],
        [
            'earthquakeId' => 6,
            'locationId' => 1,
            'depth' => 10,
            'timestampId' => 6,
            'tsunami_potential' => false,
            'magnitude' => 4.3,
            'affected_distance' => 60.0,
        ],
        [
            'earthquakeId' => 7,
            'locationId' => 2,
            'depth' => 7,
            'timestampId' => 7,
            'tsunami_potential' => true,
            'magnitude' => 6.3,
            'affected_distance' => 280.7,
        ],
        [
            'earthquakeId' => 8,
            'locationId' => 3,
            'depth' => 9,
            'timestampId' => 8,
            'tsunami_potential' => false,
            'magnitude' => 5.0,
            'affected_distance' => 110.0,
        ],
        [
            'earthquakeId' => 9,
            'locationId' => 4,
            'depth' => 11,
            'timestampId' => 9,
            'tsunami_potential' => false,
            'magnitude' => 4.7,
            'affected_distance' => 84.6,
        ],
        [
            'earthquakeId' => 10,
            'locationId' => 5,
            'depth' => 14,
            'timestampId' => 10,
            'tsunami_potential' => true,
            'magnitude' => 6.5,
            'affected_distance' => 300.9,
        ],
    ];

    foreach ($data as $item) {
        Earthquake::updateOrCreate($item);
    }
}

}