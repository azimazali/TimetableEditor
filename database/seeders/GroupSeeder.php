<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Group;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $group_seed = [
            ['id'=>'1','name'=>'CS251','part'=>'5A'],
            ['id'=>'2','name'=>'CS230','part'=>'3B'],
            ['id'=>'3','name'=>'CS255','part'=>'2C'],
            ['id'=>'4','name'=>'CS266','part'=>'6C'],
            ['id'=>'5','name'=>'CS110','part'=>'5B'],
            ];

         foreach ($group_seed as $group_seed)
        {
            Group::firstOrCreate($group_seed);
        }
    }
}
