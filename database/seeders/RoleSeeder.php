<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder is for documentation purposes.
     * Roles are defined as constants in User model:
     * - super_admin
     * - user
     * - employee
     */
    public function run(): void
    {
        // Roles are handled via User model constants
        // No separate roles table needed for this simple implementation
    }
}
