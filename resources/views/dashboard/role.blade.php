@extends('layouts.app')

@section('title', 'Role & Permission')
@section('page-title', 'Role & Permission')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-end align-items-center mb-3 gap-2">
            <a href="{{ route('role.user.index') }}" class="btn btn-info">
                <i class="fas fa-users me-2"></i>User List
            </a>
            <a href="{{ route('role.user.index', ['create' => '1']) }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Create User
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Roles List -->
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Role List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                    <i class="fas fa-plus me-1"></i>New Role
                </button>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @forelse($roles as $role)
                        <div class="list-group-item d-flex justify-content-between align-items-start mb-2 border rounded">
                            <div class="ms-2 me-auto flex-grow-1">
                                <div class="fw-bold">{{ $role->name }}</div>
                                <small class="text-muted">{{ $role->description ?? 'No description' }}</small>
                                <div class="mt-2">
                                    <span class="badge bg-info">{{ $role->permissions->count() }} Permissions</span>
                                </div>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary" onclick="editRole({{ $role->id }})" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>
                                @if($role->slug !== 'super_admin')
                                    <form action="{{ route('role.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No roles found</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions List -->
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Permission List</h5>
            </div>
            <div class="card-body">
                @php
                    $permissionsByModule = $permissions->groupBy('module');
                @endphp
                @foreach($permissionsByModule as $module => $modulePermissions)
                    <div class="mb-4">
                        <h6 class="text-primary border-bottom pb-2">
                            <i class="fas fa-folder me-2"></i>{{ $module ?? 'General' }}
                        </h6>
                        <div class="row">
                            @foreach($modulePermissions as $permission)
                                @php
                                    $isMenuPermission = in_array($permission->slug, [
                                        'view_dashboard', 'view_hr_staff', 'view_attendance', 
                                        'view_payment_management', 'view_store_inventory', 
                                        'view_sales', 'view_notice', 'view_generator', 
                                        'view_accounts_finance', 'view_role_permission', 'view_settings'
                                    ]);
                                @endphp
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input permission-checkbox" 
                                               type="checkbox" 
                                               name="permissions[]" 
                                               value="{{ $permission->id }}" 
                                               id="permission_{{ $permission->id }}"
                                               data-module="{{ $module }}">
                                        <label class="form-check-label {{ $isMenuPermission ? 'fw-bold text-primary' : '' }}" for="permission_{{ $permission->id }}">
                                            @if($isMenuPermission)
                                                <i class="fas fa-bars me-1"></i>
                                            @endif
                                            {{ $permission->name }}
                                            @if($permission->description)
                                                <small class="text-muted d-block">{{ $permission->description }}</small>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('role.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" name="slug" value="{{ old('slug') }}" required>
                        <small class="text-muted">Use lowercase letters, numbers and underscores only</small>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Permissions</label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($permissions as $permission)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" 
                                           value="{{ $permission->id }}" id="add_permission_{{ $permission->id }}">
                                    <label class="form-check-label" for="add_permission_{{ $permission->id }}">
                                        <strong>{{ $permission->name }}</strong>
                                        @if($permission->module)
                                            <small class="text-muted">({{ $permission->module }})</small>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editRoleForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-pen-to-square me-2"></i>Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_slug" name="slug" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Permissions</label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($permissions as $permission)
                                <div class="form-check mb-2">
                                    <input class="form-check-input edit-permission-checkbox" type="checkbox" 
                                           name="permissions[]" value="{{ $permission->id }}" 
                                           id="edit_permission_{{ $permission->id }}">
                                    <label class="form-check-label" for="edit_permission_{{ $permission->id }}">
                                        <strong>{{ $permission->name }}</strong>
                                        @if($permission->module)
                                            <small class="text-muted">({{ $permission->module }})</small>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Wait for DOM and Bootstrap to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize roles data
    let rolesData = @json($rolesData);
    
    // Make editRole function globally available
    window.editRole = function(roleId) {
        const role = rolesData[roleId];
        if (!role) {
            alert('Role not found!');
            return;
        }

        const editForm = document.getElementById('editRoleForm');
        const editModal = document.getElementById('editRoleModal');
        
        if (!editForm || !editModal) {
            alert('Modal elements not found!');
            return;
        }

        // Set form action
        editForm.action = `/role/${roleId}`;
        
        // Fill form fields
        document.getElementById('edit_name').value = role.name || '';
        document.getElementById('edit_slug').value = role.slug || '';
        document.getElementById('edit_description').value = role.description || '';

        // Clear all checkboxes first
        document.querySelectorAll('.edit-permission-checkbox').forEach(cb => {
            cb.checked = false;
        });

        // Check role permissions
        if (role.permissions && Array.isArray(role.permissions)) {
            role.permissions.forEach(permissionId => {
                const checkbox = document.getElementById(`edit_permission_${permissionId}`);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });
        }

        // Show modal using Bootstrap 5
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(editModal);
            modal.show();
        } else {
            // Fallback if Bootstrap is not loaded
            editModal.classList.add('show');
            editModal.style.display = 'block';
            document.body.classList.add('modal-open');
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'modalBackdrop';
            document.body.appendChild(backdrop);
        }
    };

    // Auto generate slug from name (for add form)
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const slug = this.value.toLowerCase()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '');
            const slugInput = document.getElementById('slug');
            if (slugInput) {
                slugInput.value = slug;
            }
        });
    }
});
</script>
@endsection
