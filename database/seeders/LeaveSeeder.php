<?php

namespace Database\Seeders;

use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $leavePlans = [
            [
                'email' => 'alya@khub.test',
                'leave_type' => 'Annual Leave',
                'date_from' => Carbon::now()->addDays(10)->toDateString(),
                'date_to' => Carbon::now()->addDays(12)->toDateString(),
                'leave_dates' => [
                    Carbon::now()->addDays(10)->toDateString(),
                    Carbon::now()->addDays(11)->toDateString(),
                    Carbon::now()->addDays(12)->toDateString(),
                ],
                'number_of_day' => '3',
                'remaining_leave' => '9',
                'status' => 'Approved',
                'approved_by' => 'Rani Dewantara',
                'reason' => 'Quarterly reset and family time.',
            ],
            [
                'email' => 'dimas@khub.test',
                'leave_type' => 'Sick Leave',
                'date_from' => Carbon::now()->addDays(2)->toDateString(),
                'date_to' => Carbon::now()->addDays(3)->toDateString(),
                'leave_dates' => [
                    Carbon::now()->addDays(2)->toDateString(),
                    Carbon::now()->addDays(3)->toDateString(),
                ],
                'number_of_day' => '2',
                'remaining_leave' => '6',
                'status' => 'Pending',
                'approved_by' => 'Monica Santoso',
                'reason' => 'Recovering from flu with doctor note.',
            ],
            [
                'email' => 'sarah@khub.test',
                'leave_type' => 'Casual Leave',
                'date_from' => Carbon::now()->addDays(5)->toDateString(),
                'date_to' => Carbon::now()->addDays(5)->toDateString(),
                'leave_dates' => [
                    Carbon::now()->addDays(5)->toDateString(),
                ],
                'number_of_day' => '1',
                'remaining_leave' => '7',
                'status' => 'Approved',
                'approved_by' => 'Alya Hartono',
                'reason' => 'Design sprint follow-up with vendor.',
            ],
            [
                'email' => 'bagas@khub.test',
                'leave_type' => 'Annual Leave',
                'date_from' => Carbon::now()->addDays(18)->toDateString(),
                'date_to' => Carbon::now()->addDays(20)->toDateString(),
                'leave_dates' => [
                    Carbon::now()->addDays(18)->toDateString(),
                    Carbon::now()->addDays(19)->toDateString(),
                    Carbon::now()->addDays(20)->toDateString(),
                ],
                'number_of_day' => '3',
                'remaining_leave' => '5',
                'status' => 'Pending',
                'approved_by' => 'Dimas Prakoso',
                'reason' => 'Back-to-back family events outside the city.',
            ],
            [
                'email' => 'andi@khub.test',
                'leave_type' => 'Medical Leave',
                'date_from' => Carbon::now()->subDays(3)->toDateString(),
                'date_to' => Carbon::now()->subDays(1)->toDateString(),
                'leave_dates' => [
                    Carbon::now()->subDays(3)->toDateString(),
                    Carbon::now()->subDays(2)->toDateString(),
                    Carbon::now()->subDays(1)->toDateString(),
                ],
                'number_of_day' => '3',
                'remaining_leave' => '4',
                'status' => 'Approved',
                'approved_by' => 'Dimas Prakoso',
                'reason' => 'Post-operation recovery with doctor clearance.',
            ],
        ];

        $users = User::whereIn('email', collect($leavePlans)->pluck('email'))
            ->get()
            ->keyBy('email');

        foreach ($leavePlans as $leavePlan) {
            $user = $users->get($leavePlan['email']);

            if (! $user) {
                continue;
            }

            $leaveDayNames = collect($leavePlan['leave_dates'])
                ->map(fn ($date) => Carbon::parse($date)->format('l'))
                ->all();

            Leave::updateOrCreate(
                [
                    'staff_id' => $user->user_id,
                    'leave_type' => $leavePlan['leave_type'],
                    'date_from' => $leavePlan['date_from'],
                    'date_to' => $leavePlan['date_to'],
                ],
                [
                    'employee_name' => $user->name,
                    'remaining_leave' => $leavePlan['remaining_leave'],
                    'leave_date' => json_encode($leavePlan['leave_dates']),
                    'leave_day' => json_encode($leaveDayNames),
                    'number_of_day' => $leavePlan['number_of_day'],
                    'status' => $leavePlan['status'],
                    'approved_by' => $leavePlan['approved_by'],
                    'reason' => $leavePlan['reason'],
                ]
            );
        }
    }
}
