<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'department' => 'Engineering',
                'head_of' => 'Alya Hartono',
                'phone_number' => '0215551101',
                'email' => 'engineering@khub.test',
                'total_employee' => '18',
            ],
            [
                'department' => 'Product',
                'head_of' => 'Dimas Prakoso',
                'phone_number' => '0215551102',
                'email' => 'product@khub.test',
                'total_employee' => '12',
            ],
            [
                'department' => 'People & Culture',
                'head_of' => 'Nadya Putri',
                'phone_number' => '0215551103',
                'email' => 'people@khub.test',
                'total_employee' => '9',
            ],
            [
                'department' => 'Finance',
                'head_of' => 'Rizky Santoso',
                'phone_number' => '0215551104',
                'email' => 'finance@khub.test',
                'total_employee' => '7',
            ],
            [
                'department' => 'Design Lab',
                'head_of' => 'Sarah Lubis',
                'phone_number' => '0215551105',
                'email' => 'design@khub.test',
                'total_employee' => '6',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['department' => $department['department']],
                $department
            );
        }
    }
}
