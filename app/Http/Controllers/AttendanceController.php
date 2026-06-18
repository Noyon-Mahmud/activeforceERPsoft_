<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Mark Attendance Page
    public function markAttendance(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));
        $employees = Employee::where('status', 'active')
            ->with(['department', 'designation'])
            ->orderBy('first_name')
            ->get();
        $leaveTypes = LeaveType::where('is_active', true)->orderBy('name')->get();
        
        // Get existing attendance for the date
        $existingAttendances = Attendance::where('date', $date)
            ->with('employee')
            ->get()
            ->keyBy('employee_id');
        
        return view('dashboard.mark-attendance', compact('employees', 'date', 'existingAttendances', 'leaveTypes'));
    }

    // Store/Update Attendance
    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'email_notification' => 'nullable|boolean',
            'attendances' => 'required|array',
            'attendances.*.employee_id' => 'required|exists:employees,id',
            'attendances.*.status' => 'required|in:present,absent,half_day,late',
            'attendances.*.leave_type' => 'nullable|string',
            'attendances.*.reason' => 'nullable|string',
            'attendances.*.check_in' => 'nullable|date_format:H:i',
            'attendances.*.check_out' => 'nullable|date_format:H:i',
        ]);

        $date = $validated['date'];
        $emailNotification = $request->has('email_notification') ? true : false;

        DB::beginTransaction();
        try {
            foreach ($validated['attendances'] as $attendanceData) {
                // Normalize check-in/out to full time strings or null
                $checkIn = !empty($attendanceData['check_in'] ?? null) ? $attendanceData['check_in'] . ':00' : null;
                $checkOut = !empty($attendanceData['check_out'] ?? null) ? $attendanceData['check_out'] . ':00' : null;

                Attendance::updateOrCreate(
                    [
                        'employee_id' => $attendanceData['employee_id'],
                        'date' => $date,
                    ],
                    [
                        'status' => $attendanceData['status'],
                        'leave_type' => $attendanceData['leave_type'] ?? null,
                        'reason' => $attendanceData['reason'] ?? null,
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'email_notification' => $emailNotification,
                    ]
                );
            }
            
            DB::commit();
            return redirect()->route('attendance.mark', ['date' => $date])->with('success', 'Attendance marked successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }

    // View Attendance List
    public function viewAttendance(Request $request)
    {
        $dateFrom = $request->get('date_from', date('Y-m-d'));
        $dateTo = $request->get('date_to', date('Y-m-d'));
        $employeeId = $request->get('employee_id');
        
        // Get all active employees
        $employeeQuery = Employee::where('status', 'active')->with(['department', 'designation']);
        
        if ($employeeId) {
            $employeeQuery->where('id', $employeeId);
        }
        
        $employees = $employeeQuery->orderBy('first_name')->get();
        
        // Get attendance records for the date range
        $attendanceRecords = Attendance::whereBetween('date', [$dateFrom, $dateTo])
            ->when($employeeId, function($q) use ($employeeId) {
                $q->where('employee_id', $employeeId);
            })
            ->get()
            ->keyBy('employee_id');
        
        // Combine employees with their attendance records
        $attendances = $employees->map(function($employee) use ($attendanceRecords, $dateFrom, $dateTo) {
            $attendance = $attendanceRecords->get($employee->id);
            
            return (object)[
                'employee' => $employee,
                'date' => $attendance ? $attendance->date : \Carbon\Carbon::parse($dateFrom),
                'status' => $attendance ? $attendance->status : 'pending',
                'leave_type' => $attendance ? ($attendance->leave_type ?? null) : null,
                'reason' => $attendance ? ($attendance->reason ?? null) : null,
                'check_in' => $attendance ? ($attendance->check_in ?? null) : null,
                'check_out' => $attendance ? ($attendance->check_out ?? null) : null,
            ];
        });
        
        return view('dashboard.view-attendance', compact('attendances', 'employees', 'dateFrom', 'dateTo', 'employeeId'));
    }

    // Individual Employee Attendance View
    public function employeeAttendance(Request $request, Employee $employee)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->keyBy(function($item) {
                return $item->date->format('Y-m-d');
            });
        
        // Calculate statistics
        $totalDays = (int)($startDate->diffInDays($endDate) + 1);
        $presentDays = (int)$attendances->where('status', 'present')->count();
        $absentDays = (int)$attendances->where('status', 'absent')->count();
        $halfDays = (int)$attendances->where('status', 'half_day')->count();
        $lateDays = (int)$attendances->where('status', 'late')->count();
        $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        $pendingDays = (int)max($totalDays - $attendances->count(), 0);

        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        return view('dashboard.employee-attendance', compact(
            'employee',
            'employees',
            'attendances',
            'month',
            'year',
            'startDate',
            'endDate',
            'totalDays',
            'presentDays',
            'absentDays',
            'halfDays',
            'lateDays',
            'attendancePercentage',
            'pendingDays'
        ));
    }

    // Leave Types Management
    public function leaveTypes()
    {
        $leaveTypes = LeaveType::orderBy('name')->paginate(10);
        return view('dashboard.leave-types', compact('leaveTypes'));
    }

    public function storeLeaveType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name',
            'number_of_leaves' => 'required|integer|min:0',
        ]);

        LeaveType::create($validated);

        return redirect()->route('attendance.leave-types')->with('success', 'Leave type added successfully!');
    }

    public function updateLeaveType(Request $request, LeaveType $leaveType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name,' . $leaveType->id,
            'number_of_leaves' => 'required|integer|min:0',
        ]);

        $leaveType->update($validated);

        return redirect()->route('attendance.leave-types')->with('success', 'Leave type updated successfully!');
    }

    public function destroyLeaveType(LeaveType $leaveType)
    {
        $leaveType->delete();

        return redirect()->route('attendance.leave-types')->with('success', 'Leave type deleted successfully!');
    }
}
