@extends('layouts.app')

@section('title', 'Leave Types')
@section('page-title', 'LeaveType')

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

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.leave-types') }}">LeaveTypes</a></li>
                    <li class="breadcrumb-item active">Leave Types</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12 text-end">
            <button class="btn btn-success btn-modern" data-bs-toggle="modal" data-bs-target="#addLeaveTypeModal" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <i class="fas fa-plus me-2"></i>Add New Leave Type
            </button>
        </div>
    </div>

    <div class="modern-card">
        <div class="card-header-modern d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-users me-2"></i>LeaveTypes List
            </div>
            <div>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option>5 records</option>
                    <option>10 records</option>
                    <option>25 records</option>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="alert alert-info m-3">
                <strong>Note:</strong> Number of leaves of <strong>Half day</strong> are not added to total leaves on <strong>Employee Dashboard Page</strong>
            </div>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Leave</th>
                            <th>Number of Leaves</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveTypes as $leaveType)
                            <tr>
                                <td><strong>{{ $leaveType->id }}</strong></td>
                                <td><strong>{{ ucfirst($leaveType->name) }}</strong></td>
                                <td>{{ $leaveType->number_of_leaves }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1" onclick="editLeaveType({{ $leaveType->id }}, '{{ $leaveType->name }}', {{ $leaveType->number_of_leaves }})">
                                        <i class="fas fa-edit"></i> View/Edit
                                    </button>
                                    <form action="{{ route('attendance.leave-types.destroy', $leaveType) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this leave type?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No leave types found. Add your first leave type!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($leaveTypes->hasPages())
                <div class="card-footer">
                    {{ $leaveTypes->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Leave Type Modal -->
<div class="modal fade" id="addLeaveTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('attendance.leave-types.store') }}" method="POST">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add leaves type</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">LeaveType <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="number_of_leaves" class="form-label fw-semibold">Number Of Leave <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="number_of_leaves" name="number_of_leaves" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="fas fa-plus me-1"></i>Add
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Leave Type Modal -->
<div class="modal fade" id="editLeaveTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editLeaveTypeForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit leaves type</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label fw-semibold">LeaveType <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_number_of_leaves" class="form-label fw-semibold">Number Of Leave <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_number_of_leaves" name="number_of_leaves" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="fas fa-save me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editLeaveType(id, name, numberOfLeaves) {
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_number_of_leaves').value = numberOfLeaves;
        document.getElementById('editLeaveTypeForm').action = '{{ route("attendance.leave-types.update", ":id") }}'.replace(':id', id);
        new bootstrap.Modal(document.getElementById('editLeaveTypeModal')).show();
    }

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

