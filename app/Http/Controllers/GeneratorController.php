<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Employee;
use App\Models\VisitingCard;
use App\Models\Designation;
use App\Models\Settings;
use App\Models\LeaveApplication;
use App\Models\Bill;
use App\Models\InvoiceGenerator;
use App\Models\Income;
use App\Models\Expense;
use App\Models\CurrentBalanceEntry;
use Dompdf\Dompdf;
use Dompdf\Options;

class GeneratorController extends Controller
{
    public function visitingCard(Request $request)
    {
        $settings = Settings::getSettings();
        $query = VisitingCard::where('created_by', auth()->id());
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('designation', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('phone2', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        
        $cards = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        return view('dashboard.generator.visiting-card', compact('settings', 'cards'));
    }

    public function createVisitingCard(Request $request)
    {
        $settings = Settings::getSettings();
        $card = null;
        if ($request->has('edit')) {
            $card = VisitingCard::where('id', $request->edit)
                ->where('created_by', auth()->id())
                ->first();
        }
        return view('dashboard.generator.visiting-card-create', compact('settings', 'card'));
    }

    public function saveVisitingCard(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'phone2' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
            'company_email' => 'nullable|string|max:255',
            'company_website' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = auth()->id();

        $card = VisitingCard::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Visiting card saved successfully',
            'card' => $card,
        ]);
    }

    public function listVisitingCards()
    {
        $cards = VisitingCard::where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'cards' => $cards,
        ]);
    }

    public function showVisitingCard(VisitingCard $visitingCard)
    {
        $user = auth()->user();
        
        // Allow if user is the creator, or if user is super admin/admin
        if ($visitingCard->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'card' => $visitingCard,
        ]);
    }

    public function updateVisitingCard(Request $request, VisitingCard $visitingCard)
    {
        if ($visitingCard->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'phone2' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
            'company_email' => 'nullable|string|max:255',
            'company_website' => 'nullable|string|max:255',
        ]);

        $visitingCard->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Visiting card updated successfully',
            'card' => $visitingCard,
        ]);
    }

    public function deleteVisitingCard(VisitingCard $visitingCard)
    {
        $user = auth()->user();
        
        // Allow if user is the creator, or if user is super admin/admin
        if ($visitingCard->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $visitingCard->delete();

        return response()->json([
            'success' => true,
            'message' => 'Visiting card deleted successfully',
        ]);
    }

    public function printVisitingCard(VisitingCard $visitingCard)
    {
        $user = auth()->user();
        
        // Allow if user is the creator, or if user is super admin/admin
        if ($visitingCard->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $settings = Settings::getSettings();
        
        // Get logos and QR code
        $mainLogo = asset('storage/logos/main-logo-removebg-preview.png');
        $footerLogo = asset('storage/logos/logofooter-removebg-preview.png');
        $visitingLogo = asset('storage/logos/logovisitingjpg.jpg');
        $fixedQRCode = asset('storage/qrcode/visistingcardqr.png');
        $backPartImage = asset('storage/visitingcard/visitingcard-backpart.jpg');
        $frontPartImage = asset('storage/visitingcard/visitingcardfastone.jpg');

        // Return HTML view with action buttons (Print and PDF download)
        return view('dashboard.generator.visiting-card-print', compact('visitingCard', 'settings', 'mainLogo', 'footerLogo', 'visitingLogo', 'fixedQRCode', 'backPartImage', 'frontPartImage'));
    }

    public function idCard()
    {
        $employees = Employee::with(['designation', 'department'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();
        $settings = Settings::getSettings();
        return view('dashboard.generator.id-card', compact('employees', 'settings'));
    }

    public function createIdCard(Request $request)
    {
        $employees = Employee::with(['designation', 'department'])->where('status', 'active')->get();
        $settings = Settings::getSettings();
        $employee = null;
        if ($request->has('employee')) {
            $employee = Employee::with(['designation', 'department'])->find($request->employee);
        }
        return view('dashboard.generator.id-card-create', compact('employees', 'settings', 'employee'));
    }

    public function previewIdCard(Employee $employee)
    {
        // Load relationships
        $employee->load(['designation', 'department']);
        
        $settings = Settings::getSettings();
        
        // Get logos
        $headerLogo = asset('storage/logos/idcardLOGO.png');
        $footerLogo = asset('storage/logos/logofooter-removebg-preview.png');
        
        // Employee photo as base64 (same way as employee photo handling)
        $employeePhotoBase64 = $employee->photo
            ? $this->getImageBase64('storage/' . $employee->photo)
            : null;
        
        // Employee authorised signature as base64 (same way as employee photo handling)
        $employeeSignatureBase64 = $employee->authorised_signature
            ? $this->getImageBase64('storage/' . $employee->authorised_signature)
            : null;
        
        // Generate QR code URL automatically (same as view fallback)
        $qrCodeData = ($settings->company_name ?? 'Active Securities & IT Solution') . "\n" 
                    . ($employee->full_name ?? '') . "\n" 
                    . ($employee->designation ? $employee->designation->name : '') . "\n" 
                    . "ID: " . ($employee->employee_id ?? '');
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=72x72&data=' . urlencode($qrCodeData);
        
        // Prepare card data
        $cardData = [
            'name' => $employee->full_name ?? '',
            'designation' => $employee->designation ? $employee->designation->name : '',
            'role' => '',
            'department' => $employee->department ? $employee->department->name : '',
            'idNumber' => $employee->employee_id ?? '',
            'bloodGroup' => !empty($employee->blood_group) ? trim($employee->blood_group) : null,
            'photo' => $employeePhotoBase64 ?: ($employee->photo ? asset('storage/app/public/' . $employee->photo) : null),
            'signature' => $employeeSignatureBase64 ?: ($employee->authorised_signature ? asset('storage/app/public/' . $employee->authorised_signature) : null),
            'qrCode' => $qrCodeUrl,
            'companyName' => 'ACTIVE FORCE',
            'companyTagline' => $settings->company_name ?? 'Active Securities & IT Solution',
            'term1' => 'This card is not transferable.',
            'term2' => 'This card is not valid unless signed. Please report the loss of your card immediately to the company.',
            'term3' => 'This card is the property of \'Active Securities & IT Solutions\' and must be returned upon request.',
            'companyAddress' => $settings->company_address ?? 'Monipuripara, Sangsad Avenue\nTejgoan-1215, Dhaka Bangladesh,\nHouse/Flat no. 5/4, Level 2',
            'emergencyContact' => $settings->company_phone ?? '01844-223071'
        ];

        return view('dashboard.generator.id-card-pdf', compact('employee', 'settings', 'cardData', 'headerLogo', 'footerLogo'));
    }

    public function notebook(Request $request)
    {
        $settings = Settings::getSettings();
        $query = \App\Models\Notebook::where('created_by', auth()->id());
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }
        
        $notebooks = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();
        return view('dashboard.generator.notebook-list', compact('settings', 'notebooks'));
    }

    public function createNotebook(Request $request)
    {
        $settings = Settings::getSettings();
        $employees = Employee::with(['department', 'designation'])->where('status', 'active')->orderBy('first_name')->get();
        $notebook = null;
        if ($request->has('edit')) {
            $notebook = \App\Models\Notebook::where('id', $request->edit)
                ->where('created_by', auth()->id())
                ->first();
        }
        return view('dashboard.generator.notebook', compact('settings', 'employees', 'notebook'));
    }

    public function saveNotebook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $notebook = \App\Models\Notebook::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'created_by' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Notebook saved successfully']);
    }

    public function listNotebooks()
    {
        $notebooks = \App\Models\Notebook::where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['success' => true, 'notebooks' => $notebooks]);
    }

    public function showNotebook(\App\Models\Notebook $notebook)
    {
        if ($notebook->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json(['success' => true, 'notebook' => $notebook]);
    }

    public function updateNotebook(Request $request, \App\Models\Notebook $notebook)
    {
        if ($notebook->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $notebook->update($validated);

        return response()->json(['success' => true, 'message' => 'Notebook updated successfully']);
    }

    public function deleteNotebook(\App\Models\Notebook $notebook)
    {
        $user = auth()->user();
        
        // Allow if user is the creator, or if user is super admin/admin
        if ($notebook->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $notebook->delete();

        return response()->json(['success' => true, 'message' => 'Notebook deleted successfully']);
    }

    public function printNotebook(Request $request)
    {
        $settings = Settings::getSettings();
        $content = $request->input('content', '');
        $title = $request->input('title', 'Notebook');
        
        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
        
        return view('dashboard.generator.notebook-print', compact('settings', 'content', 'title', 'backgroundImageBase64'));
    }


    
    
    public function getLeaveApplications()
    {
        $applications = LeaveApplication::with(['employee.department', 'employee.designation', 'leaveType', 'approver'])
            ->latest()
            ->get()
            ->map(function ($application) {
                return [
                    'id' => $application->id,
                    'employee_name' => $application->employee->full_name,
                    'employee_id' => $application->employee->employee_id,
                    'department' => $application->employee->department->name ?? 'N/A',
                    'designation' => $application->employee->designation->name ?? 'N/A',
                    'leave_type' => $application->leaveType->name,
                    'start_date' => $application->start_date->format('Y-m-d'),
                    'end_date' => $application->end_date->format('Y-m-d'),
                    'start_date_formatted' => $application->start_date->format('d/m/Y'),
                    'end_date_formatted' => $application->end_date->format('d/m/Y'),
                    'total_days' => $application->total_days,
                    'reason' => $application->reason,
                    'status' => $application->status,
                    'remarks' => $application->remarks,
                    'approved_by' => $application->approver->name ?? null,
                    'approved_at' => $application->approved_at ? $application->approved_at->format('d/m/Y H:i') : null,
                    'rejection_reason' => $application->rejection_reason,
                    'created_at' => $application->created_at->format('Y-m-d'),
                    'created_at_formatted' => $application->created_at->format('d F Y'),
                ];
            });

        return response()->json(['success' => true, 'applications' => $applications]);
    }

    public function getLeaveApplication($id)
    {
        $application = LeaveApplication::with(['employee.department', 'employee.designation', 'leaveType', 'approver'])->find($id);

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Leave application not found'], 404);
        }

        $data = [
            'id' => $application->id,
            'employee_name' => $application->employee->full_name,
            'employee_id' => $application->employee->employee_id,
            'department' => $application->employee->department->name ?? 'N/A',
            'designation' => $application->employee->designation->name ?? 'N/A',
            'leave_type' => $application->leaveType->name,
            'start_date' => $application->start_date->format('Y-m-d'),
            'end_date' => $application->end_date->format('Y-m-d'),
            'start_date_formatted' => $application->start_date->format('d/m/Y'),
            'end_date_formatted' => $application->end_date->format('d/m/Y'),
            'total_days' => $application->total_days,
            'reason' => $application->reason,
            'status' => $application->status,
            'remarks' => $application->remarks,
            'approved_by' => $application->approver->name ?? null,
            'approved_at' => $application->approved_at ? $application->approved_at->format('d/m/Y H:i') : null,
            'rejection_reason' => $application->rejection_reason,
            'created_at' => $application->created_at->format('Y-m-d'),
            'created_at_formatted' => $application->created_at->format('d F Y'),
        ];

        return response()->json(['success' => true, 'application' => $data]);
    }

    public function bill(Request $request)
    {
        $settings = Settings::getSettings();
        
        $userId = auth()->id();
        
        // Get filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');
        $search = $request->input('search');
        
        // Build query
        $query = Bill::where('created_by', $userId);
        
        // Date filter
        if ($startDate) {
            $query->whereDate('bill_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('bill_date', '<=', $endDate);
        }
        
        if ($status) {
            if (in_array($status, ['paid', 'due', 'draft', 'pending_receipt', 'generated', 'cancelled'])) {
                // Original bill status filter
                $query->where('status', $status);
            } elseif ($status === 'has_advance') {
                // যেসব bill-এ advance আছে (advance > 0)
                $query->where('advance_amount', '>', 0);
            } elseif ($status === 'has_due') {
                // যেসব bill-এ due আছে (due > 0)
                $query->where('due_amount', '>', 0);
            } elseif ($status === 'paid') {
                // Fully paid bill: advance = 0 এবং due = 0
                $query->where(function ($q) {
                    $q->whereNull('advance_amount')->orWhere('advance_amount', 0);
                })->where(function ($q) {
                    $q->whereNull('due_amount')->orWhere('due_amount', 0);
                });
            }
        }
        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }
        
        // Search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('bill_no', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_address', 'like', '%' . $search . '%');
            });
        }
        
        // Today's bills (for summary - without filters)
        $todayBills = Bill::where('created_by', $userId)
            ->whereDate('created_at', today())
            ->get();
        $todayTotal = $todayBills->sum('total_amount');
        
        // Monthly bills (for summary - without filters)
        $monthlyBills = Bill::where('created_by', $userId)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $monthlyTotal = $monthlyBills->sum('total_amount');
        
        // Total bills (for summary - without filters)
        $totalBills = Bill::where('created_by', $userId)->get();
        $totalAmount = $totalBills->sum('total_amount');
        
        // Advance & Due totals for current filtered list (for graph)
        $totalAdvanceFiltered = (clone $query)->sum('advance_amount');
        $totalDueFiltered = (clone $query)->sum('due_amount');

        // Fully paid (no advance, no due) bills total for current filtered list
        $totalPaidFiltered = (clone $query)
            ->where(function ($q) {
                $q->whereNull('advance_amount')->orWhere('advance_amount', 0);
            })
            ->where(function ($q) {
                $q->whereNull('due_amount')->orWhere('due_amount', 0);
            })
            ->sum('total_amount');

        // Total Advance + Paid (filtered)
        $totalAdvancePlusPaidFiltered = $totalAdvanceFiltered + $totalPaidFiltered;
        
        $bills = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        return view(
            'dashboard.generator.bill-list',
            compact(
                'settings',
                'bills',
                'todayTotal',
                'monthlyTotal',
                'totalAmount',
                'startDate',
                'endDate',
                'status',
                'search',
                'paymentMethod',
                'totalAdvanceFiltered',
                'totalDueFiltered',
                'totalPaidFiltered',
                'totalAdvancePlusPaidFiltered'
            )
        );
    }

    /**
     * Show and manage current balance (Generator section).
     * This amount is independent; it does NOT affect income, expense or net profit.
     */
    public function currentBalance(Request $request)
    {
        $settings = Settings::getSettings();
        $entries = CurrentBalanceEntry::where('created_by', auth()->id())
            ->orderBy('entry_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $editingEntry = null;
        if ($request->filled('edit')) {
            $editingEntry = CurrentBalanceEntry::where('id', $request->get('edit'))
                ->where('created_by', auth()->id())
                ->first();
        }

        return view('dashboard.generator.current-balance', compact('settings', 'entries', 'editingEntry'));
    }

    public function updateCurrentBalance(Request $request)
    {
        $data = $request->validate([
            'entry_id' => 'nullable|integer',
            'amount' => 'required|numeric',
            'entry_date' => 'nullable|date',
            'source' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
            'status' => 'required|in:pending,confirmed',
        ]);

        // Create or update history entry
        if (!empty($data['entry_id'])) {
            $entry = CurrentBalanceEntry::where('id', $data['entry_id'])
                ->where('created_by', auth()->id())
                ->firstOrFail();
            $entry->update([
                'entry_date' => $data['entry_date'] ?? now()->toDateString(),
                'source' => $data['source'] ?? null,
                'amount' => $data['amount'],
                'reference' => $data['reference'] ?? null,
                'status' => $data['status'],
            ]);
        } else {
            CurrentBalanceEntry::create([
                'created_by' => auth()->id(),
                'entry_date' => $data['entry_date'] ?? now()->toDateString(),
                'source' => $data['source'] ?? null,
                'amount' => $data['amount'],
                'reference' => $data['reference'] ?? null,
                'status' => $data['status'],
            ]);
        }

        // Recalculate current balance from confirmed entries only
        $confirmedTotal = CurrentBalanceEntry::where('created_by', auth()->id())
            ->where('status', 'confirmed')
            ->sum('amount');

        $settings = Settings::getSettings();
        $settings->current_balance = $confirmedTotal;
        $settings->save();

        return redirect()->route('generator.current-balance')->with('success', 'Current balance updated successfully.');
    }

    public function destroyCurrentBalanceEntry(CurrentBalanceEntry $entry)
    {
        $user = auth()->user();
        $userId = $user->id;

        // Allow if entry owner, super admin, or admin
        if ($entry->created_by !== $userId && !$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $entry->delete();

        // Recalculate current balance from confirmed entries only
        $confirmedTotal = CurrentBalanceEntry::where('created_by', $userId)
            ->where('status', 'confirmed')
            ->sum('amount');

        $settings = Settings::getSettings();
        $settings->current_balance = $confirmedTotal;
        $settings->save();

        return redirect()->route('generator.current-balance')->with('success', 'Entry deleted successfully.');
    }

    public function currentBalanceEntryPdf(CurrentBalanceEntry $entry)
    {
        $user = auth()->user();
        $userId = $user->id;

        // Allow if entry owner, super admin, or admin
        if ($entry->created_by !== $userId && !$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $settings = Settings::getSettings();
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Normal HTML view on pad (like bill print). User can print/download from browser.
        return view('dashboard.generator.current-balance-entry-pdf', compact('entry', 'settings', 'backgroundImageBase64'));
    }

    public function currentBalanceAllPdf()
    {
        $userId = auth()->id();
        $settings = Settings::getSettings();
        $entries = CurrentBalanceEntry::where('created_by', $userId)
            ->orderBy('entry_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Normal HTML view on pad (like bill print). User can print/download from browser.
        return view('dashboard.generator.current-balance-all-pdf', compact('entries', 'settings', 'backgroundImageBase64'));
    }

    public function createBill()
    {
        $settings = Settings::getSettings();
        $nextBillNo = Bill::generateNextNumberForUser(auth()->id());
        $incomeCategories = \App\Models\IncomeCategory::orderBy('name', 'asc')->get();
        return view('dashboard.generator.bill-create', compact('settings', 'nextBillNo', 'incomeCategories'));
    }

    public function editBill(Bill $bill)
    {
        $user = auth()->user();
        
        // Allow access if user is the creator, super admin, or admin
        if ($bill->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        $settings = Settings::getSettings();
        $incomeCategories = \App\Models\IncomeCategory::orderBy('name', 'asc')->get();
        return view('dashboard.generator.bill-edit', compact('bill', 'settings', 'incomeCategories'));
    }

    public function printBill(Bill $bill)
    {
        try {
            $user = auth()->user();
            
            // Allow access if user is the creator, super admin, or admin (similar to employee profile PDF)
            if ($bill->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                abort(403, 'Unauthorized');
            }
            
            $settings = Settings::getSettings();
            // Use saved background_image or default
            $backgroundImagePath = $bill->background_image ?? 'storage/pdf-image/AC Pad - Copy.jpg';
            $backgroundImageBase64 = $this->getImageBase64($backgroundImagePath);
            return view('dashboard.generator.bill-print', compact('bill', 'settings', 'backgroundImageBase64'));
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
    }

    public function saveBill(Request $request)
    {
        try {
            // Handle items if sent as JSON string
            $items = $request->get('items');
            if (is_string($items)) {
                $items = json_decode($items, true) ?? [];
            }
            
            // Validate items array
            if (empty($items) || !is_array($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'At least one item is required',
                    'errors' => ['items' => ['At least one item is required']]
                ], 422);
            }
            
            // Validate each item
            foreach ($items as $index => $item) {
                if (empty($item['description'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Description is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Description is required"]]
                    ], 422);
                }
                if (empty($item['quantity'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Quantity is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Quantity is required"]]
                    ], 422);
                }
                if (!isset($item['rate']) || $item['rate'] <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Rate must be greater than 0",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Rate must be greater than 0"]]
                    ], 422);
                }
            }

            $validated = $request->validate([
                'bill_no' => 'required|string|max:255',
                'bill_date' => 'required|date',
                'customer_name' => 'required|string|max:255',
                'customer_address' => 'nullable|string',
                'attention' => 'nullable|string|max:255',
                'po_no' => 'nullable|string|max:255',
                'po_date' => 'nullable|date',
                'item_name' => 'nullable|string|max:255',
                'subtotal' => 'nullable|numeric|min:0',
                'vat' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'vat_percent' => 'nullable|numeric|min:0',
                'tax_percent' => 'nullable|numeric|min:0',
                'discount_percent' => 'nullable|numeric|min:0',
                'discount_amount' => 'nullable|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'advance_amount' => 'nullable|numeric|min:0',
                'due_amount' => 'nullable|numeric|min:0',
                'status' => 'nullable|string|in:paid,due,draft,generated,pending_receipt,cancelled',
                'payment_method' => 'nullable|string|in:cash,bank,cheque,mobile_banking',
                'payment_reference' => 'nullable|string|max:255',
                'thanks_regards_name' => 'nullable|string|max:255',
                'thanks_regards_title' => 'nullable|string|max:255',
                'authorized_by_name' => 'nullable|string|max:255',
                'authorized_by_title' => 'nullable|string|max:255',
                'attachment' => 'nullable|string',
                'subject' => 'nullable|string|max:500',
                'background_image' => 'nullable|string|max:500',
                'terms_conditions' => 'nullable|string',
                'bill_type' => 'nullable|string|in:income,expense',
                'source' => 'nullable|string|max:255',
            ]);

            $validated['items'] = $items;
            // Ensure monetary breakdown has safe defaults
            $validated['subtotal'] = $validated['subtotal'] ?? $this->calculateBillSubtotalFromItems($items);
            
            // Calculate discount
            $discountPercent = $validated['discount_percent'] ?? 0;
            $discountAmount = $validated['discount_amount'] ?? 0;
            if ($discountPercent > 0) {
                // If discount percent is provided, calculate from subtotal
                $discountAmount = $validated['subtotal'] * ($discountPercent / 100);
            }
            $validated['discount_percent'] = $discountPercent;
            $validated['discount_amount'] = $discountAmount;
            
            // Calculate amount after discount
            $amountAfterDiscount = $validated['subtotal'] - $discountAmount;
            
            // Calculate VAT and Tax on amount after discount
            $vatPercent = $validated['vat_percent'] ?? 0;
            $taxPercent = $validated['tax_percent'] ?? 0;
            $validated['vat'] = $validated['vat'] ?? ($vatPercent > 0 ? ($amountAfterDiscount * ($vatPercent / 100)) : 0);
            $validated['tax'] = $validated['tax'] ?? ($taxPercent > 0 ? ($amountAfterDiscount * ($taxPercent / 100)) : 0);
            
            // Total = Amount after discount + VAT + Tax
            $validated['total_amount'] = $amountAfterDiscount + $validated['vat'] + $validated['tax'];
            
            // Use advance_amount and due_amount as provided by user (manual input)
            $validated['advance_amount'] = $validated['advance_amount'] ?? 0;
            $validated['due_amount'] = $validated['due_amount'] ?? 0;
            
            $validated['created_by'] = auth()->id();
            $validated['status'] = $validated['status'] ?? 'draft';
            $validated['background_image'] = $validated['background_image'] ?? 'storage/pdf-image/AC Pad - Copy.jpg';
            
            // Handle terms_conditions
            if ($request->has('terms_conditions') && !empty($request->get('terms_conditions'))) {
                $termsJson = $request->get('terms_conditions');
                if (is_string($termsJson)) {
                    $terms = json_decode($termsJson, true) ?? [];
                    $validated['terms_conditions'] = array_filter($terms, function($term) {
                        return !empty($term['title']) || !empty($term['details']);
                    });
                } else {
                    $validated['terms_conditions'] = [];
                }
            } else {
                $validated['terms_conditions'] = [];
            }
            
            // Remove subject if column doesn't exist yet (will be added after migration)
            // unset($validated['subject']);

            $bill = Bill::create($validated);

            // Create Income or Expense record if bill_type is set
            if (!empty($validated['bill_type']) && $validated['bill_type'] === 'income') {
                $this->createIncomeFromBill($bill);
            } elseif (!empty($validated['bill_type']) && $validated['bill_type'] === 'expense') {
                $this->createExpenseFromBill($bill);
            }

            return response()->json([
                'success' => true,
                'message' => 'Bill saved successfully',
                'bill' => $bill,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function listBills()
    {
        $bills = Bill::where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'bills' => $bills,
        ]);
    }

    public function showBill(Bill $bill)
    {
        if ($bill->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'bill' => $bill,
        ]);
    }

    public function updateBill(Request $request, Bill $bill)
    {
        try {
            $user = auth()->user();
            
            // Allow access if user is the creator, super admin, or admin
            if ($bill->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            // Handle items if sent as JSON string - same as saveBill
            // Try multiple methods to get items
            $items = $request->input('items') ?? $request->get('items') ?? null;
            
            // Log for debugging
            \Log::info('UpdateBill Request:', [
                'all_request' => $request->all(),
                'items_raw' => $items,
                'items_type' => gettype($items),
                'has_items' => $request->has('items')
            ]);
            
            if (is_string($items)) {
                $items = json_decode($items, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    \Log::error('JSON decode error:', ['error' => json_last_error_msg(), 'raw' => $items]);
                    $items = [];
                }
            }
            
            if (empty($items) || !is_array($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'At least one item is required',
                    'errors' => ['items' => ['At least one item is required']],
                    'debug' => [
                        'items_received' => $items,
                        'request_all' => $request->all(),
                        'has_items' => $request->has('items')
                    ]
                ], 422);
            }
            
            // Validate each item
            foreach ($items as $index => $item) {
                if (empty($item['description'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Description is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Description is required"]]
                    ], 422);
                }
                if (empty($item['quantity'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Quantity is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Quantity is required"]]
                    ], 422);
                }
                if (!isset($item['rate']) || $item['rate'] <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Rate must be greater than 0",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Rate must be greater than 0"]]
                    ], 422);
                }
            }

            $validated = $request->validate([
                'bill_no' => 'required|string|max:255',
                'bill_date' => 'required|date',
                'customer_name' => 'required|string|max:255',
                'customer_address' => 'nullable|string',
                'attention' => 'nullable|string|max:255',
                'po_no' => 'nullable|string|max:255',
                'po_date' => 'nullable|date',
                'item_name' => 'nullable|string|max:255',
                'subtotal' => 'nullable|numeric|min:0',
                'vat' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'vat_percent' => 'nullable|numeric|min:0',
                'tax_percent' => 'nullable|numeric|min:0',
                'discount_percent' => 'nullable|numeric|min:0',
                'discount_amount' => 'nullable|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'advance_amount' => 'nullable|numeric|min:0',
                'due_amount' => 'nullable|numeric|min:0',
                'status' => 'nullable|string|in:paid,due,draft,generated,pending_receipt,cancelled',
                'payment_method' => 'nullable|string|in:cash,bank,cheque,mobile_banking',
                'payment_reference' => 'nullable|string|max:255',
                'thanks_regards_name' => 'nullable|string|max:255',
                'thanks_regards_title' => 'nullable|string|max:255',
                'authorized_by_name' => 'nullable|string|max:255',
                'authorized_by_title' => 'nullable|string|max:255',
                'attachment' => 'nullable|string',
                'subject' => 'nullable|string|max:255',
                'background_image' => 'nullable|string|max:500',
                'terms_conditions' => 'nullable|string',
                'bill_type' => 'nullable|string|in:income,expense',
                'source' => 'nullable|string|max:255',
            ]);

            $validated['items'] = $items;
            $validated['subtotal'] = $validated['subtotal'] ?? $this->calculateBillSubtotalFromItems($items);
            
            // Calculate discount
            $discountPercent = $validated['discount_percent'] ?? ($bill->discount_percent ?? 0);
            $discountAmount = $validated['discount_amount'] ?? ($bill->discount_amount ?? 0);
            if ($discountPercent > 0) {
                // If discount percent is provided, calculate from subtotal
                $discountAmount = $validated['subtotal'] * ($discountPercent / 100);
            }
            $validated['discount_percent'] = $discountPercent;
            $validated['discount_amount'] = $discountAmount;
            
            // Calculate amount after discount
            $amountAfterDiscount = $validated['subtotal'] - $discountAmount;
            
            // Calculate VAT and Tax on amount after discount
            $vatPercent = $validated['vat_percent'] ?? ($bill->vat_percent ?? 0);
            $taxPercent = $validated['tax_percent'] ?? ($bill->tax_percent ?? 0);
            $validated['vat'] = $validated['vat'] ?? ($vatPercent > 0 ? ($amountAfterDiscount * ($vatPercent / 100)) : ($bill->vat ?? 0));
            $validated['tax'] = $validated['tax'] ?? ($taxPercent > 0 ? ($amountAfterDiscount * ($taxPercent / 100)) : ($bill->tax ?? 0));
            
            // Total = Amount after discount + VAT + Tax
            $validated['total_amount'] = $amountAfterDiscount + $validated['vat'] + $validated['tax'];
            
            // Use advance_amount and due_amount as provided by user (manual input)
            $validated['advance_amount'] = $validated['advance_amount'] ?? ($bill->advance_amount ?? 0);
            $validated['due_amount'] = $validated['due_amount'] ?? ($bill->due_amount ?? 0);
            
            $validated['status'] = $validated['status'] ?? $bill->status;
            $validated['background_image'] = $validated['background_image'] ?? $bill->background_image ?? 'storage/pdf-image/AC Pad - Copy.jpg';
            
            // Handle terms_conditions
            if ($request->has('terms_conditions') && !empty($request->get('terms_conditions'))) {
                $termsJson = $request->get('terms_conditions');
                if (is_string($termsJson)) {
                    $terms = json_decode($termsJson, true) ?? [];
                    $validated['terms_conditions'] = array_filter($terms, function($term) {
                        return !empty($term['title']) || !empty($term['details']);
                    });
                } else {
                    $validated['terms_conditions'] = [];
                }
            } else {
                $validated['terms_conditions'] = [];
            }
            
            // Check if subject column exists in database
            try {
                // Try to get the subject column to check if it exists
                $columns = Schema::getColumnListing('bills');
                if (!in_array('subject', $columns)) {
                    unset($validated['subject']);
                }
            } catch (\Exception $e) {
                // If schema check fails, try to update without subject
                unset($validated['subject']);
            }

            $bill->update($validated);

            // Update or create Income/Expense record if bill_type is set
            if (!empty($validated['bill_type'])) {
                if ($validated['bill_type'] === 'income') {
                    $this->updateOrCreateIncomeFromBill($bill);
                    // Delete expense if exists
                    if ($bill->expense) {
                        $bill->expense->delete();
                    }
                } elseif ($validated['bill_type'] === 'expense') {
                    $this->updateOrCreateExpenseFromBill($bill);
                    // Delete income if exists
                    if ($bill->income) {
                        $bill->income->delete();
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Bill updated successfully',
                'bill' => $bill,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function deleteBill(Bill $bill)
    {
        $user = auth()->user();
        
        // Allow access if user is the creator, super admin, or admin
        if ($bill->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $bill->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bill deleted successfully',
        ]);
    }

    public function invoice(Request $request)
    {
        $settings = Settings::getSettings();
        $products = \App\Models\Product::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        $userId = auth()->id();
        
        // Get filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $search = $request->input('search');
        
        // Build query
        $query = InvoiceGenerator::where('created_by', $userId);
        
        // Date filter
        if ($startDate) {
            $query->whereDate('invoice_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('invoice_date', '<=', $endDate);
        }
        
        // Status filter
        if ($status) {
            $query->where('status', $status);
        }
        
        // Search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('invoice_no', 'like', '%' . $search . '%')
                  ->orWhere('bill_to_name', 'like', '%' . $search . '%')
                  ->orWhere('bill_to_address', 'like', '%' . $search . '%');
            });
        }
        
        // Today's invoices (for summary - without filters)
        $todayInvoices = InvoiceGenerator::where('created_by', $userId)
            ->whereDate('created_at', today())
            ->get();
        $todayTotal = $todayInvoices->sum('total_amount');
        
        // Monthly invoices (for summary - without filters)
        $monthlyInvoices = InvoiceGenerator::where('created_by', $userId)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $monthlyTotal = $monthlyInvoices->sum('total_amount');
        
        // Total invoices (for summary - without filters)
        $totalInvoices = InvoiceGenerator::where('created_by', $userId)->get();
        $totalAmount = $totalInvoices->sum('total_amount');
        
        $invoices = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
            
        return view('dashboard.generator.invoice', compact('settings', 'products', 'employees', 'invoices', 'todayTotal', 'monthlyTotal', 'totalAmount', 'startDate', 'endDate', 'status', 'search'));
    }

    public function createInvoice()
    {
        $settings = Settings::getSettings();
        $nextInvoiceNo = InvoiceGenerator::generateNextNumberForUser(auth()->id());
        return view('dashboard.generator.invoice-create', compact('settings', 'nextInvoiceNo'));
    }

    public function saveInvoice(Request $request)
    {
        try {
            // Handle items - can be array or JSON string
            $items = $request->get('items');
            if (is_string($items)) {
                $items = json_decode($items, true) ?? [];
            }
            if (!is_array($items)) {
                $items = [];
            }
            
            // Validate items array
            if (empty($items) || !is_array($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'At least one item is required',
                    'errors' => ['items' => ['At least one item is required']]
                ], 422);
            }
            
            // Validate each item
            foreach ($items as $index => $item) {
                if (empty($item['description'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Description is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Description is required"]]
                    ], 422);
                }
                if (empty($item['quantity'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Quantity is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Quantity is required"]]
                    ], 422);
                }
                if (!isset($item['unit_price']) || $item['unit_price'] <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Unit Price must be greater than 0",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Unit Price must be greater than 0"]]
                    ], 422);
                }
            }

            $validated = $request->validate([
                'invoice_no' => 'required|string|max:255',
                'invoice_date' => 'required|date',
                'bill_to_name' => 'required|string|max:255',
                'bill_to_address' => 'nullable|string',
                'attention' => 'nullable|string|max:255',
                'po_no' => 'nullable|string|max:255',
                'po_date' => 'nullable|date',
                'item_name' => 'nullable|string|max:255',
                'ship_to_name' => 'nullable|string|max:255',
                'ship_to_address' => 'nullable|string',
                'subtotal' => 'required|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'tax_percent' => 'nullable|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'status' => 'nullable|string|in:draft,generated',
                'thanks_regards_name' => 'nullable|string|max:255',
                'thanks_regards_title' => 'nullable|string|max:255',
                'authorized_by_name' => 'nullable|string|max:255',
                'authorized_by_title' => 'nullable|string|max:255',
                'attachment' => 'nullable|string',
            ]);

            $validated['items'] = $items;
            $validated['created_by'] = auth()->id();
            $validated['status'] = $validated['status'] ?? 'draft';
            $validated['tax'] = $validated['tax'] ?? 0;
            $validated['tax_percent'] = $validated['tax_percent'] ?? 0;

            $invoice = InvoiceGenerator::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Invoice saved successfully',
                'invoice' => $invoice,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function listInvoices()
    {
        $invoices = InvoiceGenerator::where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'invoices' => $invoices,
        ]);
    }

    public function showInvoice(InvoiceGenerator $invoiceGenerator)
    {
        if ($invoiceGenerator->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'invoice' => $invoiceGenerator,
        ]);
    }

    public function editInvoice(InvoiceGenerator $invoiceGenerator)
    {
        $user = auth()->user();
        
        // Allow access if user is the creator, super admin, or admin
        if ($invoiceGenerator->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $settings = Settings::getSettings();
        return view('dashboard.generator.invoice-edit', compact('invoiceGenerator', 'settings'));
    }

    public function updateInvoice(Request $request, InvoiceGenerator $invoiceGenerator)
    {
        try {
            $user = auth()->user();
            
            // Allow access if user is the creator, super admin, or admin
            if ($invoiceGenerator->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            // Handle items if sent as JSON string
            $items = $request->get('items');
            if (is_string($items)) {
                $items = json_decode($items, true) ?? [];
            }
            
            // Validate items array
            if (empty($items) || !is_array($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'At least one item is required',
                    'errors' => ['items' => ['At least one item is required']]
                ], 422);
            }
            
            // Validate each item
            foreach ($items as $index => $item) {
                if (empty($item['description'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Description is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Description is required"]]
                    ], 422);
                }
                if (empty($item['quantity'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Quantity is required",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Quantity is required"]]
                    ], 422);
                }
                if (!isset($item['unit_price']) || $item['unit_price'] <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item " . ($index + 1) . ": Unit Price must be greater than 0",
                        'errors' => ['items' => ["Item " . ($index + 1) . ": Unit Price must be greater than 0"]]
                    ], 422);
                }
            }

            $validated = $request->validate([
                'invoice_no' => 'required|string|max:255',
                'invoice_date' => 'required|date',
                'bill_to_name' => 'required|string|max:255',
                'bill_to_address' => 'nullable|string',
                'attention' => 'nullable|string|max:255',
                'po_no' => 'nullable|string|max:255',
                'po_date' => 'nullable|date',
                'item_name' => 'nullable|string|max:255',
                'ship_to_name' => 'nullable|string|max:255',
                'ship_to_address' => 'nullable|string',
                'subtotal' => 'required|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'tax_percent' => 'nullable|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'status' => 'nullable|string|in:draft,generated',
                'thanks_regards_name' => 'nullable|string|max:255',
                'thanks_regards_title' => 'nullable|string|max:255',
                'authorized_by_name' => 'nullable|string|max:255',
                'authorized_by_title' => 'nullable|string|max:255',
                'attachment' => 'nullable|string',
            ]);
            
            $validated['items'] = $items;

            $validated['items'] = $items;
            $validated['tax'] = $validated['tax'] ?? 0;
            $validated['tax_percent'] = $validated['tax_percent'] ?? 0;
            $validated['status'] = $validated['status'] ?? $invoiceGenerator->status;

            $invoiceGenerator->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Invoice updated successfully',
                'invoice' => $invoiceGenerator,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function deleteInvoice(InvoiceGenerator $invoiceGenerator)
    {
        $user = auth()->user();
        
        // Allow access if user is the creator, super admin, or admin
        if ($invoiceGenerator->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $invoiceGenerator->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice deleted successfully',
        ]);
    }

    public function printInvoice(InvoiceGenerator $invoiceGenerator)
    {
        try {
            $user = auth()->user();
            
            // Allow access if user is the creator, super admin, or admin (similar to employee profile PDF)
            if ($invoiceGenerator->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                abort(403, 'Unauthorized');
            }

            $settings = Settings::getSettings();
            $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
            
            return view('dashboard.generator.invoice-print', compact('invoiceGenerator', 'settings', 'backgroundImageBase64'));
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
    }

    protected function getImageBase64(string $imagePath): ?string
    {
        $possiblePaths = [
            public_path($imagePath),
            storage_path('app/public/' . str_replace('storage/', '', $imagePath)),
            public_path('storage/' . str_replace('storage/', '', $imagePath)),
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $imageData = file_get_contents($path);
                $mimeType = mime_content_type($path);
                return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            }
        }

        return null;
    }

    /**
     * Create Income record from Bill
     */
    protected function createIncomeFromBill(Bill $bill)
    {
        $incomeNo = 'INC-' . $bill->bill_no;
        
        Income::create([
            'title' => 'Bill: ' . $bill->customer_name,
            'income_no' => $incomeNo,
            'income_date' => $bill->bill_date,
            'source' => $bill->source ?? 'Bill Generator',
            'description' => 'Bill No: ' . $bill->bill_no . ($bill->customer_address ? ' - ' . $bill->customer_address : ''),
            'amount' => $bill->total_amount,
            'payment_method' => $this->mapPaymentMethod($bill->payment_method),
            'reference' => $bill->payment_reference ?? $bill->bill_no,
            'notes' => 'Generated from Bill: ' . $bill->bill_no,
            'created_by' => $bill->created_by,
            'bill_id' => $bill->id,
        ]);
    }

    /**
     * Create Expense record from Bill
     */
    protected function createExpenseFromBill(Bill $bill)
    {
        $expenseNo = 'EXP-' . $bill->bill_no;
        
        Expense::create([
            'title' => 'Bill: ' . $bill->customer_name,
            'expense_no' => $expenseNo,
            'expense_date' => $bill->bill_date,
            'category' => 'Bill Generator',
            'description' => 'Bill No: ' . $bill->bill_no . ($bill->customer_address ? ' - ' . $bill->customer_address : ''),
            'amount' => $bill->total_amount,
            'payment_method' => $this->mapPaymentMethod($bill->payment_method),
            'vendor' => $bill->customer_name,
            'reference' => $bill->payment_reference ?? $bill->bill_no,
            'notes' => 'Generated from Bill: ' . $bill->bill_no,
            'created_by' => $bill->created_by,
            'bill_id' => $bill->id,
        ]);
    }

    /**
     * Update or create Income record from Bill
     */
    protected function updateOrCreateIncomeFromBill(Bill $bill)
    {
        $incomeNo = 'INC-' . $bill->bill_no;
        
        $income = Income::where('bill_id', $bill->id)->first();
        
        $data = [
            'title' => 'Bill: ' . $bill->customer_name,
            'income_no' => $incomeNo,
            'income_date' => $bill->bill_date,
            'source' => $bill->source ?? 'Bill Generator',
            'description' => 'Bill No: ' . $bill->bill_no . ($bill->customer_address ? ' - ' . $bill->customer_address : ''),
            'amount' => $bill->total_amount,
            'payment_method' => $this->mapPaymentMethod($bill->payment_method),
            'reference' => $bill->payment_reference ?? $bill->bill_no,
            'notes' => 'Generated from Bill: ' . $bill->bill_no,
            'created_by' => $bill->created_by,
            'bill_id' => $bill->id,
        ];

        if ($income) {
            $income->update($data);
        } else {
            Income::create($data);
        }
    }

    /**
     * Update or create Expense record from Bill
     */
    protected function updateOrCreateExpenseFromBill(Bill $bill)
    {
        $expenseNo = 'EXP-' . $bill->bill_no;
        
        $expense = Expense::where('bill_id', $bill->id)->first();
        
        $data = [
            'title' => 'Bill: ' . $bill->customer_name,
            'expense_no' => $expenseNo,
            'expense_date' => $bill->bill_date,
            'category' => 'Bill Generator',
            'description' => 'Bill No: ' . $bill->bill_no . ($bill->customer_address ? ' - ' . $bill->customer_address : ''),
            'amount' => $bill->total_amount,
            'payment_method' => $this->mapPaymentMethod($bill->payment_method),
            'vendor' => $bill->customer_name,
            'reference' => $bill->payment_reference ?? $bill->bill_no,
            'notes' => 'Generated from Bill: ' . $bill->bill_no,
            'created_by' => $bill->created_by,
            'bill_id' => $bill->id,
        ];

        if ($expense) {
            $expense->update($data);
        } else {
            Expense::create($data);
        }
    }

    /**
     * Map bill payment method to income/expense payment method
     */
    protected function mapPaymentMethod($billPaymentMethod)
    {
        $mapping = [
            'cash' => 'Cash',
            'bank' => 'Bank Transfer',
            'cheque' => 'Check',
            'mobile_banking' => 'Mobile Banking',
        ];

        return $mapping[$billPaymentMethod] ?? $billPaymentMethod ?? null;
    }

    /**
     * Calculate subtotal for a bill from its items array.
     *
     * @param array<int,array<string,mixed>> $items
     */
    protected function calculateBillSubtotalFromItems(array $items): float
    {
        $subtotal = 0.0;
        foreach ($items as $item) {
            if (isset($item['amount'])) {
                $subtotal += (float) $item['amount'];
            } elseif (isset($item['total'])) {
                $subtotal += (float) $item['total'];
            }
        }

        return $subtotal;
    }
}

