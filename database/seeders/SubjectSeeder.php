<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['id' => 1, 'subject_code' => 'ITT550', 'subject_name' => 'Network Management', 'lecturer_name' => 'Dr Azlinda'],
            ['id' => 2, 'subject_code' => 'CSP600', 'subject_name' => 'Project Formulation', 'lecturer_name' => 'Asrol'],
            ['id' => 3, 'subject_code' => 'CSP650', 'subject_name' => 'Project Implementation', 'lecturer_name' => 'Asrol'],
            ['id' => 4, 'subject_code' => 'ITT500', 'subject_name' => 'Cisco', 'lecturer_name' => 'Raihana'],
            ['id' => 5, 'subject_code' => 'ITT454', 'subject_name' => 'Netcentric Introduction', 'lecturer_name' => 'Asrol'],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['id' => $subject['id']], $subject);
        }
    }
}
