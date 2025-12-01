<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate([
            'userId' => 101,
            'locationId' => 1, // Merujuk ke Surabaya
            'timestampId' => 1  // Merujuk ke 10:30
        ]);

        User::updateOrCreate([
            'userId' => 102,
            'locationId' => 2, // Merujuk ke Jakarta
            'timestampId' => 2  // Merujuk ke 15:45
        ]);
    }
}