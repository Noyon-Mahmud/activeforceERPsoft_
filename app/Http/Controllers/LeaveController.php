<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\Employee;
use App\Models\Settings;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $employeeId = $request->get('employee_id');
        
        $query = LeaveApplication::with(['employee.department', 'employee.designation', 'leaveType', 'approver']);
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        
        $applications = $query->latest()->paginate(20);
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        
        // Statistics
        $stats = [
            'pending' => LeaveApplication::where('status', 'pending')->count(),
            'approved' => LeaveApplication::where('status', 'approved')->count(),
            'rejected' => LeaveApplication::where('status', 'rejected')->count(),
            'total' => LeaveApplication::count(),
        ];
        
        return view('dashboard.leave', compact('applications', 'employees', 'leaveTypes', 'status', 'employeeId', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Check leave balance
        $leaveType = LeaveType::find($validated['leave_type_id']);
        $year = date('Y');
        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'leave_type_id' => $validated['leave_type_id'],
                'year' => $year,
            ],
            [
                'total_days' => $leaveType->max_days,
                'used_days' => 0,
                'remaining_days' => $leaveType->max_days,
            ]
        );

        if ($balance->remaining_days < $totalDays) {
            return redirect()->route('leave')->with('error', 'পর্যাপ্ত ছুটি নেই! আপনার বাকি ছুটি: ' . $balance->remaining_days . ' দিন');
        }

        $validated['total_days'] = $totalDays;
        $validated['status'] = $leaveType->requires_approval ? 'pending' : 'approved';

        LeaveApplication::create($validated);

        return redirect()->route('leave')->with('success', 'ছুটির আবেদন সফলভাবে জমা দেওয়া হয়েছে!');
    }

    public function approve(Request $request, LeaveApplication $application)
    {
        if ($application->status !== 'pending') {
            return redirect()->route('leave')->with('error', 'এই আবেদনটি ইতিমধ্যে প্রক্রিয়াকৃত হয়েছে!');
        }

        $application->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'remarks' => $request->remarks,
        ]);

        // Update leave balance
        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $application->employee_id,
                'leave_type_id' => $application->leave_type_id,
                'year' => date('Y'),
            ],
            [
                'total_days' => $application->leaveType->max_days,
                'used_days' => 0,
                'remaining_days' => $application->leaveType->max_days,
            ]
        );

        $balance->used_days += $application->total_days;
        $balance->remaining_days = $balance->total_days - $balance->used_days;
        $balance->save();

        return redirect()->route('leave')->with('success', 'ছুটির আবেদন অনুমোদন করা হয়েছে!');
    }

    public function reject(Request $request, LeaveApplication $application)
    {
        if ($application->status !== 'pending') {
            return redirect()->route('leave')->with('error', 'এই আবেদনটি ইতিমধ্যে প্রক্রিয়াকৃত হয়েছে!');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $application->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('leave')->with('success', 'ছুটির আবেদন প্রত্যাখ্যান করা হয়েছে!');
    }

    public function destroy(LeaveApplication $application)
    {
        if ($application->status === 'approved') {
            // Refund leave balance
            $balance = LeaveBalance::where('employee_id', $application->employee_id)
                ->where('leave_type_id', $application->leave_type_id)
                ->where('year', date('Y'))
                ->first();

            if ($balance) {
                $balance->used_days -= $application->total_days;
                $balance->remaining_days = $balance->total_days - $balance->used_days;
                $balance->save();
            }
        }

        $application->delete();

        return redirect()->route('leave')->with('success', 'ছুটির আবেদন মুছে ফেলা হয়েছে!');
    }

    public function print(LeaveApplication $application)
    {
        $settings = Settings::getSettings();
        $application->load(['employee.department', 'employee.designation', 'leaveType', 'approver']);

        // Convert logo to base64 for PDF
        $logoBase64 = null;
        if ($settings->company_logo) {
            // Try multiple possible paths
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
                        // Continue to next path
                        continue;
                    }
                }
            }
        }

        $html = view('dashboard.leave-print', compact('application', 'settings', 'logoBase64'))->render();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        $options->set('chroot', public_path());
        $options->set('isPhpEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('leave-application-' . $application->id . '.pdf', ['Attachment' => false]);
    }

    public function storeAndApprove(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'remarks' => 'nullable|string|max:500',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Check leave balance
        $leaveType = LeaveType::find($validated['leave_type_id']);
        $year = date('Y');
        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'leave_type_id' => $validated['leave_type_id'],
                'year' => $year,
            ],
            [
                'total_days' => $leaveType->max_days,
                'used_days' => 0,
                'remaining_days' => $leaveType->max_days,
            ]
        );

        if ($balance->remaining_days < $totalDays) {
            return redirect()->route('leave')->with('error', 'পর্যাপ্ত ছুটি নেই! আপনার বাকি ছুটি: ' . $balance->remaining_days . ' দিন');
        }

        // Create and approve leave directly
        $application = LeaveApplication::create([
            'employee_id' => $validated['employee_id'],
            'leave_type_id' => $validated['leave_type_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'remarks' => $validated['remarks'] ?? null,
        ]);

        // Update leave balance
        $balance->used_days += $totalDays;
        $balance->remaining_days = $balance->total_days - $balance->used_days;
        $balance->save();

        return redirect()->route('leave')->with('success', 'ছুটি সফলভাবে যোগ ও অনুমোদন করা হয়েছে!');
    }
}
