<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultGroupId = Group::query()->value('id');

        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@timetable.test',
                'role' => User::ROLE_ADMIN,
                'group_id' => null,
                'phone_number' => '010-0000001',
                'address' => 'Administration Office',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Dr Azlinda',
                'email' => 'lecturer@timetable.test',
                'role' => User::ROLE_LECTURER,
                'group_id' => null,
                'phone_number' => '010-0000002',
                'address' => 'Faculty of Computer Science',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Student Demo',
                'email' => 'student@timetable.test',
                'role' => User::ROLE_STUDENT,
                'group_id' => $defaultGroupId,
                'phone_number' => '010-0000003',
                'address' => 'Student Residential College',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user);
        }
    }
}
