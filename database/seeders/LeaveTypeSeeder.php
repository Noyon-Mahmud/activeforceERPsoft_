<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'sick',
                'number_of_leaves' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'casual',
                'number_of_leaves' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'half day',
                'number_of_leaves' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'maternity',
                'number_of_leaves' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'unpaid',
                'number_of_leaves' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'others',
                'number_of_leaves' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($leaveTypes as $type) {
            LeaveType::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}
