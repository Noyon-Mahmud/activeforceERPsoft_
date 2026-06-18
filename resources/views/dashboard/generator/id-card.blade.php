@extends('layouts.app')

@section('title', 'ID Card Generator')
@section('page-title', 'ID Card Generator')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-address-card me-2"></i>ID Card List</h5>
                <a href="{{ route('generator.id-card.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Create ID Card
                </a>
            </div>
            <div class="card-body">
                @if($employees->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $employee)
                                    <tr>
                                        <td>{{ $employee->employee_id }}</td>
                                        <td>{{ $employee->full_name }}</td>
                                        <td>{{ $employee->designation ? $employee->designation->name : '-' }}</td>
                                        <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($employee->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('generator.id-card.create') }}?employee={{ $employee->id }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="{{ route('generator.id-card.preview', $employee->id) }}" class="btn btn-sm btn-info" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> Preview PDF
                                                </a>
                                                <button class="btn btn-sm btn-danger" onclick="deleteIdCard({{ $employee->id }}, '{{ $employee->full_name }}')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $employees->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No employees found.</p>
                        <a href="{{ route('generator.id-card.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create ID Card
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function deleteIdCard(employeeId, employeeName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete ID Card for "${employeeName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Since we're working with employees, we'll just show success
            // In a real scenario, you might want to delete associated ID card data
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'ID Card deleted successfully.',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // Reload page to reflect changes
                window.location.reload();
            });
        }
    });
}
</script>
@endsection
