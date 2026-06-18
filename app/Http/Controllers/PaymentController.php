<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Models\SalaryPayment;
use App\Models\Bonus;
use App\Models\Allowance;
use App\Models\LeaveApplication;
use App\Models\Settings;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $showAll = $request->has('all');
        $month = $request->get('month', date('Y-m'));
        $employeeId = $request->get('employee_id');
        $status = $request->get('status', 'all');
        $search = $request->get('search');
        
        $query = SalaryPayment::with(['employee.department', 'employee.designation', 'processedBy']);
        
        // If not showing all, filter by month
        if (!$showAll) {
            $query->where('payment_month', $month);
        }
        
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        
        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }
        
        // Search functionality
        if ($search) {
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%')
                  ->orWhere('employee_id', 'like', '%' . $search . '%')
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $search . '%']);
            });
        }
        
        $payments = $query->latest()->paginate(20);
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        // Statistics - different calculation based on showAll
        if ($showAll) {
            $statsQuery = SalaryPayment::query();
            if ($employeeId) {
                $statsQuery->where('employee_id', $employeeId);
            }
            if ($status !== 'all') {
                $statsQuery->where('payment_status', $status);
            }
            // Apply search filter to stats
            if ($search) {
                $statsQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('first_name', 'like', '%' . $search . '%')
                      ->orWhere('last_name', 'like', '%' . $search . '%')
                      ->orWhere('employee_id', 'like', '%' . $search . '%')
                      ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $search . '%']);
                });
            }
            
            $stats = [
                'total' => $statsQuery->count(),
                'paid' => (clone $statsQuery)->where('payment_status', 'paid')->count(),
                'pending' => (clone $statsQuery)->where('payment_status', 'pending')->count(),
                'total_amount' => (clone $statsQuery)->where('payment_status', 'paid')->sum('net_salary'),
            ];
        } else {
            $statsQuery = SalaryPayment::where('payment_month', $month);
            if ($employeeId) {
                $statsQuery->where('employee_id', $employeeId);
            }
            if ($status !== 'all') {
                $statsQuery->where('payment_status', $status);
            }
            // Apply search filter to stats
            if ($search) {
                $statsQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('first_name', 'like', '%' . $search . '%')
                      ->orWhere('last_name', 'like', '%' . $search . '%')
                      ->orWhere('employee_id', 'like', '%' . $search . '%')
                      ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $search . '%']);
                });
            }
            
            $stats = [
                'total' => (clone $statsQuery)->count(),
                'paid' => (clone $statsQuery)->where('payment_status', 'paid')->count(),
                'pending' => (clone $statsQuery)->where('payment_status', 'pending')->count(),
                'total_amount' => (clone $statsQuery)->where('payment_status', 'paid')->sum('net_salary'),
            ];
        }
        
        return view('dashboard.payment', compact('payments', 'employees', 'month', 'employeeId', 'status', 'stats', 'showAll', 'search'));
    }

    public function salaryStructure(Request $request)
    {
        // If it's a create request, show the simple form
        if ($request->has('create') || $request->routeIs('payment.salary-structure.create')) {
            $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
            return view('dashboard.salary-structure', compact('employees'));
        }
        
        $employeeId = $request->get('employee_id');
        
        $query = SalaryStructure::with('employee.department', 'employee.designation');
        
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        
        $structures = $query->where('is_active', true)->latest()->paginate(20);
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        return view('dashboard.salary-structure-list', compact('structures', 'employees', 'employeeId'));
    }

    public function storeSalaryStructure(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'total_allowance' => 'nullable|numeric|min:0',
            'total_deduction' => 'nullable|numeric|min:0',
            'effective_from' => 'nullable|date',
        ]);

        // Deactivate old structure
        SalaryStructure::where('employee_id', $validated['employee_id'])
            ->where('is_active', true)
            ->update(['is_active' => false, 'effective_to' => now()]);

        // Convert total_allowance to individual allowances (simple distribution)
        $totalAllowance = $validated['total_allowance'] ?? 0;
        $validated['house_rent'] = $totalAllowance * 0.4; // 40% house rent
        $validated['medical_allowance'] = $totalAllowance * 0.3; // 30% medical
        $validated['transport_allowance'] = $totalAllowance * 0.2; // 20% transport
        $validated['food_allowance'] = $totalAllowance * 0.1; // 10% food
        $validated['other_allowance'] = 0;

        // Convert total_deduction to individual deductions
        $totalDeduction = $validated['total_deduction'] ?? 0;
        $validated['provident_fund'] = $totalDeduction * 0.6; // 60% PF
        $validated['tax_deduction'] = $totalDeduction * 0.4; // 40% tax
        $validated['other_deduction'] = 0;

        $structure = new SalaryStructure($validated);
        $structure->calculateSalaries();
        $structure->is_active = true;
        $structure->save();

        return redirect()->route('payment.salary-structure')->with('success', 'Salary structure has been created successfully!');
    }

    public function editSalaryStructure(SalaryStructure $salaryStructure)
    {
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        $structure = $salaryStructure;
        
        // Calculate total allowance and deduction from individual values
        $totalAllowance = $structure->total_allowances;
        $totalDeduction = $structure->total_deductions;
        
        return view('dashboard.salary-structure', compact('employees', 'structure', 'totalAllowance', 'totalDeduction'));
    }

    public function updateSalaryStructure(Request $request, SalaryStructure $salaryStructure)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'total_allowance' => 'nullable|numeric|min:0',
            'total_deduction' => 'nullable|numeric|min:0',
            'effective_from' => 'nullable|date',
        ]);

        // If employee changed, deactivate old structure for that employee
        if ($validated['employee_id'] != $salaryStructure->employee_id) {
            SalaryStructure::where('employee_id', $validated['employee_id'])
                ->where('is_active', true)
                ->where('id', '!=', $salaryStructure->id)
                ->update(['is_active' => false, 'effective_to' => now()]);
        }

        // Convert total_allowance to individual allowances (simple distribution)
        $totalAllowance = $validated['total_allowance'] ?? 0;
        $validated['house_rent'] = $totalAllowance * 0.4; // 40% house rent
        $validated['medical_allowance'] = $totalAllowance * 0.3; // 30% medical
        $validated['transport_allowance'] = $totalAllowance * 0.2; // 20% transport
        $validated['food_allowance'] = $totalAllowance * 0.1; // 10% food
        $validated['other_allowance'] = 0;

        // Convert total_deduction to individual deductions
        $totalDeduction = $validated['total_deduction'] ?? 0;
        $validated['provident_fund'] = $totalDeduction * 0.6; // 60% PF
        $validated['tax_deduction'] = $totalDeduction * 0.4; // 40% tax
        $validated['other_deduction'] = 0;

        $salaryStructure->fill($validated);
        $salaryStructure->calculateSalaries();
        $salaryStructure->save();

        return redirect()->route('payment.salary-structure')->with('success', 'Salary structure has been updated successfully!');
    }

    public function calculateSalary(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'payment_date' => 'required|date',
            'present_days' => 'nullable|integer|min:1',
            'advance_deduction' => 'nullable|numeric|min:0',
            'additional_bonus' => 'nullable|numeric|min:0',
            'additional_allowance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $paymentDate = $validated['payment_date'];
        
        // Determine payment month from end date (for table filtering compatibility)
        $month = $endDate->format('Y-m');
        
        // Get active salary structure
        $structure = SalaryStructure::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->first();

        if (!$structure) {
            return redirect()->back()->with('error', 'There is no active salary structure for this employee!');
        }

        // Check if already calculated
        $existing = SalaryPayment::where('employee_id', $employee->id)
            ->where('payment_month', $month)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Salary for this month has already been calculated!');
        }

        // Calculate working days in the month for pro-rating
        $daysInMonth = $startDate->daysInMonth;
        
        // Use manually entered present days if available, otherwise use calendar days in range
        $diffInDays = $startDate->diffInDays($endDate) + 1;
        $presentDays = (int)($validated['present_days'] ?? $diffInDays);
        $absentDays = 0; 
        $lateDays = 0;
        $totalOvertime = 0;
        $workingDays = $diffInDays; // Pay period total days

        // Calculate leave days
        $leaveDays = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                          ->where('end_date', '>=', $endDate);
                    });
            })
            ->sum('total_days');

        // Calculate pro-rated salary components based on monthly standard
        $dailyRateBasic = $structure->basic_salary / $daysInMonth;
        $presentSalary = $dailyRateBasic * $presentDays;
        
        $dailyRateAllowances = $structure->total_allowances / $daysInMonth;
        $proRatedAllowances = $dailyRateAllowances * $presentDays;
        
        $dailyRateDeductions = $structure->total_deductions / $daysInMonth;
        $proRatedDeductions = $dailyRateDeductions * $presentDays;
        
        // Overtime calculation (assuming overtime rate is 1.5x hourly rate)
        $hourlyRate = $dailyRateBasic / 8; // Assuming 8 hours per day
        $overtimeAmount = ($totalOvertime / 60) * $hourlyRate * 1.5;

        // Get ad-hoc amounts from form
        $manualBonus = (float)($validated['additional_bonus'] ?? 0);
        $manualAllowance = (float)($validated['additional_allowance'] ?? 0);

        // Get bonuses for the month from table
        $tableBonuses = Bonus::where('employee_id', '=', $employee->id, 'and')
            ->where('payment_month', '=', $month, 'and')
            ->where('status', '=', 'paid', 'and')
            ->sum('amount');
        
        $bonuses = $tableBonuses + $manualBonus;

        // Get additional allowances for the month from table
        $tableAllowances = Allowance::where('employee_id', '=', $employee->id, 'and')
            ->where('payment_month', '=', $month, 'and')
            ->where('status', '=', 'paid', 'and')
            ->sum('amount');
        
        $additionalAllowances = $tableAllowances + $manualAllowance;

        // Advance/Deduction from form
        $advanceDeduction = (float)($validated['advance_deduction'] ?? 0);

        $totalAllowances = $proRatedAllowances + $additionalAllowances;
        $totalDeductions = $proRatedDeductions + $advanceDeduction;
        
        $grossSalary = $presentSalary + $totalAllowances + $bonuses + $overtimeAmount;
        $netSalary = $grossSalary - $totalDeductions;

        // Create salary payment record
        $payment = SalaryPayment::create([
            'employee_id' => $employee->id,
            'salary_structure_id' => $structure->id,
            'payment_month' => $month,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_date' => $paymentDate,
            'working_days' => $workingDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'leave_days' => $leaveDays,
            'overtime_hours' => $totalOvertime,
            'basic_salary' => $presentSalary,
            'allowances' => $totalAllowances,
            'bonuses' => $bonuses,
            'overtime_amount' => $overtimeAmount,
            'deductions' => $totalDeductions,
            'leave_deduction' => 0,
            'absent_deduction' => 0,
            'gross_salary' => $grossSalary,
            'net_salary' => $netSalary,
            'payment_status' => 'pending',
            'notes' => $validated['notes'] ?? ($validated['advance_deduction'] ? 'Advance/Deduction set to ৳' . $validated['advance_deduction'] : null),
        ]);

        return redirect()->route('payment')->with('success', 'Salary has been calculated successfully!');
    }

    public function processPayment(Request $request, SalaryPayment $payment)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer,cheque,mobile_banking',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $payment->update([
            'payment_status' => 'paid',
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('payment')->with('success', 'Payment has been processed successfully!');
    }

    public function editPayment(SalaryPayment $payment)
    {
        $user = auth()->user();
        
        // Allow access if user is super admin or admin
        if (!$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        $payment->load(['employee', 'salaryStructure']);
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        return view('dashboard.payment-edit', compact('payment', 'employees'));
    }

    public function updatePayment(Request $request, SalaryPayment $payment)
    {
        $user = auth()->user();
        
        // Allow access if user is super admin or admin
        if (!$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'payment_month' => 'required|date_format:Y-m',
            'payment_date' => 'required|date',
            'working_days' => 'required|integer|min:0',
            'present_days' => 'required|integer|min:0',
            'absent_days' => 'required|integer|min:0',
            'leave_days' => 'required|integer|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'overtime_amount' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'leave_deduction' => 'nullable|numeric|min:0',
            'absent_deduction' => 'nullable|numeric|min:0',
            'gross_salary' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,partial,cancelled',
            'payment_method' => 'nullable|in:cash,bank_transfer,cheque,mobile_banking',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $payment->update($validated);

        return redirect()->route('payment')->with('success', 'Payment has been updated successfully!');
    }

    public function deletePayment(SalaryPayment $payment)
    {
        $user = auth()->user();
        
        // Allow access if user is super admin or admin
        if (!$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully',
        ]);
    }

    public function storeBonus(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'bonus_type' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'payment_month' => 'nullable|date_format:Y-m',
            'payment_date' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
        ]);

        Bonus::create([
            ...$validated,
            'added_by' => auth()->id(),
            'status' => $validated['payment_date'] ? 'paid' : 'pending',
        ]);

        return redirect()->back()->with('success', 'Bonus has been added successfully!');
    }

    public function storeAllowance(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'allowance_type' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'payment_month' => 'nullable|date_format:Y-m',
            'payment_date' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
        ]);

        Allowance::create([
            ...$validated,
            'added_by' => auth()->id(),
            'status' => $validated['payment_date'] ? 'paid' : 'pending',
        ]);

        return redirect()->back()->with('success', 'Allowance has been added successfully!');
    }

    public function printSalarySlip(SalaryPayment $payment)
    {
        $settings = Settings::getSettings();
        $payment->load(['employee.department', 'employee.designation', 'salaryStructure', 'processedBy']);

        // Convert logo to base64 for PDF
        $logoBase64 = null;
        if ($settings->company_logo) {
            $possiblePaths = [
                storage_path('app/public/' . $settings->company_logo),
                public_path('storage/' . $settings->company_logo),
                storage_path('app/' . $settings->company_logo),
            ];
            
            foreach ($possiblePaths as $logoPath) {
                if (file_exists($logoPath) && is_file($logoPath)) {
                    try {
                        $imageData = file_get_contents($logoPath);
                        $imageInfo = @getimagesize($logoPath);
                        if ($imageInfo !== false) {
                            $mimeType = $imageInfo['mime'] ?? 'image/png';
                            $logoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                            break;
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Return HTML view with action buttons (Print and PDF download)
        // Users can use the action buttons to print or download PDF
        return view('dashboard.salary-slip-print', compact('payment', 'settings', 'logoBase64', 'backgroundImageBase64'));
    }

    public function exportAllSalary(Request $request)
    {
        $status = $request->get('status', 'all');
        $employeeId = $request->get('employee_id');
        $search = $request->get('search');

        $query = SalaryPayment::with(['employee.department', 'employee.designation'])
            ->orderBy('payment_date', 'desc');

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        // Apply search filter
        if ($search) {
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%')
                  ->orWhere('employee_id', 'like', '%' . $search . '%')
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $search . '%']);
            });
        }

        $payments = $query->get();
        $settings = Settings::getSettings();

        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Return HTML view with action buttons (Print and PDF download)
        // Users can use the action buttons to print or download PDF
        return view('dashboard.salary-list-pdf', [
            'payments' => $payments,
            'settings' => $settings,
            'generatedAt' => now(),
            'backgroundImageBase64' => $backgroundImageBase64,
            'filters' => [
                'status' => $status !== 'all' ? $status : null,
                'employee_id' => $employeeId,
            ],
        ]);
    }

    protected function getImageBase64(string $imagePath): ?string
    {
        $possiblePaths = [
            public_path($imagePath),
            storage_path('app/public/' . str_replace('storage/', '', $imagePath)),
            public_path('storage/' . str_replace('storage/', '', $imagePath)),
        ];

        foreach ($possiblePaths as $fullPath) {
            if (file_exists($fullPath) && is_file($fullPath)) {
                $imageData = @file_get_contents($fullPath);
                $imageInfo = @getimagesize($fullPath);

                if ($imageData && $imageInfo !== false) {
                    $mimeType = $imageInfo['mime'] ?? 'image/png';
                    return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                }
            }
        }

        return null;
    }
}

