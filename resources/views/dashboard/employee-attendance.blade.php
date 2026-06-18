@extends('layouts.app')

@section('title', 'Attendance - ' . $employee->full_name)
@section('page-title', 'Attendance')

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
    .calendar-day {
        width: 100%;
        height: 60px;
        border: 1px solid #e9ecef;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .calendar-day:hover {
        background: #f8f9fa;
    }
    .calendar-day.present {
        background: #d4edda;
        color: #155724;
        font-weight: 600;
    }
    .calendar-day.absent {
        background: #f8d7da;
        color: #721c24;
        font-weight: 600;
    }
    .calendar-day.half_day {
        background: #fff3cd;
        color: #856404;
        font-weight: 600;
    }
    .calendar-day.late {
        background: #d1ecf1;
        color: #0c5460;
        font-weight: 600;
    }
    .calendar-day.pending {
        background: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
    }
    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.view') }}">Attendance</a></li>
                    <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; border-radius: 16px; padding: 20px;">
                <h4 class="mb-0">{{ $employee->full_name }}</h4>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-box">
                <h6 class="text-muted mb-2">Attendance</h6>
                <h3 class="mb-0">{{ $presentDays }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h6 class="text-muted mb-2">Attendance %</h6>
                <h3 class="mb-0">{{ $attendancePercentage }}%</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h6 class="text-muted mb-2">Absent</h6>
                <h3 class="mb-0 text-danger">{{ $absentDays }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h6 class="text-muted mb-2">Late</h6>
                <h3 class="mb-0 text-warning">{{ $lateDays }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h6 class="text-muted mb-2">Pending</h6>
                <h3 class="mb-0 text-secondary">{{ $pendingDays }}</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="modern-card">
                <div class="card-header-modern">
                    <i class="fas fa-filter me-2"></i>Select
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('attendance.employee', $employee) }}" id="employeeAttendanceForm">
                        <div class="mb-3">
                            <label class="form-label">Select Employee</label>
                            <select class="form-select" id="employee_select" name="employee_id">
                                <option value="">Choose</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $emp->id === $employee->id ? 'selected' : '' }}>
                                        {{ $emp->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Month</label>
                            <select class="form-select" name="month" onchange="this.form.submit()">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $month == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <select class="form-select" name="year" onchange="this.form.submit()">
                                @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="modern-card">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-calendar me-2"></i>{{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
                    </div>
                    <div>
                        <button class="btn btn-light btn-sm me-2"><</button>
                        <button class="btn btn-light btn-sm me-2">Today</button>
                        <button class="btn btn-light btn-sm">></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col text-center"><strong>SUN</strong></div>
                        <div class="col text-center"><strong>MON</strong></div>
                        <div class="col text-center"><strong>TUE</strong></div>
                        <div class="col text-center"><strong>WED</strong></div>
                        <div class="col text-center"><strong>THU</strong></div>
                        <div class="col text-center"><strong>FRI</strong></div>
                        <div class="col text-center"><strong>SAT</strong></div>
                    </div>
                    <div class="row g-1">
                        @php
                            $firstDay = $startDate->copy()->startOfMonth();
                            $lastDay = $endDate->copy()->endOfMonth();
                            $startCalendar = $firstDay->copy()->startOfWeek();
                            $endCalendar = $lastDay->copy()->endOfWeek();
                            $currentDate = $startCalendar->copy();
                        @endphp
                        @while($currentDate <= $endCalendar)
                            @php
                                $dateStr = $currentDate->format('Y-m-d');
                                $attendance = $attendances->get($dateStr);
                                $isCurrentMonth = $currentDate->month == $month;
                                $isToday = $currentDate->isToday();
                            @endphp
                            <div class="col" style="flex: 0 0 14.28%;">
                                <div class="calendar-day {{ $attendance ? $attendance->status : ($isCurrentMonth ? 'pending' : '') }} {{ $isToday ? 'border border-primary border-3' : '' }}" 
                                     style="{{ !$isCurrentMonth ? 'opacity: 0.3;' : '' }}">
                                    <div>{{ $currentDate->format('d') }}</div>
                                    @if($attendance)
                                        <small style="font-size: 0.7rem;">{{ ucfirst($attendance->status) }}</small>
                                    @elseif($isCurrentMonth)
                                        <small style="font-size: 0.7rem;">Pending</small>
                                    @endif
                                </div>
                            </div>
                            @php
                                $currentDate->addDay();
                            @endphp
                        @endwhile
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const employeeSelect = document.getElementById('employee_select');
    const form = document.getElementById('employeeAttendanceForm');
    if (!employeeSelect || !form) return;

    employeeSelect.addEventListener('change', () => {
        const targetId = employeeSelect.value;
        if (!targetId) return;

        const formData = new FormData(form);
        const month = formData.get('month') || '';
        const year = formData.get('year') || '';

        const query = [];
        if (month) query.push(`month=${encodeURIComponent(month)}`);
        if (year) query.push(`year=${encodeURIComponent(year)}`);

        const qs = query.length ? `?${query.join('&')}` : '';
        window.location.href = `/attendance/employee/${targetId}${qs}`;
    });
});
</script>

@endsection

