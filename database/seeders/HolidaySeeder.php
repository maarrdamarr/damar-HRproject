<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $year = Carbon::now()->year;

        $holidays = [
            [
                'holiday_type' => 'National',
                'holiday_name' => 'Hari Kemerdekaan',
                'holiday_date' => Carbon::create($year, 8, 17)->toDateString(),
            ],
            [
                'holiday_type' => 'National',
                'holiday_name' => 'Hari Raya Idul Fitri',
                'holiday_date' => Carbon::create($year, 4, 21)->toDateString(),
            ],
            [
                'holiday_type' => 'Company',
                'holiday_name' => 'Quarterly Innovation Day',
                'holiday_date' => Carbon::create($year, 5, 10)->toDateString(),
            ],
            [
                'holiday_type' => 'Company',
                'holiday_name' => 'Annual Team Retreat',
                'holiday_date' => Carbon::create($year, 10, 4)->toDateString(),
            ],
            [
                'holiday_type' => 'National',
                'holiday_name' => 'Tahun Baru',
                'holiday_date' => Carbon::create($year, 1, 1)->toDateString(),
            ],
        ];

        foreach ($holidays as $holiday) {
            Holiday::updateOrCreate(
                [
                    'holiday_name' => $holiday['holiday_name'],
                    'holiday_date' => $holiday['holiday_date'],
                ],
                $holiday
            );
        }
    }
}
