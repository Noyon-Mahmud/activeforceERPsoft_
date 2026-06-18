<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // Dashboard - Menu Access
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'module' => 'dashboard', 'description' => 'Access Dashboard menu'],
            
            // HR & Staff - Menu Access
            ['name' => 'View HR & Staff', 'slug' => 'view_hr_staff', 'module' => 'hr', 'description' => 'Access HR & Staff menu'],
            ['name' => 'View HR', 'slug' => 'view_hr', 'module' => 'hr'],
            ['name' => 'Create Employee', 'slug' => 'create_employee', 'module' => 'hr'],
            ['name' => 'Edit Employee', 'slug' => 'edit_employee', 'module' => 'hr'],
            ['name' => 'Delete Employee', 'slug' => 'delete_employee', 'module' => 'hr'],
            
            // Attendance - Menu Access
            ['name' => 'View Attendance', 'slug' => 'view_attendance', 'module' => 'attendance', 'description' => 'Access Attendance menu'],
            ['name' => 'Create Attendance', 'slug' => 'create_attendance', 'module' => 'attendance'],
            ['name' => 'Edit Attendance', 'slug' => 'edit_attendance', 'module' => 'attendance'],
            
            // Leave
            ['name' => 'View Leave', 'slug' => 'view_leave', 'module' => 'leave'],
            ['name' => 'Apply Leave', 'slug' => 'create_leave', 'module' => 'leave'],
            ['name' => 'Approve Leave', 'slug' => 'approve_leave', 'module' => 'leave'],
            
            // Payment Management - Menu Access
            ['name' => 'View Payment Management', 'slug' => 'view_payment_management', 'module' => 'payment', 'description' => 'Access Payment Management menu'],
            ['name' => 'View Payment', 'slug' => 'view_payment', 'module' => 'payment'],
            ['name' => 'Create Payment', 'slug' => 'create_payment', 'module' => 'payment'],
            ['name' => 'Edit Payment', 'slug' => 'edit_payment', 'module' => 'payment'],
            ['name' => 'Delete Payment', 'slug' => 'delete_payment', 'module' => 'payment'],
            
            // Store & Inventory - Menu Access
            ['name' => 'View Store & Inventory', 'slug' => 'view_store_inventory', 'module' => 'store', 'description' => 'Access Store & Inventory menu'],
            ['name' => 'View Store', 'slug' => 'view_store', 'module' => 'store'],
            ['name' => 'Create Store', 'slug' => 'create_store', 'module' => 'store'],
            ['name' => 'Edit Store', 'slug' => 'edit_store', 'module' => 'store'],
            
            // Sales - Menu Access
            ['name' => 'View Sales', 'slug' => 'view_sales', 'module' => 'sales', 'description' => 'Access Sales menu'],
            
            // Notice - Menu Access
            ['name' => 'View Notice', 'slug' => 'view_notice', 'module' => 'notice', 'description' => 'Access Notice menu'],
            
            // Generator - Menu Access
            ['name' => 'View Generator', 'slug' => 'view_generator', 'module' => 'generator', 'description' => 'Access Generator menu'],
            
            // Accounts & Finance - Menu Access
            ['name' => 'View Accounts & Finance', 'slug' => 'view_accounts_finance', 'module' => 'accounts', 'description' => 'Access Accounts & Finance menu'],
            ['name' => 'View Accounts', 'slug' => 'view_accounts', 'module' => 'accounts'],
            ['name' => 'Create Accounts', 'slug' => 'create_accounts', 'module' => 'accounts'],
            ['name' => 'Edit Accounts', 'slug' => 'edit_accounts', 'module' => 'accounts'],
            
            // Role & Permission - Menu Access
            ['name' => 'View Role & Permission', 'slug' => 'view_role_permission', 'module' => 'role', 'description' => 'Access Role & Permission menu'],
            ['name' => 'View Role', 'slug' => 'view_role', 'module' => 'role'],
            ['name' => 'Create Role', 'slug' => 'create_role', 'module' => 'role'],
            ['name' => 'Edit Role', 'slug' => 'edit_role', 'module' => 'role'],
            ['name' => 'Delete Role', 'slug' => 'delete_role', 'module' => 'role'],
            
            // Settings - Menu Access
            ['name' => 'View Settings', 'slug' => 'view_settings', 'module' => 'settings', 'description' => 'Access Settings menu'],
            ['name' => 'Edit Settings', 'slug' => 'edit_settings', 'module' => 'settings'],
            
            // Reports
            ['name' => 'View Reports', 'slug' => 'view_reports', 'module' => 'reports'],
            ['name' => 'Create Reports', 'slug' => 'create_reports', 'module' => 'reports'],
            ['name' => 'Export Reports', 'slug' => 'export_reports', 'module' => 'reports'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // Create Roles
        $superAdmin = Role::firstOrCreate(
            ['slug' => 'super_admin'],
            [
                'name' => 'Super Admin',
                'description' => 'Highest admin with all permissions',
                'is_active' => true,
            ]
        );

        $admin = Role::firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Administrative permissions',
                'is_active' => true,
            ]
        );

        $hr = Role::firstOrCreate(
            ['slug' => 'hr'],
            [
                'name' => 'HR',
                'description' => 'HR Management permissions',
                'is_active' => true,
            ]
        );

        $employee = Role::firstOrCreate(
            ['slug' => 'employee'],
            [
                'name' => 'Employee',
                'description' => 'General employee permissions',
                'is_active' => true,
            ]
        );

        $demo = Role::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'Demo',
                'description' => 'Demo user - View all permissions',
                'is_active' => true,
            ]
        );

        // Assign Permissions to Roles
        // Super Admin gets all permissions
        $superAdmin->permissions()->sync(Permission::pluck('id'));

        // Admin gets most permissions except role management
        $adminPermissions = Permission::whereNotIn('slug', ['create_role', 'edit_role', 'delete_role'])->pluck('id');
        $admin->permissions()->sync($adminPermissions);

        // HR gets HR, Attendance, Leave permissions
        $hrPermissions = Permission::whereIn('module', ['hr', 'attendance', 'leave', 'dashboard'])
            ->orWhereIn('slug', ['view_dashboard', 'view_hr_staff', 'view_attendance'])
            ->pluck('id');
        $hr->permissions()->sync($hrPermissions);

        // Employee gets basic view permissions
        $employeePermissions = Permission::whereIn('slug', [
            'view_dashboard',
            'view_attendance',
            'view_leave',
            'create_leave',
        ])->pluck('id');
        $employee->permissions()->sync($employeePermissions);

        // Demo gets all view permissions (read-only access)
        $demoPermissions = Permission::where('slug', 'like', 'view_%')->pluck('id');
        $demo->permissions()->sync($demoPermissions);
    }
}
