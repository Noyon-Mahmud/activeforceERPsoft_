@extends('layouts.app')

@section('title', 'Salary Structure')
@section('page-title', 'Salary Structure')

@section('content')

<div class="row mb-4">
    <div class="col-md-12 text-end">
        <a href="{{ route('payment.salary-structure.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>New Salary Structure
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Salary Structure List</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Basic Salary</th>
                        <th>Allowances</th>
                        <th>Deductions</th>
                        <th>Gross Salary</th>
                        <th>Net Salary</th>
                        <th>Effective From</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($structures as $structure)
                        <tr>
                            <td>{{ $structure->employee->full_name }}</td>
                            <td>৳{{ number_format($structure->basic_salary, 2) }}</td>
                            <td>৳{{ number_format($structure->total_allowances, 2) }}</td>
                            <td>৳{{ number_format($structure->total_deductions, 2) }}</td>
                            <td>৳{{ number_format($structure->gross_salary, 2) }}</td>
                            <td><strong>৳{{ number_format($structure->net_salary, 2) }}</strong></td>
                            <td>{{ $structure->effective_from ? $structure->effective_from->format('d/m/Y') : 'N/A' }}</td>
                            <td>
                                @if($structure->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('payment.salary-structure.edit', $structure->id) }}" 
                                   class="btn btn-sm btn-primary" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>No salary structures found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($structures->hasPages())
            <div class="mt-3">
                {{ $structures->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
