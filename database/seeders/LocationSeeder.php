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
        Location::updateOrCreate(['locationId' => 1, 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Gubeng', 'latitude' => '-7.2575', 'longitude' => '112.7521']);
        Location::updateOrCreate(['locationId' => 2, 'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Gambir', 'latitude' => '-6.1751', 'longitude' => '106.8650']);
        Location::updateOrCreate(['locationId' => 3, 'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Cicendo', 'latitude' => '-6.9147', 'longitude' => '107.6098']);
        Location::updateOrCreate(['locationId' => 4, 'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Tembalang', 'latitude' => '-7.0051', 'longitude' => '110.4381']);
        Location::updateOrCreate(['locationId' => 5, 'province' => 'Banten', 'city' => 'Tangerang Selatan', 'district' => 'Serpong', 'latitude' => '-6.2950', 'longitude' => '106.6647']);
        Location::updateOrCreate(['locationId' => 6, 'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Selatan', 'latitude' => '-8.6705', 'longitude' => '115.2126']);
        Location::updateOrCreate(['locationId' => 7, 'province' => 'Yogyakarta', 'city' => 'Yogyakarta', 'district' => 'Umbulharjo', 'latitude' => '-7.7956', 'longitude' => '110.3695']);
        Location::updateOrCreate(['locationId' => 8, 'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Baru', 'latitude' => '3.5833', 'longitude' => '98.6667']);
        Location::updateOrCreate(['locationId' => 9, 'province' => 'Sulawesi Selatan', 'city' => 'Makassar', 'district' => 'Tamalanrea', 'latitude' => '-5.1477', 'longitude' => '119.4327']);
        Location::updateOrCreate(['locationId' => 10, 'province' => 'Kalimantan Timur', 'city' => 'Balikpapan', 'district' => 'Balikpapan Selatan', 'latitude' => '-1.2635', 'longitude' => '116.8271']);
    }
}