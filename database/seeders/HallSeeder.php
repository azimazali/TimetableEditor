<?php

namespace Database\Seeders;

use App\Models\Hall;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $halls = [
            ['id' => 1, 'lecture_hall_name' => 'DS3A', 'lecture_hall_place' => 'Blok Kuliah'],
            ['id' => 2, 'lecture_hall_name' => 'DS3B', 'lecture_hall_place' => 'Blok Kuliah'],
            ['id' => 3, 'lecture_hall_name' => 'DKA', 'lecture_hall_place' => 'Blok Kuliah'],
            ['id' => 4, 'lecture_hall_name' => 'DKB', 'lecture_hall_place' => 'Blok Kuliah'],
            ['id' => 5, 'lecture_hall_name' => 'BT10', 'lecture_hall_place' => 'Blok Kuliah'],
        ];

        foreach ($halls as $hall) {
            Hall::firstOrCreate(['id' => $hall['id']], $hall);
        }
    }
}
