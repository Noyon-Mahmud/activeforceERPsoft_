@extends('layouts.app')

@section('title', 'Employee Management')
@section('page-title', 'Employee Management')

@section('content')

<style>
    .stat-card {
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        border: 2px solid #005BAA;
        border-radius: 5px;
        padding: 25px;
        color: white;
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    .stat-card .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
        margin-bottom: 10px;
    }
    .stat-card .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 10px 0;
    }
    .stat-card .stat-label {
        font-size: 1rem;
        opacity: 0.95;
        font-weight: 500;
    }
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
    .card-header-modern.success,
    .card-header-modern.info {
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important;
        border: 2px solid #005BAA;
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
    .employee-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .badge-modern {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .search-box {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }
    .search-box:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .form-control-modern, .form-select-modern {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .form-control-modern:focus, .form-select-modern:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .list-item-modern {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 8px;
        background: #f8f9fa;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }
    .list-item-modern:hover {
        background: #e9ecef;
        border-left-color: #667eea;
        transform: translateX(5px);
    }
    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .modal-header {
        border-radius: 16px 16px 0 0;
        border-bottom: none;
        padding: 25px;
    }
    .modal-body {
        padding: 25px;
    }
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
</style>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number">{{ $totalEmployees }}</div>
            <div class="stat-label">Total Employees</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-number">{{ $activeEmployees }}</div>
            <div class="stat-label">Active Employees</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-number">{{ $departments->count() }}</div>
            <div class="stat-label">Departments</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="stat-number">{{ $designations->count() }}</div>
            <div class="stat-label">Designations</div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <!-- Employee List - Full Width -->
    <div class="col-12 mb-4">
        <div class="modern-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-users me-2"></i>Employee List
                </div>
                <div>
                    <button type="button" id="bulkDeleteBtn" class="btn btn-warning btn-sm btn-modern me-2" onclick="bulkDeleteEmployees()" style="display: none;">
                        <i class="fas fa-trash me-1"></i>Delete Selected (<span id="selectedCount">0</span>)
                    </button>
                    <a href="{{ route('hr.employee.create') }}" class="btn btn-light btn-sm btn-modern">
                        <i class="fas fa-plus me-1"></i>Add New Employee
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Search and Filter Section -->
                <div class="filter-section">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="employeeSearch" class="form-control search-box border-start-0" placeholder="Search by name, email, or ID...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select id="statusFilter" class="form-select form-select-modern">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="terminated">Terminated</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="departmentFilter" class="form-select form-select-modern">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                        <div class="text-muted small">
                            Filter the list and export exactly what you see to PDF.
                        </div>
                        <button type="button" id="downloadPdfBtn" class="btn btn-danger btn-modern">
                            <i class="fas fa-file-pdf me-1"></i> Export PDF
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                    <table class="table table-modern mb-0">
                        <thead style="position: sticky; top: 0; z-index: 10; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAllEmployees" onchange="toggleSelectAllEmployees(this)">
                                </th>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="employeeTableBody">
                            @forelse($employees as $employee)
                                <tr data-status="{{ $employee->status }}" data-department="{{ $employee->department_id }}" data-search="{{ strtolower($employee->employee_id . ' ' . $employee->full_name . ' ' . $employee->email) }}">
                                    <td>
                                        <input type="checkbox" class="employee-checkbox" 
                                               data-id="{{ $employee->id }}"
                                               data-name="{{ $employee->full_name }}"
                                               onchange="updateSelectedEmployeeCount()">
                                    </td>
                                    <td><strong>{{ $employee->employee_id }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($employee->photo)
                                                <img src="{{ asset('storage/app/public/' . $employee->photo) }}" alt="Photo" class="employee-avatar me-2">
                                            @else
                                                <div class="employee-avatar me-2 d-flex align-items-center justify-content-center bg-primary text-white">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $employee->full_name }}</div>
                                                @if($employee->phone)
                                                    <small class="text-muted">{{ $employee->phone }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $employee->email }}" class="text-decoration-none">
                                            {{ $employee->email }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($employee->department)
                                            <span class="badge bg-secondary">{{ $employee->department->name }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->designation)
                                            <span class="badge bg-info">{{ $employee->designation->name }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-modern bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($employee->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('hr.employee.profile', $employee) }}" class="btn btn-sm btn-outline-info" title="View Profile">
                                                <i class="fas fa-user"></i>
                                            </a>
                                            <a href="{{ route('hr.employee.edit', $employee) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('hr.employee.profile.pdf', $employee) }}" class="btn btn-sm btn-outline-danger" title="Profile PDF" target="_blank">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <form action="{{ route('hr.employee.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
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
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p class="mb-0">No employees found. Add your first employee to get started!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($employees->hasPages())
                    <div class="p-3 border-top">
                        {{ $employees->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-height: 90vh;">
            <form action="{{ route('hr.employee.store') }}" method="POST" enctype="multipart/form-data" id="addEmployeeForm">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 16px 16px 0 0; padding: 25px; position: sticky; top: 0; z-index: 10;">
                    <h5 class="modal-title" style="font-size: 1.5rem; font-weight: 600;">
                        <i class="fas fa-user-plus me-2"></i>Add New Employee
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="padding: 30px; max-height: calc(90vh - 150px); overflow-y: auto;">
                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- Personal Details Section -->
                            <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                                    <i class="fas fa-user me-2"></i>Personal Details
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <div class="mb-3 text-center">
                                        <div id="photoPreview" style="width: 200px; height: 166px; border: 2px dashed #e9ecef; border-radius: 8px; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; overflow: hidden;">
                                            <i class="fas fa-camera fa-3x text-muted" id="photoIcon"></i>
                                            <img id="photoPreviewImg" src="" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <label for="photo" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-image me-1"></i>Select image
                                        </label>
                                        <input type="file" class="d-none" id="photo" name="photo" accept="image/*" onchange="previewPhoto(this)">
                                        <div class="mt-2">
                                            <small class="text-danger"><strong>NOTE! Image Size must be (872px by 724px)</strong></small>
                                        </div>
                                        @error('photo')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                               id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Employee Name" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="father_name" class="form-label fw-semibold">Father's Name</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                               id="father_name" name="father_name" value="{{ old('father_name') }}" placeholder="Father Name">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="gender" class="form-label fw-semibold">Gender</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label fw-semibold">Phone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contact Number">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="local_address" class="form-label fw-semibold">Local Address</label>
                                        <textarea class="form-control @error('local_address') is-invalid @enderror" 
                                                  id="local_address" name="local_address" rows="2">{{ old('local_address') }}</textarea>
                                        @error('local_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="permanent_address" class="form-label fw-semibold">Permanent Address</label>
                                        <textarea class="form-control @error('permanent_address') is-invalid @enderror" 
                                                  id="permanent_address" name="permanent_address" rows="2">{{ old('permanent_address') }}</textarea>
                                        @error('permanent_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Company Details Section -->
                            <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <div class="card-header" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); color: white; font-weight: 600; padding: 15px 20px;">
                                    <i class="fas fa-briefcase me-2"></i>Company Details
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <div class="mb-3">
                                        <label for="employee_id" class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('employee_id') is-invalid @enderror" 
                                               id="employee_id" name="employee_id" value="{{ old('employee_id') }}" placeholder="Employee ID" required>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="department_id" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                                        <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                                            <option value="">Select Department</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('department_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="designation_id" class="form-label fw-semibold">Designation <span class="text-danger">*</span></label>
                                        <select class="form-select @error('designation_id') is-invalid @enderror" id="designation_id" name="designation_id" required>
                                            <option value="">Select Designation</option>
                                            @foreach($designations as $desig)
                                                <option value="{{ $desig->id }}" {{ old('designation_id') == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('designation_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="joining_date" class="form-label fw-semibold">Date of Joining</label>
                                        <input type="date" class="form-control @error('joining_date') is-invalid @enderror" 
                                               id="joining_date" name="joining_date" value="{{ old('joining_date') }}">
                                        @error('joining_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="salary" class="form-label fw-semibold">Joining Salary</label>
                                        <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                               id="salary" name="salary" value="{{ old('salary') }}" placeholder="Current Salary">
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Account Details Section -->
                            <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <div class="card-header" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); color: white; font-weight: 600; padding: 15px 20px;">
                                    <i class="fas fa-university me-2"></i>Bank Account Details
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <div class="mb-3">
                                        <label for="account_holder_name" class="form-label fw-semibold">Account Holder Name</label>
                                        <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" 
                                               id="account_holder_name" name="account_holder_name" value="{{ old('account_holder_name') }}" placeholder="Account Holder Name">
                                        @error('account_holder_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_number" class="form-label fw-semibold">Account Number</label>
                                        <input type="text" class="form-control @error('account_number') is-invalid @enderror" 
                                               id="account_number" name="account_number" value="{{ old('account_number') }}" placeholder="Account Number">
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="bank_name" class="form-label fw-semibold">Bank Name</label>
                                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                               id="bank_name" name="bank_name" value="{{ old('bank_name') }}" placeholder="BANK Name">
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="ifsc_code" class="form-label fw-semibold">IFSC Code</label>
                                        <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror" 
                                               id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code') }}" placeholder="IFSC Code">
                                        @error('ifsc_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="routing_number" class="form-label fw-semibold">Routing Number</label>
                                        <input type="text" class="form-control @error('routing_number') is-invalid @enderror" 
                                               id="routing_number" name="routing_number" value="{{ old('routing_number') }}" placeholder="Routing Number">
                                        @error('routing_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="pan_number" class="form-label fw-semibold">PAN Number</label>
                                        <input type="text" class="form-control @error('pan_number') is-invalid @enderror" 
                                               id="pan_number" name="pan_number" value="{{ old('pan_number') }}" placeholder="PAN Number">
                                        @error('pan_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="branch" class="form-label fw-semibold">Branch</label>
                                        <input type="text" class="form-control @error('branch') is-invalid @enderror" 
                                               id="branch" name="branch" value="{{ old('branch') }}" placeholder="BRANCH">
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Banking Details Section -->
                            <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; font-weight: 600; padding: 15px 20px;">
                                    <i class="fas fa-mobile-alt me-2"></i>Mobile Banking Details
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <div class="mb-3">
                                        <label for="mobile_banking_type" class="form-label fw-semibold">Mobile Banking Type</label>
                                        <select class="form-select @error('mobile_banking_type') is-invalid @enderror" 
                                                id="mobile_banking_type" name="mobile_banking_type">
                                            <option value="">Select Mobile Banking</option>
                                            <option value="nagad" {{ old('mobile_banking_type') == 'nagad' ? 'selected' : '' }}>Nagad</option>
                                            <option value="bkash" {{ old('mobile_banking_type') == 'bkash' ? 'selected' : '' }}>bKash</option>
                                            <option value="rocket" {{ old('mobile_banking_type') == 'rocket' ? 'selected' : '' }}>Rocket</option>
                                            <option value="upay" {{ old('mobile_banking_type') == 'upay' ? 'selected' : '' }}>Upay</option>
                                            <option value="other" {{ old('mobile_banking_type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('mobile_banking_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="mobile_banking_number" class="form-label fw-semibold">Mobile Banking Number</label>
                                        <input type="text" class="form-control @error('mobile_banking_number') is-invalid @enderror" 
                                               id="mobile_banking_number" name="mobile_banking_number" value="{{ old('mobile_banking_number') }}" placeholder="e.g., 01712345678">
                                        @error('mobile_banking_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Login Section (Full Width) -->
                    <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                            <i class="fas fa-key me-2"></i>Account Login
                        </div>
                        <div class="card-body" style="padding: 20px;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="••••••" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section (Full Width) -->
                    <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                            <i class="fas fa-file-alt me-2"></i>Documents
                        </div>
                        <div class="card-body" style="padding: 20px;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="resume" class="form-label fw-semibold">Resume</label>
                                    <input type="file" class="form-control @error('resume') is-invalid @enderror" 
                                           id="resume" name="resume" accept=".pdf,.doc,.docx">
                                    @error('resume')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="offer_letter" class="form-label fw-semibold">Offer Letter</label>
                                    <input type="file" class="form-control @error('offer_letter') is-invalid @enderror" 
                                           id="offer_letter" name="offer_letter" accept=".pdf,.doc,.docx">
                                    @error('offer_letter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="joining_letter" class="form-label fw-semibold">Joining Letter</label>
                                    <input type="file" class="form-control @error('joining_letter') is-invalid @enderror" 
                                           id="joining_letter" name="joining_letter" accept=".pdf,.doc,.docx">
                                    @error('joining_letter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contract_agreement" class="form-label fw-semibold">Contract and Agreement</label>
                                    <input type="file" class="form-control @error('contract_agreement') is-invalid @enderror" 
                                           id="contract_agreement" name="contract_agreement" accept=".pdf,.doc,.docx">
                                    @error('contract_agreement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="id_proof" class="form-label fw-semibold">ID Proof</label>
                                    <input type="file" class="form-control @error('id_proof') is-invalid @enderror" 
                                           id="id_proof" name="id_proof" accept=".pdf,.jpg,.jpeg,.png">
                                    @error('id_proof')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa; border-radius: 0 0 16px 16px; padding: 20px 30px; position: sticky; bottom: 0; z-index: 10;">
                    <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-success btn-modern" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white;">
                        <i class="fas fa-save me-1"></i>Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-height: 90vh;">
            <form id="editEmployeeForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 16px 16px 0 0; padding: 25px; position: sticky; top: 0; z-index: 10;">
                    <h5 class="modal-title" style="font-size: 1.5rem; font-weight: 600;">
                        <i class="fas fa-user-edit me-2"></i>Edit Employee Information
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding: 30px; max-height: calc(90vh - 200px); overflow-y: auto;">
                    <!-- Basic Information Section -->
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #667eea; font-weight: 600; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                            <i class="fas fa-user me-2"></i>Basic Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_employee_id" class="form-label fw-semibold">
                                    <i class="fas fa-id-badge me-1 text-primary"></i>Employee ID <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-modern" id="edit_employee_id" name="employee_id" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_status" class="form-label fw-semibold">
                                    <i class="fas fa-toggle-on me-1 text-success"></i>Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-modern" id="edit_status" name="status" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="terminated">Terminated</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_first_name" class="form-label fw-semibold">
                                    <i class="fas fa-signature me-1 text-info"></i>First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-modern" id="edit_first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_last_name" class="form-label fw-semibold">
                                    <i class="fas fa-signature me-1 text-info"></i>Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-modern" id="edit_last_name" name="last_name" required>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #11998e; font-weight: 600; border-bottom: 2px solid #11998e; padding-bottom: 10px;">
                            <i class="fas fa-address-book me-2"></i>Contact Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1 text-danger"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control form-control-modern" id="edit_email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_phone" class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1 text-success"></i>Phone
                                </label>
                                <input type="text" class="form-control form-control-modern" id="edit_phone" name="phone" placeholder="+1234567890">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="edit_address" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1 text-warning"></i>Address
                                </label>
                                <textarea class="form-control form-control-modern" id="edit_address" name="address" rows="2" placeholder="Enter full address"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Details Section -->
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #f5576c; font-weight: 600; border-bottom: 2px solid #f5576c; padding-bottom: 10px;">
                            <i class="fas fa-id-card me-2"></i>Personal Details
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_date_of_birth" class="form-label fw-semibold">
                                    <i class="fas fa-birthday-cake me-1 text-primary"></i>Date of Birth
                                </label>
                                <input type="date" class="form-control form-control-modern" id="edit_date_of_birth" name="date_of_birth">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_gender" class="form-label fw-semibold">
                                    <i class="fas fa-venus-mars me-1 text-info"></i>Gender
                                </label>
                                <select class="form-select form-select-modern" id="edit_gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_nid" class="form-label fw-semibold">
                                    <i class="fas fa-id-card me-1 text-secondary"></i>National ID (NID)
                                </label>
                                <input type="text" class="form-control form-control-modern" id="edit_nid" name="nid" placeholder="Enter NID number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_photo" class="form-label fw-semibold">
                                    <i class="fas fa-camera me-1 text-success"></i>Photo
                                </label>
                                <input type="file" class="form-control form-control-modern" id="edit_photo" name="photo" accept="image/*">
                                <small class="text-muted">Max size: 2MB (JPEG, PNG, JPG, GIF)</small>
                                <div id="current_photo" class="mt-2"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Employment Information Section -->
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #3498db; font-weight: 600; border-bottom: 2px solid #3498db; padding-bottom: 10px;">
                            <i class="fas fa-briefcase me-2"></i>Employment Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_department_id" class="form-label fw-semibold">
                                    <i class="fas fa-building me-1 text-primary"></i>Department
                                </label>
                                <select class="form-select form-select-modern" id="edit_department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_designation_id" class="form-label fw-semibold">
                                    <i class="fas fa-user-tie me-1 text-info"></i>Designation
                                </label>
                                <select class="form-select form-select-modern" id="edit_designation_id" name="designation_id">
                                    <option value="">Select Designation</option>
                                    @foreach($designations as $desig)
                                        <option value="{{ $desig->id }}">{{ $desig->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_joining_date" class="form-label fw-semibold">
                                    <i class="fas fa-calendar-alt me-1 text-success"></i>Joining Date
                                </label>
                                <input type="date" class="form-control form-control-modern" id="edit_joining_date" name="joining_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_salary" class="form-label fw-semibold">
                                    <i class="fas fa-money-bill-wave me-1 text-warning"></i>Salary
                                </label>
                                <input type="number" step="0.01" class="form-control form-control-modern" id="edit_salary" name="salary" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes Section -->
                    <div class="mb-3">
                        <h6 class="mb-3" style="color: #9b59b6; font-weight: 600; border-bottom: 2px solid #9b59b6; padding-bottom: 10px;">
                            <i class="fas fa-sticky-note me-2"></i>Additional Notes
                        </h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="edit_notes" class="form-label fw-semibold">
                                    <i class="fas fa-comment-alt me-1 text-secondary"></i>Notes
                                </label>
                                <textarea class="form-control form-control-modern" id="edit_notes" name="notes" rows="3" placeholder="Additional notes about the employee"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa; border-radius: 0 0 16px 16px; padding: 20px 30px; position: sticky; bottom: 0; z-index: 10;">
                    <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-warning btn-modern" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; color: white;">
                        <i class="fas fa-save me-1"></i>Update Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let employeesData = @json($employeesData);
const employeePdfExportUrl = @json(route('hr.employee.export.pdf'));

document.addEventListener('DOMContentLoaded', function() {
    // Search and Filter Functionality
    const searchInput = document.getElementById('employeeSearch');
    const statusFilter = document.getElementById('statusFilter');
    const departmentFilter = document.getElementById('departmentFilter');
    const tableBody = document.getElementById('employeeTableBody');
    const rows = tableBody.querySelectorAll('tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const departmentValue = departmentFilter.value;

        rows.forEach(row => {
            const searchData = row.getAttribute('data-search') || '';
            const status = row.getAttribute('data-status') || '';
            const department = row.getAttribute('data-department') || '';

            const matchesSearch = searchData.includes(searchTerm);
            const matchesStatus = !statusValue || status === statusValue;
            const matchesDepartment = !departmentValue || department === departmentValue;

            if (matchesSearch && matchesStatus && matchesDepartment) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterTable);
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', filterTable);
    }
    if (departmentFilter) {
        departmentFilter.addEventListener('change', filterTable);
    }

    const pdfButton = document.getElementById('downloadPdfBtn');

    function exportFilteredPdf() {
        const params = new URLSearchParams();

        if (searchInput && searchInput.value.trim()) {
            params.append('search', searchInput.value.trim());
        }
        if (statusFilter && statusFilter.value) {
            params.append('status', statusFilter.value);
        }
        if (departmentFilter && departmentFilter.value) {
            params.append('department_id', departmentFilter.value);
        }

        const url = params.toString() ? `${employeePdfExportUrl}?${params.toString()}` : employeePdfExportUrl;
        window.open(url, '_blank');
    }

    if (pdfButton) {
        pdfButton.addEventListener('click', exportFilteredPdf);
    }

    // Photo Preview Function
    window.previewPhoto = function(input) {
        const preview = document.getElementById('photoPreviewImg');
        const icon = document.getElementById('photoIcon');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (icon) icon.style.display = 'none';
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
            if (icon) icon.style.display = 'block';
        }
    };

    // Edit Employee Function
    window.editEmployee = function(employeeId) {
        const employee = employeesData[employeeId];
        if (!employee) {
            alert('Employee not found!');
            return;
        }

        const editForm = document.getElementById('editEmployeeForm');
        const editModal = document.getElementById('editEmployeeModal');
        
        if (!editForm || !editModal) {
            alert('Modal elements not found!');
            return;
        }

        // Set form action
        editForm.action = `/hr/employee/${employeeId}`;
        
        // Fill form fields
        document.getElementById('edit_employee_id').value = employee.employee_id || '';
        document.getElementById('edit_first_name').value = employee.first_name || '';
        document.getElementById('edit_last_name').value = employee.last_name || '';
        document.getElementById('edit_email').value = employee.email || '';
        document.getElementById('edit_phone').value = employee.phone || '';
        document.getElementById('edit_date_of_birth').value = employee.date_of_birth || '';
        document.getElementById('edit_gender').value = employee.gender || '';
        document.getElementById('edit_address').value = employee.address || '';
        document.getElementById('edit_nid').value = employee.nid || '';
        document.getElementById('edit_department_id').value = employee.department_id || '';
        document.getElementById('edit_designation_id').value = employee.designation_id || '';
        document.getElementById('edit_joining_date').value = employee.joining_date || '';
        document.getElementById('edit_salary').value = employee.salary || '';
        document.getElementById('edit_status').value = employee.status || 'active';
        document.getElementById('edit_notes').value = employee.notes || '';

        // Show current photo
        const currentPhotoDiv = document.getElementById('current_photo');
        if (employee.photo) {
            currentPhotoDiv.innerHTML = `<img src="{{ asset('storage/') }}/${employee.photo}" alt="Current Photo" style="max-height: 100px; border-radius: 8px; border: 2px solid #e9ecef;">`;
        } else {
            currentPhotoDiv.innerHTML = '<small class="text-muted">No photo uploaded</small>';
        }

        // Show modal
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(editModal);
            modal.show();
        } else {
            editModal.classList.add('show');
            editModal.style.display = 'block';
            document.body.classList.add('modal-open');
        }
    };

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
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Select All Employees functionality
function toggleSelectAllEmployees(checkbox) {
    const checkboxes = document.querySelectorAll('.employee-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateSelectedEmployeeCount();
}

// Update selected employee count
function updateSelectedEmployeeCount() {
    const selected = document.querySelectorAll('.employee-checkbox:checked');
    const count = selected.length;
    document.getElementById('selectedCount').textContent = count;
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    if (bulkDeleteBtn) {
        bulkDeleteBtn.style.display = count > 0 ? 'inline-block' : 'none';
    }
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.employee-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllEmployees');
    if (allCheckboxes.length > 0 && selectAllCheckbox) {
        selectAllCheckbox.checked = selected.length === allCheckboxes.length;
    }
}

// Bulk Delete Employees
function bulkDeleteEmployees() {
    const selected = document.querySelectorAll('.employee-checkbox:checked');
    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Selection',
            text: 'Please select at least one employee to delete.',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const employees = Array.from(selected).map(cb => ({
        id: cb.getAttribute('data-id'),
        name: cb.getAttribute('data-name')
    }));
    
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete ${employees.length} selected employee(s)?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete them!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: `Deleting ${employees.length} employee(s), please wait`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const deletePromises = employees.map(emp => {
                const url = '{{ url("/hr/employee") }}/' + emp.id;
                
                return fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            try {
                                const jsonData = JSON.parse(text);
                                throw new Error(jsonData.message || `HTTP ${response.status}`);
                            } catch (e) {
                                throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
                            }
                        });
                    }
                    // Check if response is redirect (HTML) or JSON
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        // If redirect, return success
                        return { success: true, message: 'Deleted successfully' };
                    }
                });
            });
            
            Promise.allSettled(deletePromises).then(results => {
                const successful = results.filter(r => r.status === 'fulfilled' && (r.value.success || r.value === undefined)).length;
                const failed = results.filter(r => r.status === 'rejected' || (r.status === 'fulfilled' && r.value && !r.value.success)).length;
                
                if (failed === 0) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: `${successful} employee(s) deleted successfully.`,
                        icon: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Partial Success',
                        text: `${successful} employee(s) deleted, ${failed} failed.`,
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            }).catch(error => {
                console.error('Bulk delete error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred during bulk delete.',
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}
</script>
@endsection
