@extends('layouts.app')

@section('title', isset($structure) ? 'Edit Salary Structure' : 'New Salary Structure')
@section('page-title', isset($structure) ? 'Edit Salary Structure' : 'New Salary Structure')

@section('content')

<style>
    .simple-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        background: white;
    }
    .card-header-simple {
        background: white;
        border-bottom: 2px solid #f0f0f0;
        padding: 20px 25px;
        border-radius: 12px 12px 0 0;
    }
    .card-header-simple h5 {
        margin: 0;
        color: #333;
        font-weight: 600;
        font-size: 1.25rem;
    }
    .form-label-simple {
        font-weight: 500;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    .form-control-simple {
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .form-control-simple:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .btn-simple {
        border-radius: 8px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
</style>

<div class="container-fluid">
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="simple-card">
                <div class="card-header-simple">
                    <h5><i class="fas fa-money-bill-wave me-2"></i>{{ isset($structure) ? 'Edit Salary Structure' : 'New Salary Structure' }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ isset($structure) ? route('payment.salary-structure.update', $structure->id) : route('payment.salary-structure.store') }}" method="POST" id="salaryForm">
                        @csrf
                        @if(isset($structure))
                            @method('PUT')
                        @endif
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label-simple">Employee <span class="text-danger">*</span></label>
                                <select class="form-select form-control-simple" name="employee_id" required {{ isset($structure) ? 'disabled' : '' }}>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ (isset($structure) && $structure->employee_id == $emp->id) || old('employee_id') == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->full_name }} ({{ $emp->employee_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @if(isset($structure))
                                    <input type="hidden" name="employee_id" value="{{ $structure->employee_id }}">
                                @endif
                                @error('employee_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label-simple">Basic Salary <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control form-control-simple" 
                                       name="basic_salary" value="{{ old('basic_salary', isset($structure) ? $structure->basic_salary : '') }}" 
                                       placeholder="Enter basic salary" required>
                                @error('basic_salary')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label-simple">Total Allowances</label>
                                <input type="number" step="0.01" class="form-control form-control-simple" 
                                       name="total_allowance" value="{{ old('total_allowance', isset($totalAllowance) ? $totalAllowance : 0) }}" 
                                       placeholder="0.00">
                                <small class="text-muted">House rent, medical, transport, etc.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-simple">Total Deductions</label>
                                <input type="number" step="0.01" class="form-control form-control-simple" 
                                       name="total_deduction" value="{{ old('total_deduction', isset($totalDeduction) ? $totalDeduction : 0) }}" 
                                       placeholder="0.00">
                                <small class="text-muted">Provident fund, tax, etc.</small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label-simple">Effective From</label>
                                <input type="date" class="form-control form-control-simple" 
                                       name="effective_from" value="{{ old('effective_from', isset($structure) && $structure->effective_from ? $structure->effective_from->format('Y-m-d') : date('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('payment.salary-structure') }}" class="btn btn-light btn-simple">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-simple" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                        <i class="fas fa-save me-2"></i>{{ isset($structure) ? 'Update' : 'Save' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('salaryForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    });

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
</script>

@endsection
