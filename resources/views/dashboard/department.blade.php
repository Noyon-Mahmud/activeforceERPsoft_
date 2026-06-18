@extends('layouts.app')

@section('title', 'Department Management')
@section('page-title', 'Department Management')

@section('content')

<style>
    .modern-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .card-header-modern {
        border: 2px solid #005BAA;
        border-radius: 5px 5px 0 0;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important;
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
        color: white;
        padding: 20px 25px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .card-header-modern:hover {
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    .form-control-modern {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .form-control-modern:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.25);
    }
    .btn-modern {
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    .table-modern thead th {
        border: none;
        padding: 15px;
        font-weight: 600;
        color: #495057;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .table-modern tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border: none;
    }
</style>

<div class="row">
    <div class="col-12 mb-4">
        <div class="modern-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-building me-2"></i>Department Management
                </div>
                <button class="btn btn-light btn-sm btn-modern" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                    <i class="fas fa-plus me-1"></i>Add New Department
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Employees</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $dept)
                                <tr>
                                    <td><strong>{{ $dept->id }}</strong></td>
                                    <td>
                                        <div class="fw-semibold">{{ $dept->name }}</div>
                                        @if($dept->description)
                                            <small class="text-muted">{{ $dept->description }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($dept->code)
                                            <span class="badge bg-secondary">{{ $dept->code }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $dept->employees_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $dept->is_active ? 'success' : 'danger' }}">
                                            {{ $dept->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="editDepartment({{ $dept->id }}, '{{ addslashes($dept->name) }}', '{{ addslashes($dept->code ?? '') }}', '{{ addslashes($dept->description ?? '') }}')" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('hr.department.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this department?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p class="mb-0">No departments found. Add your first department to get started!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<div class="modal fade" id="addDepartmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('hr.department.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Department</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-modern" id="name" name="name" placeholder="Enter department name" required>
                    </div>
                    <div class="mb-3">
                        <label for="code" class="form-label fw-semibold">Code <small class="text-muted">(Optional)</small></label>
                        <input type="text" class="form-control form-control-modern" id="code" name="code" placeholder="Enter department code">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description <small class="text-muted">(Optional)</small></label>
                        <textarea class="form-control form-control-modern" id="description" name="description" rows="3" placeholder="Enter department description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-modern">
                        <i class="fas fa-save me-1"></i>Save Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal fade" id="editDepartmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editDepartmentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Department</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-modern" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_code" class="form-label fw-semibold">Code <small class="text-muted">(Optional)</small></label>
                        <input type="text" class="form-control form-control-modern" id="edit_code" name="code">
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label fw-semibold">Description <small class="text-muted">(Optional)</small></label>
                        <textarea class="form-control form-control-modern" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-modern">
                        <i class="fas fa-save me-1"></i>Update Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editDepartment(id, name, code, description) {
    document.getElementById('edit_name').value = name || '';
    document.getElementById('edit_code').value = code || '';
    document.getElementById('edit_description').value = description || '';
    
    const editForm = document.getElementById('editDepartmentForm');
    editForm.action = `/hr/department/${id}`;
    
    const modal = new bootstrap.Modal(document.getElementById('editDepartmentModal'));
    modal.show();
}

// Sweet Alert for success/error messages
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
@endif
</script>
@endsection

