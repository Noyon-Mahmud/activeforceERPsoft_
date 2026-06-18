<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $employeeRole = Role::where('slug', 'employee')->first();

        // Super Admin User
        User::updateOrCreate(
            ['email' => 'admin@activeforce.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'role_id' => $superAdminRole->id ?? null,
            ]
        );

        // Admin User
        User::updateOrCreate(
            ['email' => 'admin2@activeforce.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'role_id' => $adminRole->id ?? null,
            ]
        );

        // HR User
        $hrRole = Role::where('slug', 'hr')->first();
        User::updateOrCreate(
            ['email' => 'hr@activeforce.com'],
            [
                'name' => 'HR Manager',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'role_id' => $hrRole->id ?? null,
            ]
        );

        // Employee User
        User::updateOrCreate(
            ['email' => 'employee@activeforce.com'],
            [
                'name' => 'Test Employee',
                'password' => Hash::make('password'),
                'role' => User::ROLE_EMPLOYEE,
                'role_id' => $employeeRole->id ?? null,
            ]
        );

        // Demo User
        $demoRole = Role::where('slug', 'demo')->first();
        User::updateOrCreate(
            ['email' => 'demo@activeforce.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'role_id' => $demoRole->id ?? null,
            ]
        );
    }
}
