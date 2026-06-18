@extends('layouts.app')

@section('title', 'View Attendance')
@section('page-title', 'Attendance Employee List')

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
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-present { background: #d4edda; color: #155724; }
    .status-absent { background: #f8d7da; color: #721c24; }
    .status-half_day { background: #fff3cd; color: #856404; }
    .status-late { background: #d1ecf1; color: #0c5460; }
    .status-pending { background: #e2e3e5; color: #383d41; }
</style>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.view') }}">Attendance</a></li>
                    <li class="breadcrumb-item active">attendance</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-9">
            <form method="GET" action="{{ route('attendance.view') }}" class="row g-2 align-items-center" id="attendanceFilterForm">
                <div class="col-md-3">
                    <label class="form-label mb-1 small text-muted">From</label>
                    <input type="date" class="form-control" name="date_from" id="date_from" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1 small text-muted">To</label>
                    <input type="date" class="form-control" name="date_to" id="date_to" value="{{ $dateTo }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1 small text-muted">Quick Date</label>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control" id="quick_date" placeholder="Pick a day">
                        <button type="button" id="btn_today" class="btn btn-outline-primary btn-sm">Today</button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label mb-1 small text-muted">Employee</label>
                    <select class="form-select" name="employee_id" id="employee_id">
                        <option value="">All</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary mt-3 mt-md-4">Search</button>
                </div>
            </form>
        </div>
        <div class="col-lg-3 text-end mt-2 mt-lg-0">
            <a href="{{ route('attendance.mark') }}" class="btn btn-success" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <i class="fas fa-plus me-2"></i>Mark Today's Attendance
            </a>
        </div>
    </div>

    <div class="modern-card">
        <div class="card-header-modern d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-list me-2"></i>Attendance Summary
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white small">Total: {{ $attendances->count() }} records</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Leave Type</th>
                            <th>Reason</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td><strong>{{ $attendance->employee->employee_id }}</strong></td>
                                <td>
                                    @if($attendance->employee->photo)
                                        <img src="{{ asset('storage/app/public/' . $attendance->employee->photo) }}" alt="Photo" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                    @else
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #667eea; color: white; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $attendance->employee->full_name }}</td>
                                <td>{{ $attendance->date->format('d M Y') }}</td>
                                <td>
                                    <span class="status-badge status-{{ $attendance->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                    </span>
                                </td>
                                <td>
                                    @if(!empty($attendance->check_in))
                                        {{ \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($attendance->check_out))
                                        {{ \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $attendance->leave_type ?? 'N/A' }}</td>
                                <td>{{ $attendance->reason ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('attendance.employee', $attendance->employee) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No attendance records found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer" style="background: #f8f9fa; padding: 15px 20px;">
                <div class="text-muted">Showing all {{ $attendances->count() }} attendance records</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('attendanceFilterForm');
    const quickDate = document.getElementById('quick_date');
    const dateFrom = document.getElementById('date_from');
    const dateTo = document.getElementById('date_to');
    const btnToday = document.getElementById('btn_today');
    const employeeSelect = document.getElementById('employee_id');

    const applyQuickDate = (value) => {
        if (!value) return;
        if (dateFrom) dateFrom.value = value;
        if (dateTo) dateTo.value = value;
        if (form) form.submit();
    };

    if (quickDate) {
        quickDate.addEventListener('change', (e) => applyQuickDate(e.target.value));
    }

    if (btnToday) {
        btnToday.addEventListener('click', () => {
            const today = new Date().toISOString().split('T')[0];
            applyQuickDate(today);
        });
    }

    if (employeeSelect && form) {
        employeeSelect.addEventListener('change', () => form.submit());
    }
});
</script>

@endsection

