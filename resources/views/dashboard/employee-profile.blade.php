@extends('layouts.app')

@section('title', 'Employee Profile - ' . $employee->full_name)
@section('page-title', 'Employee Profile')

@section('content')
<div class="container-fluid">
    <!-- Action Buttons -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hr') }}">Employees</a></li>
                    <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
                </ol>
            </nav>
            <div>
                <a href="{{ route('hr') }}" class="btn btn-outline-secondary btn-sm me-2">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
                <a href="{{ route('hr.employee.edit', $employee) }}" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-edit me-1"></i>Edit Profile
                </a>
                <a href="{{ route('hr.employee.profile.pdf', $employee) }}" target="_blank" class="btn btn-danger btn-sm ms-2">
                    <i class="fas fa-file-pdf me-1"></i>Profile PDF View
                </a>
            </div>
        </div>
    </div>

<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 30px;
    }
    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .document-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 15px;
        height: 100%;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
    }
    .document-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .file-icon {
        font-size: 2rem;
        color: #667eea;
    }
    .category-section {
        margin-bottom: 30px;
    }
    .category-title {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 600;
        color: white;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }
    .document-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .document-card:hover {
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        transform: translateY(-3px);
        border-color: #667eea;
    }
    .file-icon {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 10px;
    }
</style>

<!-- Sweet Alert for messages -->
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    </script>
@endif

<!-- Profile Header -->
<div class="profile-header">
    <div class="row align-items-center">
        <div class="col-md-3 text-center">
            @if($employee->photo)
                <img src="{{ asset('storage/app/public/' . $employee->photo) }}" alt="Photo" class="profile-photo">
            @else
                <div class="profile-photo d-flex align-items-center justify-content-center bg-white text-primary" style="font-size: 4rem;">
                    <i class="fas fa-user"></i>
                </div>
            @endif
        </div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="mb-2">{{ $employee->full_name }}</h2>
                    <p class="mb-1"><i class="fas fa-id-badge me-2"></i>Employee ID: <strong>{{ $employee->employee_id }}</strong></p>
                    <p class="mb-1"><i class="fas fa-envelope me-2"></i>{{ $employee->email }}</p>
                    @if($employee->phone)
                        <p class="mb-1"><i class="fas fa-phone me-2"></i>{{ $employee->phone }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-3">
                @if($employee->department)
                    <span class="badge bg-light text-dark me-2 px-3 py-2">
                        <i class="fas fa-building me-1"></i>{{ $employee->department->name }}
                    </span>
                @endif
                @if($employee->designation)
                    <span class="badge bg-light text-dark me-2 px-3 py-2">
                        <i class="fas fa-briefcase me-1"></i>{{ $employee->designation->name }}
                    </span>
                @endif
                <span class="badge bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }} px-3 py-2">
                    <i class="fas fa-circle me-1"></i>{{ ucfirst($employee->status) }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Employee Information -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Personal Information</h5>
            </div>
            <div class="card-body" style="padding: 20px;">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong><i class="fas fa-birthday-cake me-2 text-primary"></i>Date of Birth:</strong></td>
                        <td>{{ $employee->date_of_birth ? $employee->date_of_birth->format('d M Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong><i class="fas fa-venus-mars me-2 text-info"></i>Gender:</strong></td>
                        <td>{{ $employee->gender ? ucfirst($employee->gender) : 'N/A' }}</td>
                    </tr>
                    @if($employee->father_name)
                    <tr>
                        <td><strong><i class="fas fa-user-friends me-2 text-secondary"></i>Father's Name:</strong></td>
                        <td>{{ $employee->father_name }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong><i class="fas fa-id-card me-2 text-warning"></i>NID:</strong></td>
                        <td>{{ $employee->nid ?? 'N/A' }}</td>
                    </tr>
                    @if($employee->local_address)
                    <tr>
                        <td><strong><i class="fas fa-map-marker-alt me-2 text-danger"></i>Local Address:</strong></td>
                        <td>{{ $employee->local_address }}</td>
                    </tr>
                    @endif
                    @if($employee->permanent_address)
                    <tr>
                        <td><strong><i class="fas fa-home me-2 text-success"></i>Permanent Address:</strong></td>
                        <td>{{ $employee->permanent_address }}</td>
                    </tr>
                    @endif
                    @if($employee->address)
                    <tr>
                        <td><strong><i class="fas fa-map me-2 text-primary"></i>Address:</strong></td>
                        <td>{{ $employee->address }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Employment Information</h5>
            </div>
            <div class="card-body" style="padding: 20px;">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong><i class="fas fa-calendar-alt me-2 text-success"></i>Joining Date:</strong></td>
                        <td>{{ $employee->joining_date ? $employee->joining_date->format('d M Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong><i class="fas fa-building me-2 text-primary"></i>Department:</strong></td>
                        <td>{{ $employee->department ? $employee->department->name : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong><i class="fas fa-user-tie me-2 text-info"></i>Designation:</strong></td>
                        <td>{{ $employee->designation ? $employee->designation->name : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong><i class="fas fa-money-bill-wave me-2 text-warning"></i>Salary:</strong></td>
                        <td>{{ $employee->salary ? number_format($employee->salary, 2) . ' BDT' : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong><i class="fas fa-toggle-on me-2 text-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}"></i>Status:</strong></td>
                        <td>
                            <span class="badge bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bank Account Details -->
@if($employee->bank_name || $employee->account_number || $employee->account_holder_name)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); color: white; font-weight: 600; padding: 15px 20px;">
                <h5 class="mb-0"><i class="fas fa-university me-2"></i>Bank Account Details</h5>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            @if($employee->account_holder_name)
                            <tr>
                                <td width="40%"><strong><i class="fas fa-user me-2 text-primary"></i>Account Holder Name:</strong></td>
                                <td>{{ $employee->account_holder_name }}</td>
                            </tr>
                            @endif
                            @if($employee->account_number)
                            <tr>
                                <td><strong><i class="fas fa-hashtag me-2 text-info"></i>Account Number:</strong></td>
                                <td>{{ $employee->account_number }}</td>
                            </tr>
                            @endif
                            @if($employee->bank_name)
                            <tr>
                                <td><strong><i class="fas fa-university me-2 text-success"></i>Bank Name:</strong></td>
                                <td>{{ $employee->bank_name }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            @if($employee->branch)
                            <tr>
                                <td width="40%"><strong><i class="fas fa-map-marker-alt me-2 text-warning"></i>Branch:</strong></td>
                                <td>{{ $employee->branch }}</td>
                            </tr>
                            @endif
                            @if($employee->ifsc_code)
                            <tr>
                                <td><strong><i class="fas fa-code me-2 text-danger"></i>IFSC Code:</strong></td>
                                <td>{{ $employee->ifsc_code }}</td>
                            </tr>
                            @endif
                            @if($employee->routing_number)
                            <tr>
                                <td><strong><i class="fas fa-route me-2 text-info"></i>Routing Number:</strong></td>
                                <td>{{ $employee->routing_number }}</td>
                            </tr>
                            @endif
                            @if($employee->pan_number)
                            <tr>
                                <td><strong><i class="fas fa-id-card me-2 text-secondary"></i>PAN Number:</strong></td>
                                <td>{{ $employee->pan_number }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Mobile Banking Details -->
@if($employee->mobile_banking_type || $employee->mobile_banking_number)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; font-weight: 600; padding: 15px 20px;">
                <h5 class="mb-0"><i class="fas fa-mobile-alt me-2"></i>Mobile Banking Details</h5>
            </div>
            <div class="card-body" style="padding: 20px;">
                <table class="table table-borderless">
                    @if($employee->mobile_banking_type)
                    <tr>
                        <td width="40%"><strong><i class="fas fa-mobile-alt me-2 text-primary"></i>Mobile Banking Type:</strong></td>
                        <td>
                            <span class="badge bg-info text-white" style="font-size: 0.9rem; padding: 6px 12px;">
                                {{ ucfirst($employee->mobile_banking_type) }}
                            </span>
                        </td>
                    </tr>
                    @endif
                    @if($employee->mobile_banking_number)
                    <tr>
                        <td><strong><i class="fas fa-phone me-2 text-success"></i>Mobile Banking Number:</strong></td>
                        <td>{{ $employee->mobile_banking_number }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Documents Section -->
<div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
        <h5 class="mb-0"><i class="fas fa-folder-open me-2"></i>Documents</h5>
    </div>
    <div class="card-body">
        @if($documentsByCategory->count() > 0)
            @foreach($documentsByCategory as $category => $documents)
                <div class="category-section">
                    <div class="category-title">
                        <i class="fas fa-folder me-2"></i>{{ $category }} ({{ $documents->count() }})
                    </div>
                    <div class="row g-3">
                        @foreach($documents as $document)
                            <div class="col-md-3 col-sm-6">
                                <div class="document-card">
                                    <div class="text-center mb-2">
                                        <i class="fas {{ $document->file_icon }} file-icon"></i>
                                    </div>
                                    <h6 class="text-center mb-2" style="font-size: 0.9rem; word-break: break-word;">{{ $document->title }}</h6>
                                    <p class="text-muted small text-center mb-1" style="font-size: 0.75rem; word-break: break-all;" title="{{ $document->file_name }}">
                                        {{ strlen($document->file_name) > 20 ? substr($document->file_name, 0, 20) . '...' : $document->file_name }}
                                    </p>
                                    <p class="text-muted small text-center mb-3" style="font-size: 0.7rem;">
                                        <i class="fas fa-calendar me-1"></i>{{ $document->upload_date->format('d M Y') }}
                                        <br>
                                        <i class="fas fa-file me-1"></i>{{ $document->formatted_file_size }}
                                    </p>
                                    <div class="d-flex gap-2 justify-content-center flex-wrap mt-auto">
                                        <a href="{{ route('hr.document.view', $document) }}" target="_blank" class="btn btn-sm btn-primary" style="font-size: 0.8rem; padding: 6px 12px; border-radius: 6px;">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="{{ route('hr.document.download', $document) }}" class="btn btn-sm btn-success" style="font-size: 0.8rem; padding: 6px 12px; border-radius: 6px;">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                        <form action="{{ route('hr.document.delete', $document) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" style="font-size: 0.8rem; padding: 6px 12px; border-radius: 6px;">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No documents uploaded yet. Upload documents to get started!</p>
            </div>
        @endif
    </div>
</div>
</div>

<script>
    function confirmDelete(event) {
        event.preventDefault();
        const form = event.target.closest('form');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endsection

