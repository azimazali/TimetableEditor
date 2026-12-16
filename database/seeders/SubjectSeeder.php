<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drAzlindaId = User::where('email', 'lecturer@timetable.test')->value('id');

        $subjects = [
            ['id' => 1, 'subject_code' => 'ITT550', 'subject_name' => 'Network Management', 'lecturer_name' => 'Dr Azlinda', 'lecturer_id' => $drAzlindaId],
            ['id' => 2, 'subject_code' => 'CSP600', 'subject_name' => 'Project Formulation', 'lecturer_name' => 'Asrol', 'lecturer_id' => null],
            ['id' => 3, 'subject_code' => 'CSP650', 'subject_name' => 'Project Implementation', 'lecturer_name' => 'Asrol', 'lecturer_id' => null],
            ['id' => 4, 'subject_code' => 'ITT500', 'subject_name' => 'Cisco', 'lecturer_name' => 'Raihana', 'lecturer_id' => null],
            ['id' => 5, 'subject_code' => 'ITT454', 'subject_name' => 'Netcentric Introduction', 'lecturer_name' => 'Asrol', 'lecturer_id' => null],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(['id' => $subject['id']], $subject);
        }
    }
}
