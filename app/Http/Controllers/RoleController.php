<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->where('is_active', true)->get();
        
        // Order permissions: menu permissions first, then by module and name
        $permissions = Permission::orderByRaw("
            CASE 
                WHEN slug LIKE 'view_%' AND (slug LIKE '%_staff' OR slug LIKE '%_management' OR slug LIKE '%_inventory' OR slug LIKE '%_sales' OR slug LIKE '%_notice' OR slug LIKE '%_generator' OR slug LIKE '%_finance' OR slug LIKE '%_permission' OR slug = 'view_dashboard' OR slug = 'view_attendance' OR slug = 'view_settings') THEN 0
                ELSE 1
            END
        ")->orderBy('module')->orderBy('name')->get();
        
        // Prepare roles data for JavaScript
        $rolesData = $roles->map(function($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
                'description' => $role->description,
                'permissions' => $role->permissions->pluck('id')->toArray(),
            ];
        })->keyBy('id');
        
        return view('dashboard.role', compact('roles', 'permissions', 'rolesData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'slug' => 'required|string|max:255|unique:roles,slug',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        if (isset($validated['permissions'])) {
            $role->permissions()->attach($validated['permissions']);
        }

        return redirect()->route('role')->with('success', 'Role has been created successfully!');
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'slug' => 'required|string|max:255|unique:roles,slug,' . $role->id,
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
        ]);

        if (isset($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        } else {
            $role->permissions()->detach();
        }

        return redirect()->route('role')->with('success', 'Role has been updated successfully!');
    }

    public function destroy(Role $role)
    {
        // Don't allow deletion of super_admin role
        if ($role->slug === 'super_admin') {
            return redirect()->route('role')->with('error', 'Super Admin role cannot be deleted!');
        }

        $role->update(['is_active' => false]);
        return redirect()->route('role')->with('success', 'Role has been deleted successfully!');
    }

    public function userList()
    {
        $users = User::with('roleModel')->latest()->paginate(15);
        $roles = Role::where('is_active', true)->get();
        return view('dashboard.user-list', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $role = Role::findOrFail($validated['role_id']);
        
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role_id' => $validated['role_id'],
            'role' => $role->slug,
        ]);

        return redirect()->route('role.user.index')->with('success', 'User has been created successfully!');
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $role = Role::findOrFail($validated['role_id']);
        
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'role' => $role->slug,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = bcrypt($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('role.user.index')->with('success', 'User has been updated successfully!');
    }

    public function destroyUser(User $user)
    {
        // Don't allow deletion of the last super admin
        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return redirect()->route('role.user.index')->with('error', 'Cannot delete the last Super Admin user!');
        }

        $user->delete();
        return redirect()->route('role.user.index')->with('success', 'User has been deleted successfully!');
    }
}
