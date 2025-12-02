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
        Location::updateOrCreate([
            'locationId' => 11,
            'province' => 'Jawa Timur',
            'city' => 'Malang',
            'district' => 'Tumpang',
            'latitude' => '-8.0050',
            'longitude' => '112.9220', // Gunung Semeru
        ]);

        Location::updateOrCreate([
            'locationId' => 12,
            'province' => 'Jawa Tengah',
            'city' => 'Wonosobo',
            'district' => 'Kejajar',
            'latitude' => '-7.2421',
            'longitude' => '109.9923', // Gunung Sindoro
        ]);

        Location::updateOrCreate([
            'locationId' => 13,
            'province' => 'Jawa Tengah',
            'city' => 'Magelang',
            'district' => 'Sawangan',
            'latitude' => '-7.5420',
            'longitude' => '110.4420', // Gunung Merapi
        ]);

        Location::updateOrCreate([
            'locationId' => 14,
            'province' => 'Jawa Barat',
            'city' => 'Garut',
            'district' => 'Cisurupan',
            'latitude' => '-7.1250',
            'longitude' => '107.7380', // Gunung Papandayan
        ]);

        Location::updateOrCreate([
            'locationId' => 15,
            'province' => 'Jawa Timur',
            'city' => 'Probolinggo',
            'district' => 'Sukapura',
            'latitude' => '-7.9425',
            'longitude' => '112.9530', // Gunung Bromo
        ]);

        Location::updateOrCreate([
            'locationId' => 16,
            'province' => 'NTB',
            'city' => 'Lombok Timur',
            'district' => 'Sembalun',
            'latitude' => '-8.4110',
            'longitude' => '116.4570', // Gunung Rinjani
        ]);

        Location::updateOrCreate([
            'locationId' => 17,
            'province' => 'Bali',
            'city' => 'Bangli',
            'district' => 'Kintamani',
            'latitude' => '-8.2428',
            'longitude' => '115.3754', // Gunung Batur
        ]);

        Location::updateOrCreate([
            'locationId' => 18,
            'province' => 'Jawa Barat',
            'city' => 'Cianjur',
            'district' => 'Cipanas',
            'latitude' => '-6.7700',
            'longitude' => '107.0600', // Gunung Gede
        ]);

        Location::updateOrCreate([
            'locationId' => 19,
            'province' => 'Sumatera Utara',
            'city' => 'Karo',
            'district' => 'Simpang Empat',
            'latitude' => '3.1700',
            'longitude' => '98.4900', // Gunung Sinabung
        ]);

        Location::updateOrCreate([
            'locationId' => 20,
            'province' => 'Sumatera Barat',
            'city' => 'Agam',
            'district' => 'Banuhampu',
            'latitude' => '-0.3815',
            'longitude' => '100.3340', // Gunung Marapi (Sumbar)
        ]);
    }
}