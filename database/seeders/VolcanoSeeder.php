<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VolcanoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('Volcano')->insert([
            [
                'volcano_name' => 'Gunung Semeru',
                'locationId' => 11,
                'alert_level' => 3,
                'current_status' => 'Erupsi ringan',
                'activity_type' => 'Letusan abu',
                'radius' => 5.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Sindoro',
                'locationId' => 12,
                'alert_level' => 1,
                'current_status' => 'Normal',
                'activity_type' => 'Tidak ada aktivitas',
                'radius' => 0.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Merapi',
                'locationId' => 13,
                'alert_level' => 3,
                'current_status' => 'Aktif',
                'activity_type' => 'Guguran & aliran lava',
                'radius' => 7.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Papandayan',
                'locationId' => 14,
                'alert_level' => 2,
                'current_status' => 'Waspada',
                'activity_type' => 'Gas fumarol',
                'radius' => 3.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Bromo',
                'locationId' => 15,
                'alert_level' => 2,
                'current_status' => 'Peningkatan aktivitas',
                'activity_type' => 'Getaran & gas',
                'radius' => 2.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Rinjani',
                'locationId' => 16,
                'alert_level' => 1,
                'current_status' => 'Normal',
                'activity_type' => 'Tidak ada aktivitas',
                'radius' => 0.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Batur',
                'locationId' => 17,
                'alert_level' => 1,
                'current_status' => 'Normal',
                'activity_type' => 'Hembusan ringan',
                'radius' => 1.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Gede',
                'locationId' => 18,
                'alert_level' => 1,
                'current_status' => 'Normal',
                'activity_type' => 'Aktivitas dasar',
                'radius' => 0.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Sinabung',
                'locationId' => 19,
                'alert_level' => 4,
                'current_status' => 'Awas',
                'activity_type' => 'Letusan berkelanjutan',
                'radius' => 10.0,
                'timestampId' => 1,
            ],
            [
                'volcano_name' => 'Gunung Marapi',
                'locationId' => 20,
                'alert_level' => 2,
                'current_status' => 'Waspada',
                'activity_type' => 'Letusan abu kecil',
                'radius' => 4.0,
                'timestampId' => 1,
            ],
        ]);
    }
}
