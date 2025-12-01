<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Penting agar DB::table bisa jalan

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Data Dummy untuk Tabel Timestamp (Induk)
        // Kita butuh ID dari sini untuk tabel Volcano
        $timeId = DB::table('Timestamp')->insertGetId([
            'year' => 2025,
            'month' => 10,
            'day' => 28,
            'hour' => 12,
            'minute' => 30,
            'second' => 0
        ]);

        // 2. Buat Data Dummy untuk Tabel Location (Induk)
        // Lokasi Gunung Merapi
        $locMerapi = DB::table('Location')->insertGetId([
            'province' => 'Jawa Tengah',
            'city' => 'Boyolali',
            'district' => 'Selo',
            'latitude' => '-7.5407',
            'longitude' => '110.4457'
        ]);

        // Lokasi Gunung Sinabung
        $locSinabung = DB::table('Location')->insertGetId([
            'province' => 'Sumatera Utara',
            'city' => 'Karo',
            'district' => 'Naman Teran',
            'latitude' => '3.17',
            'longitude' => '98.39'
        ]);

        // 3. Buat Data Dummy untuk Tabel Volcano (Anak)
        // Menggunakan ID dari Timestamp dan Location di atas
        
        // Data Gunung Merapi (Sesuai Storyboard)
        DB::table('Volcano')->insert([
            'volcano_name' => 'Gunung Merapi',
            'locationId' => $locMerapi,
            'alert_level' => 3,         // Level 3 (Siaga)
            'current_status' => 'Siaga',
            'activity_type' => 'Guguran Lava',
            'radius' => 5.0,            // 5 KM
            'timestampId' => $timeId
        ]);

        // Data Gunung Sinabung
        DB::table('Volcano')->insert([
            'volcano_name' => 'Gunung Sinabung',
            'locationId' => $locSinabung,
            'alert_level' => 4,         // Level 4 (Awas)
            'current_status' => 'Awas',
            'activity_type' => 'Awan Panas',
            'radius' => 7.0,            // 7 KM
            'timestampId' => $timeId
        ]);
    }
}


// namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class DatabaseSeeder extends Seeder
// {
//     use WithoutModelEvents;

//     /**
//      * Seed the application's database.
//      */
//     public function run(): void
//     {
//         // User::factory(10)->create();

//         User::factory()->create([
//             'name' => 'Test User',
//             'email' => 'test@example.com',
//         ]);
//     }
// }
