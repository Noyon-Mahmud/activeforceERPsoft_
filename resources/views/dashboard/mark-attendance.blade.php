@extends('layouts.app')

@section('title', 'Mark Attendance')
@section('page-title', 'Mark Attendance')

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
    .status-btn {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .status-btn.present {
        background: #28a745;
        color: white;
    }
    .status-btn.absent {
        background: #dc3545;
        color: white;
    }
    .status-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .employee-image-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 8px;
    }
    .employee-image {
        width: 80px;
        height: 100px;
        border-radius: 4px;
        object-fit: cover;
        border: 1px solid rgba(102, 126, 234, 0.15);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        background: #fff;
    }
    .employee-image:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
        border-color: rgba(102, 126, 234, 0.3);
    }
    .employee-image-placeholder {
        width: 80px;
        height: 100px;
        border-radius: 4px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
        color: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        border: 1px solid rgba(102, 126, 234, 0.15);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }
    .employee-image-placeholder:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
        border-color: rgba(102, 126, 234, 0.3);
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.12) 0%, rgba(118, 75, 162, 0.12) 100%);
    }
    @media (max-width: 768px) {
        .employee-image,
        .employee-image-placeholder {
            width: 60px;
            height: 75px;
        }
        .employee-image-placeholder {
            font-size: 24px;
        }
    }
    @media (max-width: 576px) {
        .employee-image,
        .employee-image-placeholder {
            width: 50px;
            height: 63px;
        }
        .employee-image-placeholder {
            font-size: 20px;
        }
    }
</style>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.mark') }}">Attendance</a></li>
                    <li class="breadcrumb-item active">Mark Attendance</li>
                </ol>
            </nav>
        </div>
    </div>

    @php
        $hasExistingAttendance = $existingAttendances->isNotEmpty();
    @endphp
    
    @if($hasExistingAttendance)
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="background: #d4edda; border-color: #c3e6cb; color: #155724;">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Attendance already marked</strong>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    <form action="{{ route('attendance.store') }}" method="POST" id="attendanceForm">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <div class="row mb-3 align-items-end">
            <div class="col-md-4">
                <label for="date" class="form-label fw-semibold">select another date</label>
                <input type="date" class="form-control" id="date" name="date_filter" value="{{ $date }}" onchange="window.location.href='{{ route('attendance.mark') }}?date=' + this.value">
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;" onclick="window.location.href='{{ route('attendance.mark') }}?date=' + document.getElementById('date').value">
                    <i class="fas fa-calendar me-2"></i>Submit
                </button>
            </div>
            <div class="col-md-4 d-flex align-items-center gap-2">
                <label class="form-check-label mb-0">Email Notification</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="email_notification" name="email_notification" value="1" {{ $hasExistingAttendance ? 'checked' : '' }}>
                    <label class="form-check-label" for="email_notification">Yes</label>
                </div>
            </div>
        </div>

        <div class="modern-card">
            <div class="card-header-modern">
                <i class="fas fa-edit me-2"></i>Mark Attendance
            </div>
            <div class="card-body" style="padding: 15px 20px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <strong>Date {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</strong>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th style="width: 100px;">Photo</th>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Type of Leave</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                @php
                                    $existing = $existingAttendances->get($employee->id);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="employee-image-wrapper">
                                            @if($employee->photo)
                                                <img src="{{ asset('storage/app/public/' . $employee->photo) }}" 
                                                     alt="{{ $employee->full_name }}" 
                                                     class="employee-image">
                                            @else
                                                <div class="employee-image-placeholder">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td><strong>{{ $employee->employee_id }}</strong></td>
                                    <td>{{ $employee->full_name }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" class="status-btn present" onclick="setStatus({{ $employee->id }}, 'present', this)" title="Present" id="btn_present_{{ $employee->id }}">
                                                P
                                            </button>
                                            <button type="button" class="status-btn absent" onclick="setStatus({{ $employee->id }}, 'absent', this)" title="Absent" id="btn_absent_{{ $employee->id }}">
                                                A
                                            </button>
                                            <input type="hidden" name="attendances[{{ $employee->id }}][employee_id]" value="{{ $employee->id }}">
                                            <input type="hidden" name="attendances[{{ $employee->id }}][status]" id="status_{{ $employee->id }}" value="{{ $existing ? $existing->status : 'present' }}" required>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $checkInValue = $existing && $existing->check_in ? \Carbon\Carbon::parse($existing->check_in)->format('H:i') : '';
                                        @endphp
                                        <input 
                                            type="time" 
                                            class="form-control form-control-sm" 
                                            name="attendances[{{ $employee->id }}][check_in]" 
                                            id="check_in_{{ $employee->id }}" 
                                            value="{{ $checkInValue }}"
                                        >
                                    </td>
                                    <td>
                                        @php
                                            $checkOutValue = $existing && $existing->check_out ? \Carbon\Carbon::parse($existing->check_out)->format('H:i') : '';
                                        @endphp
                                        <input 
                                            type="time" 
                                            class="form-control form-control-sm" 
                                            name="attendances[{{ $employee->id }}][check_out]" 
                                            id="check_out_{{ $employee->id }}" 
                                            value="{{ $checkOutValue }}"
                                        >
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm leave-type-select" 
                                                name="attendances[{{ $employee->id }}][leave_type]" 
                                                id="leave_type_{{ $employee->id }}"
                                                data-employee-id="{{ $employee->id }}"
                                                style="display: none; transition: all 0.3s ease;">
                                            <option value="">Select Leave Type</option>
                                            @foreach($leaveTypes as $leaveType)
                                                <option value="{{ $leaveType->name }}" {{ $existing && $existing->leave_type == $leaveType->name ? 'selected' : '' }}>
                                                    {{ ucfirst($leaveType->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm reason-input" 
                                               name="attendances[{{ $employee->id }}][reason]" 
                                               id="reason_{{ $employee->id }}"
                                               data-employee-id="{{ $employee->id }}"
                                               value="{{ $existing ? $existing->reason : '' }}" 
                                               placeholder="Absent Reason"
                                               style="display: none; transition: all 0.3s ease;">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer" style="background: #f8f9fa; padding: 15px 20px;">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span class="text-muted">Showing all {{ $employees->count() }} employees</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="submit" class="btn btn-success" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; padding: 10px 30px;">
                            <i class="fas fa-check me-2"></i>Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function setStatus(employeeId, status, clickedBtn) {
        document.getElementById('status_' + employeeId).value = status;
        
        // Reset all buttons for this employee
        const buttons = [
            document.getElementById('btn_present_' + employeeId),
            document.getElementById('btn_absent_' + employeeId)
        ];
        
        buttons.forEach(btn => {
            if (btn) {
                btn.style.opacity = '0.5';
                btn.style.transform = 'scale(1)';
            }
        });
        
        // Highlight clicked button
        if (clickedBtn) {
            clickedBtn.style.opacity = '1';
            clickedBtn.style.transform = 'scale(1.1)';
        }

        // Show/hide leave type and reason fields with animation
        const leaveTypeSelect = document.getElementById('leave_type_' + employeeId);
        const reasonInput = document.getElementById('reason_' + employeeId);
        const checkInInput = document.getElementById('check_in_' + employeeId);
        const checkOutInput = document.getElementById('check_out_' + employeeId);
        
        if (status === 'absent') {
            // Clear and disable check-in/out when absent
            if (checkInInput) {
                checkInInput.value = '';
                checkInInput.disabled = true;
            }
            if (checkOutInput) {
                checkOutInput.value = '';
                checkOutInput.disabled = true;
            }
            // Show leave type and reason with animation
            if (leaveTypeSelect) {
                leaveTypeSelect.style.display = 'block';
                leaveTypeSelect.style.opacity = '0';
                leaveTypeSelect.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    leaveTypeSelect.style.transition = 'all 0.3s ease';
                    leaveTypeSelect.style.opacity = '1';
                    leaveTypeSelect.style.transform = 'translateY(0)';
                }, 10);
            }
            
            if (reasonInput) {
                reasonInput.style.display = 'block';
                reasonInput.style.opacity = '0';
                reasonInput.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    reasonInput.style.transition = 'all 0.3s ease';
                    reasonInput.style.opacity = '1';
                    reasonInput.style.transform = 'translateY(0)';
                }, 50);
            }
        } else {
            // Enable check-in/out when not absent
            if (checkInInput) {
                checkInInput.disabled = false;
            }
            if (checkOutInput) {
                checkOutInput.disabled = false;
            }
            // Hide leave type and reason with animation
            if (leaveTypeSelect) {
                leaveTypeSelect.style.transition = 'all 0.3s ease';
                leaveTypeSelect.style.opacity = '0';
                leaveTypeSelect.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    leaveTypeSelect.style.display = 'none';
                }, 300);
            }
            
            if (reasonInput) {
                reasonInput.style.transition = 'all 0.3s ease';
                reasonInput.style.opacity = '0';
                reasonInput.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    reasonInput.style.display = 'none';
                    reasonInput.value = ''; // Clear reason when hiding
                }, 300);
            }
        }
    }

    // Initialize status buttons on page load
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($employees as $employee)
            @php
                $existing = $existingAttendances->get($employee->id);
                $currentStatus = $existing ? $existing->status : 'present';
            @endphp
            const currentStatus{{ $employee->id }} = '{{ $currentStatus }}';
            const activeBtn{{ $employee->id }} = document.getElementById('btn_{{ $currentStatus }}_{{ $employee->id }}');
            if (activeBtn{{ $employee->id }}) {
                activeBtn{{ $employee->id }}.style.opacity = '1';
                activeBtn{{ $employee->id }}.style.transform = 'scale(1.1)';
            }
            
            // Show/hide fields based on initial status
            const leaveTypeSelect{{ $employee->id }} = document.getElementById('leave_type_{{ $employee->id }}');
            const reasonInput{{ $employee->id }} = document.getElementById('reason_{{ $employee->id }}');
            const checkInInput{{ $employee->id }} = document.getElementById('check_in_{{ $employee->id }}');
            const checkOutInput{{ $employee->id }} = document.getElementById('check_out_{{ $employee->id }}');
            
            @if($currentStatus == 'absent')
                if (leaveTypeSelect{{ $employee->id }}) {
                    leaveTypeSelect{{ $employee->id }}.style.display = 'block';
                    leaveTypeSelect{{ $employee->id }}.style.opacity = '1';
                }
                if (reasonInput{{ $employee->id }}) {
                    reasonInput{{ $employee->id }}.style.display = 'block';
                    reasonInput{{ $employee->id }}.style.opacity = '1';
                }
                if (checkInInput{{ $employee->id }}) {
                    checkInInput{{ $employee->id }}.disabled = true;
                }
                if (checkOutInput{{ $employee->id }}) {
                    checkOutInput{{ $employee->id }}.disabled = true;
                }
            @endif
        @endforeach
    });

    // Form submission
    document.getElementById('attendanceForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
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

