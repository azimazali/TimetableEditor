<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subject_seed = [
            ['id'=>'1','subject_code'=>'ITT550','subject_name'=>'Network Management','lecturer_name'=>'Dr Azlinda'],
            ['id'=>'2','subject_code'=>'CSP600','subject_name'=>'Project Formulation','lecturer_name'=>'Asrol'],
            ['id'=>'3','subject_code'=>'CSP650','subject_name'=>'Project Implementation','lecturer_name'=>'Asrol'],
            ['id'=>'4','subject_code'=>'ITT500','subject_name'=>'Cisco','lecturer_name'=>'Raihana'],
            ['id'=>'5','subject_code'=>'ITT454','subject_name'=>'Netcentric Introduction','lecturer_name'=>'Asrol'],
            ];

         foreach ($subject_seed as $subject_seed)
        {
            Subject::firstOrCreate($subject_seed);
        }
    }
}
