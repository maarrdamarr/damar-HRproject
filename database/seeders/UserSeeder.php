<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password123!');

        $users = [
            [
                'name' => 'Alya Hartono',
                'email' => 'alya@khub.test',
                'position' => 'Project Manager',
                'designation' => 'Product Lead',
                'department' => 'Product',
                'role_name' => 'Super Admin',
                'status' => 'Active',
                'join_date' => '2021-04-12',
                'experience' => '8 years',
                'last_login' => Carbon::now()->subHours(5)->toDateTimeString(),
                'phone_number' => '081233344455',
                'location' => 'Jakarta',
                'avatar' => 'avatar-3.png',
            ],
            [
                'name' => 'Dimas Prakoso',
                'email' => 'dimas@khub.test',
                'position' => 'Team Leader',
                'designation' => 'Engineering Lead',
                'department' => 'Engineering',
                'role_name' => 'Admin',
                'status' => 'Active',
                'join_date' => '2022-09-06',
                'experience' => '6 years',
                'last_login' => Carbon::now()->subDays(3)->toDateTimeString(),
                'phone_number' => '081298765432',
                'location' => 'Bandung',
                'avatar' => 'avatar-4.png',
            ],
            [
                'name' => 'Sarah Lubis',
                'email' => 'sarah@khub.test',
                'position' => 'UI / UX Designer',
                'designation' => 'Senior UI/UX',
                'department' => 'Design Lab',
                'role_name' => 'Employee',
                'status' => 'Active',
                'join_date' => '2023-02-15',
                'experience' => '4 years',
                'last_login' => Carbon::now()->subDays(2)->toDateTimeString(),
                'phone_number' => '082112223333',
                'location' => 'Yogyakarta',
                'avatar' => 'avatar-5.png',
            ],
            [
                'name' => 'Bagas Nurcahyo',
                'email' => 'bagas@khub.test',
                'position' => 'NodeJS Developer',
                'designation' => 'Backend Engineer',
                'department' => 'Engineering',
                'role_name' => 'Employee',
                'status' => 'Active',
                'join_date' => '2022-01-10',
                'experience' => '5 years',
                'last_login' => Carbon::now()->subDays(5)->toDateTimeString(),
                'phone_number' => '081255667788',
                'location' => 'Surabaya',
                'avatar' => 'avatar-7.png',
            ],
            [
                'name' => 'Monica Santoso',
                'email' => 'monica@khub.test',
                'position' => 'CFO',
                'designation' => 'Finance Partner',
                'department' => 'Finance',
                'role_name' => 'Admin',
                'status' => 'Active',
                'join_date' => '2020-03-01',
                'experience' => '10 years',
                'last_login' => Carbon::now()->subDays(9)->toDateTimeString(),
                'phone_number' => '081277788899',
                'location' => 'Jakarta',
                'avatar' => 'avatar-9.png',
            ],
            [
                'name' => 'Rani Dewantara',
                'email' => 'rani@khub.test',
                'position' => 'Project Manager',
                'designation' => 'People Ops Partner',
                'department' => 'People & Culture',
                'role_name' => 'Normal User',
                'status' => 'Active',
                'join_date' => '2023-07-03',
                'experience' => '7 years',
                'last_login' => Carbon::now()->subDay()->toDateTimeString(),
                'phone_number' => '081312223344',
                'location' => 'Jakarta',
                'avatar' => 'avatar-2.png',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@khub.test',
                'position' => 'Android Developer',
                'designation' => 'Mobile Specialist',
                'department' => 'Engineering',
                'role_name' => 'Employee',
                'status' => 'Inactive',
                'join_date' => '2024-05-20',
                'experience' => '3 years',
                'last_login' => Carbon::now()->subDays(15)->toDateTimeString(),
                'phone_number' => '081399988877',
                'location' => 'Malang',
                'avatar' => 'avatar-6.png',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => $password,
                ])
            );
        }
    }
}
