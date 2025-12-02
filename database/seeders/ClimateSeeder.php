<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClimateSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        // Contoh data iklim per lokasi
        // Dalam mm dan jumlah hari hujan
        $rainfallValues = [
            [320, 18], // LocationId 1
            [280, 16],
            [350, 20],
            [300, 17],
            [250, 14],
            [400, 22],
            [270, 15],
            [230, 12],
            [420, 24],
            [260, 13],
            [450, 25], // 11
            [310, 18],
            [380, 21],
            [290, 17],
            [200, 10],
            [410, 22],
            [270, 14],
            [260, 13],
            [500, 27],
            [330, 18], // 20
        ];

        foreach ($rainfallValues as $i => $value) {
            $data[] = [
                'locationId' => $i + 1,
                'rainfall_amount' => $value[0],
                'rainy_days' => $value[1],
                'record_date' => Carbon::now()->subMonths(rand(0, 3))->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('climates')->insert($data);
    }
}
