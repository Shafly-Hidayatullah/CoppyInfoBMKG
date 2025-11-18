<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    use WithoutModelEvents;
    
    public function run(): void
    {
        Location::create(['locationId' => 1, 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Gubeng', 'latitude' => '-7.2575', 'longitude' => '112.7521']);
        Location::create(['locationId' => 2, 'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Gambir', 'latitude' => '-6.1751', 'longitude' => '106.8650']);
        Location::create(['locationId' => 3, 'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Cicendo', 'latitude' => '-6.9147', 'longitude' => '107.6098']);
        // Tambahkan data lokasi lain sebanyak yang Anda butuh
    }
}