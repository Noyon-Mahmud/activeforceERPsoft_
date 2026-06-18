<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;

class DepartmentDesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Departments
        $hr = Department::firstOrCreate(
            ['name' => 'এইচআর'],
            ['code' => 'HR', 'description' => 'মানব সম্পদ বিভাগ']
        );

        $it = Department::firstOrCreate(
            ['name' => 'আইটি'],
            ['code' => 'IT', 'description' => 'তথ্য প্রযুক্তি বিভাগ']
        );

        $finance = Department::firstOrCreate(
            ['name' => 'অর্থ'],
            ['code' => 'FIN', 'description' => 'অর্থ বিভাগ']
        );

        $sales = Department::firstOrCreate(
            ['name' => 'বিক্রয়'],
            ['code' => 'SALES', 'description' => 'বিক্রয় বিভাগ']
        );

        $admin = Department::firstOrCreate(
            ['name' => 'প্রশাসন'],
            ['code' => 'ADMIN', 'description' => 'প্রশাসনিক বিভাগ']
        );

        // Create Designations
        Designation::firstOrCreate(
            ['name' => 'এইচআর ম্যানেজার'],
            ['code' => 'HRM', 'department_id' => $hr->id, 'description' => 'এইচআর বিভাগের ম্যানেজার']
        );

        Designation::firstOrCreate(
            ['name' => 'এইচআর অফিসার'],
            ['code' => 'HRO', 'department_id' => $hr->id, 'description' => 'এইচআর বিভাগের অফিসার']
        );

        Designation::firstOrCreate(
            ['name' => 'সফটওয়্যার ডেভেলপার'],
            ['code' => 'DEV', 'department_id' => $it->id, 'description' => 'সফটওয়্যার ডেভেলপার']
        );

        Designation::firstOrCreate(
            ['name' => 'সিস্টেম অ্যাডমিন'],
            ['code' => 'SYSADMIN', 'department_id' => $it->id, 'description' => 'সিস্টেম অ্যাডমিনিস্ট্রেটর']
        );

        Designation::firstOrCreate(
            ['name' => 'অ্যাকাউন্টেন্ট'],
            ['code' => 'ACC', 'department_id' => $finance->id, 'description' => 'অ্যাকাউন্টেন্ট']
        );

        Designation::firstOrCreate(
            ['name' => 'বিক্রয় প্রতিনিধি'],
            ['code' => 'SREP', 'department_id' => $sales->id, 'description' => 'বিক্রয় প্রতিনিধি']
        );

        Designation::firstOrCreate(
            ['name' => 'অফিস সহকারী'],
            ['code' => 'OA', 'department_id' => $admin->id, 'description' => 'অফিস সহকারী']
        );
    }
}
