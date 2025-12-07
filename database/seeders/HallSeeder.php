<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hall;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hall_seed = [
            ['id'=>'1','lecture_hall_name'=>'DS3A','lecture_hall_place'=>'Blok Kuliah'],
            ['id'=>'2','lecture_hall_name'=>'DS3B','lecture_hall_place'=>'Blok Kuliah'],
            ['id'=>'3','lecture_hall_name'=>'DKA','lecture_hall_place'=>'Blok Kuliah'],
            ['id'=>'4','lecture_hall_name'=>'DKB','lecture_hall_place'=>'Blok Kuliah'],
            ['id'=>'5','lecture_hall_name'=>'BT10','lecture_hall_place'=>'Blok Kuliah'],
            ];

         foreach ($hall_seed as $hall_seed)
        {
            Hall::firstOrCreate($hall_seed);
        }
    }
}
