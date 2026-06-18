@extends('layouts.app')

@section('title', 'Payment Management')
@section('page-title', 'Payment Management')

@section('content')
@php
    $settings = \App\Models\Settings::getSettings();
@endphp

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

<!-- Statistics Cards -->
<style>
    .summary-card {
        border: 2px solid #005BAA;
        border-radius: 5px;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    .btn-group .btn {
        margin: 0 2px;
    }
    .btn-group .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
</style>
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white summary-card">
            <div class="card-body" style="padding: 20px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title mb-2" style="opacity: 0.9; font-size: 0.9rem; font-weight: 500;">
                            <i class="fas fa-list me-2"></i>Total Payments
                        </h6>
                        <h3 class="mb-0" style="font-weight: 700; font-size: 2rem;">{{ $stats['total'] }}</h3>
                    </div>
                    <div style="opacity: 0.2;">
                        <i class="fas fa-list fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white summary-card">
            <div class="card-body" style="padding: 20px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title mb-2" style="opacity: 0.9; font-size: 0.9rem; font-weight: 500;">
                            <i class="fas fa-check-circle me-2"></i>Paid
                        </h6>
                        <h3 class="mb-0" style="font-weight: 700; font-size: 2rem;">{{ $stats['paid'] }}</h3>
                    </div>
                    <div style="opacity: 0.2;">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white summary-card">
            <div class="card-body" style="padding: 20px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title mb-2" style="opacity: 0.9; font-size: 0.9rem; font-weight: 500;">
                            <i class="fas fa-clock me-2"></i>Pending
                        </h6>
                        <h3 class="mb-0" style="font-weight: 700; font-size: 2rem;">{{ $stats['pending'] }}</h3>
                    </div>
                    <div style="opacity: 0.2;">
                        <i class="fas fa-clock fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white summary-card">
            <div class="card-body" style="padding: 20px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title mb-2" style="opacity: 0.9; font-size: 0.9rem; font-weight: 500;">
                            <i class="fas fa-money-bill-wave me-2"></i>Total Amount
                        </h6>
                        <h3 class="mb-0" style="font-weight: 700; font-size: 1.5rem;">{{ number_format($stats['total_amount'], 2) }}</h3>
                    </div>
                    <div style="opacity: 0.2;">
                        <i class="fas fa-money-bill-wave fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters & Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body" style="padding: 25px;">
                <!-- All Salary List Toggle -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center justify-content-between p-3" style="border: 2px solid #005BAA; border-radius: 5px; background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important; box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0, 91, 170, 0.3)'" onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(0, 91, 170, 0.2)'">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-list-alt text-white me-3" style="font-size: 1.5rem;"></i>
                                <div>
                                    <h6 class="mb-0 text-white" style="font-weight: 600;">All Salary List</h6>
                                    <small class="text-white" style="opacity: 0.9;">View all salary payments regardless of month</small>
                                </div>
                            </div>
                            <label class="switch mb-0">
                                <input type="checkbox" id="allSalaryToggle" {{ request()->has('all') ? 'checked' : '' }} onchange="toggleAllSalary()">
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Search Filter for All Salary List -->
                <div class="row align-items-end mb-3" id="allSalaryFilterSection" style="{{ !request()->has('all') ? 'display: none;' : '' }}">
                    <div class="col-md-3 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-user me-2"></i>Employee
                        </label>
                        <select class="form-select" id="allFilterEmployee" onchange="filterAllSalary()"
                                style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <option value="">All Employees</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-info-circle me-2"></i>Status
                        </label>
                        <select class="form-select" id="allFilterStatus" onchange="filterAllSalary()"
                                style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-search me-2"></i>Search
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: #f8f9fa; border: 1.5px solid #e0e0e0; border-right: none; border-radius: 8px 0 0 8px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control" id="allFilterSearch" 
                                   value="{{ request()->get('search', '') }}"
                                   placeholder="Search by employee name or ID..."
                                   onkeyup="debounceAllSearch()"
                                   style="border: 1.5px solid #e0e0e0; border-left: none; border-radius: 0 8px 8px 0; padding: 10px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.parentElement.previousElementSibling.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.parentElement.previousElementSibling.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <a href="{{ route('payment.export.all', ['status' => $status, 'employee_id' => $employeeId, 'search' => request()->get('search')]) }}" 
                               class="btn btn-danger btn-sm px-3 py-2" target="_blank" rel="noopener">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="row align-items-end" id="filterSection" style="{{ request()->has('all') ? 'display: none;' : '' }}">
                    <div class="col-md-2 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-calendar-alt me-2"></i>Month
                        </label>
                        <input type="month" class="form-control" id="filterMonth" value="{{ $month }}" onchange="filterPayment()"
                               style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                               onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-user me-2"></i>Employee
                        </label>
                        <select class="form-select" id="filterEmployee" onchange="filterPayment()"
                                style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <option value="">All Employees</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-info-circle me-2"></i>Status
                        </label>
                        <select class="form-select" id="filterStatus" onchange="filterPayment()"
                                style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            <i class="fas fa-search me-2"></i>Search
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: #f8f9fa; border: 1.5px solid #e0e0e0; border-right: none; border-radius: 8px 0 0 8px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control" id="filterSearch" 
                                   value="{{ request()->get('search', '') }}"
                                   placeholder="Search by employee name or ID..."
                                   onkeyup="debounceSearch()"
                                   style="border: 1.5px solid #e0e0e0; border-left: none; border-radius: 0 8px 8px 0; padding: 10px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.parentElement.previousElementSibling.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.parentElement.previousElementSibling.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <a href="{{ route('payment.salary-structure') }}" class="btn btn-outline-primary btn-sm px-3 py-2">
                                <i class="fas fa-cog me-2"></i>Salary Structure
                            </a>
                            <button type="button" class="btn btn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#calculateSalaryModal"
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; font-weight: 600;">
                                <i class="fas fa-calculator me-2"></i>Calculate Salary
                            </button>
                            <a href="{{ route('payment.export.all', ['status' => $status, 'employee_id' => $employeeId, 'search' => request()->get('search')]) }}" 
                               class="btn btn-danger btn-sm px-3 py-2" target="_blank" rel="noopener">
                                <i class="fas fa-file-pdf me-1"></i>Export All PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment List -->
<div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
    <div class="card-header" style="border: 2px solid #005BAA; border-radius: 5px 5px 0 0; background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important; box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2); transition: transform 0.2s, box-shadow 0.2s; padding: 20px 25px;">
        <h5 class="mb-0 text-white" style="font-weight: 600;">
            <i class="fas fa-list me-2"></i>
            {{ request()->has('all') ? 'All Salary Payment List' : 'Payment List' }}
            @if(request()->has('all'))
                <span class="badge bg-light text-primary ms-2" style="font-size: 0.75rem;">All Time</span>
            @endif
        </h5>
    </div>
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Month</th>
                        <th>Working Days</th>
                        <th>Attendance</th>
                        <th>Absent</th>
                        <th>Leave</th>
                        <th>Total Salary</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->employee->full_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_month . '-01')->format('M Y') }}</td>
                            <td>{{ $payment->working_days }}</td>
                            <td><span class="badge bg-success">{{ $payment->present_days }}</span></td>
                            <td><span class="badge bg-danger">{{ $payment->absent_days }}</span></td>
                            <td><span class="badge bg-info">{{ $payment->leave_days }}</span></td>
                            <td>৳{{ number_format($payment->gross_salary, 2) }}</td>
                            <td><strong>৳{{ number_format($payment->net_salary, 2) }}</strong></td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'partial' => 'info',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusNames = [
                                        'pending' => 'Pending',
                                        'paid' => 'Paid',
                                        'partial' => 'Partial',
                                        'cancelled' => 'Cancelled'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$payment->payment_status] ?? 'secondary' }}">
                                    {{ $statusNames[$payment->payment_status] ?? $payment->payment_status }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('payment.print', $payment) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="View PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="{{ route('payment.edit', $payment) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletePayment({{ $payment->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @if($payment->payment_status === 'pending')
                                        <button class="btn btn-sm btn-outline-success" onclick="processPayment({{ $payment->id }})" title="Process Payment">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>No payments found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="mt-3">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Calculate Salary Modal -->
<div class="modal fade" id="calculateSalaryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
            <form action="{{ route('payment.calculate') }}" method="POST" id="calculateSalaryForm">
                @csrf
                <div class="modal-header" style="background: white; border-bottom: 2px solid #f0f0f0; border-radius: 12px 12px 0 0; padding: 20px 25px;">
                    <h5 class="modal-title mb-0" style="color: #333; font-weight: 600;">
                        <i class="fas fa-calculator me-2" style="color: #667eea;"></i>Calculate Salary
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding: 25px;">
                    <div class="mb-4">
                        <label for="employee_id" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            Employee <span class="text-danger">*</span>
                        </label>

                        <!-- Employee Quick Search (by name or code) -->
                        <div class="input-group mb-2">
                            <span class="input-group-text" style="background: #f8f9fa; border-radius: 8px 0 0 8px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text"
                                   id="employeeSearch"
                                   class="form-control"
                                   placeholder="Search by name or employee code..."
                                   oninput="filterEmployeeOptions()"
                                   style="border-radius: 0 8px 8px 0; border: 1.5px solid #e0e0e0; padding: 10px 12px;">
                        </div>

                        <select class="form-select form-select-lg" id="employee_id" name="employee_id" required 
                                style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->full_name }} ({{ $emp->employee_id }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Type employee name বা ID লিখে দ্রুত খুঁজে বের করুন।</small>
                    </div>

                    <!-- Employee Bank & Mobile Banking Details Display -->
                    <div id="employeeBankDetails" style="display: none; margin-top: 20px; margin-bottom: 20px;">
                        <div class="row g-3">
                            <!-- Bank Details Card -->
                            <div class="col-md-6">
                                <div class="card" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden;">
                                    <div class="card-header" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); color: white; padding: 12px 15px; border: none;">
                                        <h6 class="mb-0" style="font-weight: 600; font-size: 0.9rem;">
                                            <i class="fas fa-university me-2"></i>Bank Details
                                        </h6>
                                    </div>
                                    <div class="card-body" style="padding: 15px;">
                                        <div id="bankDetailsContent">
                                            <p class="text-muted mb-0 small">No bank details available</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Mobile Banking Details Card -->
                            <div class="col-md-6">
                                <div class="card" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden;">
                                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 12px 15px; border: none;">
                                        <h6 class="mb-0" style="font-weight: 600; font-size: 0.9rem;">
                                            <i class="fas fa-mobile-alt me-2"></i>Mobile Banking
                                        </h6>
                                    </div>
                                    <div class="card-body" style="padding: 15px;">
                                        <div id="mobileBankingContent">
                                            <p class="text-muted mb-0 small">No mobile banking details available</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="start_date" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                Start Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-lg" id="start_date" name="start_date" 
                                   value="{{ date('Y-m-01') }}" required
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="end_date" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                End Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-lg" id="end_date" name="end_date" 
                                   value="{{ date('Y-m-t') }}" required
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="payment_date" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            Payment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control form-control-lg" id="payment_date" name="payment_date" 
                               value="{{ date('Y-m-d') }}" required
                               style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                               onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="present_days" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                Actual Days Worked
                            </label>
                            <input type="number" class="form-control form-control-lg" id="present_days" name="present_days" 
                                   placeholder="Auto-calculated"
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                            <small class="text-muted" id="days_hint">Calendar days in range: 0</small>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="advance_deduction" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                Advance/Deduction (৳)
                            </label>
                            <input type="number" step="0.01" class="form-control form-control-lg" id="advance_deduction" name="advance_deduction" 
                                   placeholder="0.00"
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="additional_bonus" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                Additional Bonus (৳)
                            </label>
                            <input type="number" step="0.01" class="form-control form-control-lg" id="additional_bonus" name="additional_bonus" 
                                   placeholder="0.00"
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="additional_allowance" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                                Additional Allowance (৳)
                            </label>
                            <input type="number" step="0.01" class="form-control form-control-lg" id="additional_allowance" name="additional_allowance" 
                                   placeholder="0.00"
                                   style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold" style="color: #555; margin-bottom: 8px;">
                            Entry Notes
                        </label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" 
                                  placeholder="e.g. Manpower salary for 10-20 date..."
                                  style="border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                  onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                  onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'"></textarea>
                    </div>
                    <div class="alert alert-info mb-0" style="background: #e3f2fd; border: 1px solid #90caf9; border-radius: 8px; padding: 12px;">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Salary will be calculated based on employee's salary structure and attendance.</small>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa; border-top: 2px solid #f0f0f0; border-radius: 0 0 12px 12px; padding: 20px 25px;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" 
                            style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" 
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 8px; padding: 10px 25px; font-weight: 600;">
                        <i class="fas fa-calculator me-2"></i>Calculate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Process Payment Modal -->
<div class="modal fade" id="processPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="processPaymentForm" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check me-2"></i>Process Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cheque">Cheque</option>
                            <option value="mobile_banking">Mobile Banking</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">Transaction ID</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Process</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Toggle Switch Styles */
.switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.3);
    transition: .4s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: rgba(255, 255, 255, 0.5);
}

input:checked + .slider:before {
    transform: translateX(26px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}

/* Table Improvements */
.table {
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 15px;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
}

.badge {
    padding: 6px 12px;
    font-weight: 500;
    border-radius: 6px;
}

/* Statistics Cards Hover Effect */
.card:hover {
    transform: translateY(-5px);
}

/* Smooth transitions */
* {
    transition: all 0.3s ease;
}
</style>

<script>
// Debounce function for search
let searchTimeout;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        filterPayment();
    }, 500); // Wait 500ms after user stops typing
}

let allSearchTimeout;
function debounceAllSearch() {
    clearTimeout(allSearchTimeout);
    allSearchTimeout = setTimeout(() => {
        filterAllSalary();
    }, 500); // Wait 500ms after user stops typing
}

function filterPayment() {
    const month = document.getElementById('filterMonth').value;
    const employeeId = document.getElementById('filterEmployee').value;
    const status = document.getElementById('filterStatus').value;
    const search = document.getElementById('filterSearch')?.value || '';
    let url = '/payment?month=' + month + '&status=' + status;
    if (employeeId) {
        url += '&employee_id=' + employeeId;
    }
    if (search) {
        url += '&search=' + encodeURIComponent(search);
    }
    window.location.href = url;
}

function filterAllSalary() {
    const employeeId = document.getElementById('allFilterEmployee')?.value;
    const status = document.getElementById('allFilterStatus')?.value;
    const search = document.getElementById('allFilterSearch')?.value || '';
    let url = '/payment?all=1';
    if (employeeId) {
        url += '&employee_id=' + employeeId;
    }
    if (status && status !== 'all') {
        url += '&status=' + status;
    }
    if (search) {
        url += '&search=' + encodeURIComponent(search);
    }
    window.location.href = url;
}

function toggleAllSalary() {
    const toggle = document.getElementById('allSalaryToggle');
    const filterSection = document.getElementById('filterSection');
    const allSalaryFilterSection = document.getElementById('allSalaryFilterSection');
    
    if (toggle.checked) {
        // Show all salary list
        filterSection.style.display = 'none';
        if (allSalaryFilterSection) allSalaryFilterSection.style.display = 'flex';
        filterAllSalary();
    } else {
        // Show filtered by month
        filterSection.style.display = 'flex';
        if (allSalaryFilterSection) allSalaryFilterSection.style.display = 'none';
        filterPayment();
    }
}

// Auto-calculate days in range
function updateDaysCount() {
    const startStr = document.getElementById('start_date').value;
    const endStr = document.getElementById('end_date').value;
    const presentDaysInput = document.getElementById('present_days');
    const hint = document.getElementById('days_hint');

    if (startStr && endStr) {
        const start = new Date(startStr);
        const end = new Date(endStr);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if (end >= start) {
            hint.innerText = 'Calendar days in range: ' + diffDays;
            // Suggest the count to the input if empty or was previously auto-filled
            if (!presentDaysInput.value || presentDaysInput.dataset.autofilled === 'true') {
                presentDaysInput.value = diffDays;
                presentDaysInput.dataset.autofilled = 'true';
            }
        } else {
            hint.innerText = 'End date cannot be before start date';
            presentDaysInput.value = '';
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const presentDaysInput = document.getElementById('present_days');

    if (startInput && endInput) {
        startInput.addEventListener('change', updateDaysCount);
        endInput.addEventListener('change', updateDaysCount);
        updateDaysCount();
    }

    if (presentDaysInput) {
        presentDaysInput.addEventListener('input', function() {
            this.dataset.autofilled = 'false';
        });
    }
});

// Employee search inside Calculate Salary modal
function filterEmployeeOptions() {
    const searchInput = document.getElementById('employeeSearch');
    const select = document.getElementById('employee_id');
    if (!searchInput || !select) return;

    const search = searchInput.value.toLowerCase().trim();

    for (let i = 0; i < select.options.length; i++) {
        const option = select.options[i];
        const text = option.text.toLowerCase();

        if (search === '') {
            option.hidden = false;
        } else {
            option.hidden = !text.includes(search);
        }
    }

    // যদি search এর পর current selected option hidden হয়ে যায়, select reset করো
    if (select.selectedOptions.length && select.selectedOptions[0].hidden) {
        select.value = '';
        loadEmployeeBankDetails('');
    }
}

// Load employee bank details when employee is selected
function loadEmployeeBankDetails(employeeId) {
    const bankDetailsDiv = document.getElementById('employeeBankDetails');
    const bankDetailsContent = document.getElementById('bankDetailsContent');
    const mobileBankingContent = document.getElementById('mobileBankingContent');
    
    if (!employeeId || employeeId === '') {
        if (bankDetailsDiv) bankDetailsDiv.style.display = 'none';
        return;
    }

    if (!bankDetailsDiv || !bankDetailsContent || !mobileBankingContent) return;

    // Show loading state
    bankDetailsDiv.style.display = 'block';
    bankDetailsContent.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin text-primary"></i> <small class="text-muted">Loading...</small></div>';
    mobileBankingContent.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin text-primary"></i> <small class="text-muted">Loading...</small></div>';

    // Fetch employee bank details
    fetch(`/hr/employee/${employeeId}/bank-details`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.employee) {
            const emp = data.employee;
            const bank = emp.bank_details;
            const mobile = emp.mobile_banking;

            // Display Bank Details
            let bankHtml = '';
            if (bank.account_holder_name || bank.account_number || bank.bank_name || bank.branch || bank.ifsc_code || bank.routing_number || bank.pan_number) {
                bankHtml = '<div style="font-size: 0.85rem;">';
                if (bank.account_holder_name) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-user me-1 text-primary"></i>Holder:</strong><br><span class="text-dark">${bank.account_holder_name}</span></div>`;
                }
                if (bank.account_number) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-hashtag me-1 text-info"></i>Account:</strong><br><span class="text-dark">${bank.account_number}</span></div>`;
                }
                if (bank.bank_name) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-university me-1 text-success"></i>Bank:</strong><br><span class="text-dark">${bank.bank_name}</span></div>`;
                }
                if (bank.branch) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-map-marker-alt me-1 text-warning"></i>Branch:</strong><br><span class="text-dark">${bank.branch}</span></div>`;
                }
                if (bank.ifsc_code) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-code me-1 text-danger"></i>IFSC:</strong><br><span class="text-dark">${bank.ifsc_code}</span></div>`;
                }
                if (bank.routing_number) {
                    bankHtml += `<div class="mb-2"><strong><i class="fas fa-route me-1 text-secondary"></i>Routing:</strong><br><span class="text-dark">${bank.routing_number}</span></div>`;
                }
                if (bank.pan_number) {
                    bankHtml += `<div class="mb-0"><strong><i class="fas fa-id-card me-1 text-dark"></i>PAN:</strong><br><span class="text-dark">${bank.pan_number}</span></div>`;
                }
                bankHtml += '</div>';
            } else {
                bankHtml = '<p class="text-muted mb-0 small"><i class="fas fa-info-circle me-1"></i>No bank details available</p>';
            }
            bankDetailsContent.innerHTML = bankHtml;

            // Display Mobile Banking Details
            let mobileHtml = '';
            if (mobile.type || mobile.number) {
                mobileHtml = '<div style="font-size: 0.85rem;">';
                if (mobile.type) {
                    const typeColors = {
                        'nagad': 'bg-primary',
                        'bkash': 'bg-success',
                        'rocket': 'bg-info',
                        'upay': 'bg-warning',
                        'other': 'bg-secondary'
                    };
                    const colorClass = typeColors[mobile.type] || 'bg-info';
                    mobileHtml += `<div class="mb-2"><strong><i class="fas fa-mobile-alt me-1 text-primary"></i>Type:</strong><br><span class="badge ${colorClass} text-white" style="font-size: 0.8rem; padding: 4px 8px;">${mobile.type.charAt(0).toUpperCase() + mobile.type.slice(1)}</span></div>`;
                }
                if (mobile.number) {
                    mobileHtml += `<div class="mb-0"><strong><i class="fas fa-phone me-1 text-success"></i>Number:</strong><br><span class="text-dark">${mobile.number}</span></div>`;
                }
                mobileHtml += '</div>';
            } else {
                mobileHtml = '<p class="text-muted mb-0 small"><i class="fas fa-info-circle me-1"></i>No mobile banking details available</p>';
            }
            mobileBankingContent.innerHTML = mobileHtml;
        } else {
            bankDetailsDiv.style.display = 'none';
        }
    })
    .catch(error => {
        console.error('Error loading bank details:', error);
        bankDetailsContent.innerHTML = '<p class="text-danger mb-0 small"><i class="fas fa-exclamation-triangle me-1"></i>Error loading details</p>';
        mobileBankingContent.innerHTML = '<p class="text-danger mb-0 small"><i class="fas fa-exclamation-triangle me-1"></i>Error loading details</p>';
    });
}

// Add event listener for employee selection change
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    if (employeeSelect) {
        employeeSelect.addEventListener('change', function() {
            loadEmployeeBankDetails(this.value);
        });
    }
});

function processPayment(id) {
    document.getElementById('processPaymentForm').action = '/payment/' + id + '/process';
    new bootstrap.Modal(document.getElementById('processPaymentModal')).show();
}

function deletePayment(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this payment? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/payment/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    if (response.status === 403) {
                        throw new Error('You are not authorized to delete this payment');
                    }
                    throw new Error('Server error: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Payment deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to delete payment'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.message || 'Failed to delete payment. Please try again.'
                });
            });
        }
    });
}

// Calculate Salary Form Submission
document.getElementById('calculateSalaryForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Calculating...';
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
