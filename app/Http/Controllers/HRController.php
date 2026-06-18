<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Settings;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HRController extends Controller
{
    public function index()
    {
        // Paginate to keep the employee list light and navigable
        $employees = Employee::with(['department', 'designation', 'user'])
            ->latest()
            ->paginate(20)
            ->withQueryString();
        $departments = Department::where('is_active', true)->withCount('employees')->get();
        $designations = Designation::where('is_active', true)->get();
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        
        // Prepare employees data for JavaScript
        $employeesData = $employees->map(function($emp) {
            return [
                'id' => $emp->id,
                'employee_id' => $emp->employee_id,
                'first_name' => $emp->first_name,
                'last_name' => $emp->last_name,
                'email' => $emp->email,
                'phone' => $emp->phone,
                'date_of_birth' => $emp->date_of_birth ? $emp->date_of_birth->format('Y-m-d') : null,
                'gender' => $emp->gender,
                'address' => $emp->address,
                'nid' => $emp->nid,
                'department_id' => $emp->department_id,
                'designation_id' => $emp->designation_id,
                'joining_date' => $emp->joining_date ? $emp->joining_date->format('Y-m-d') : null,
                'salary' => $emp->salary,
                'photo' => $emp->photo,
                'status' => $emp->status,
                'notes' => $emp->notes,
            ];
        })->keyBy('id');
        
        return view('dashboard.hr', compact('employees', 'departments', 'designations', 'totalEmployees', 'activeEmployees', 'employeesData'));
    }

    public function exportPdf(Request $request)
    {
        // Check if GD extension is available (required by dompdf for image processing)
        if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
            return redirect()->route('hr')
                ->with('error', 'PDF export requires the PHP GD extension. Please enable it in your php.ini file (C:\\xampp\\php\\php.ini). Find the line "extension=gd" and remove the semicolon (;) if present. Then restart Apache in XAMPP Control Panel.');
        }

        $query = Employee::with(['department', 'designation']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_id', 'like', '%' . $search . '%')
                    ->orWhere('first_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('employee_id')->get();
        $settings = Settings::getSettings();
        $filters = [
            'search' => $search ?? null,
            'status' => $request->input('status'),
            'department' => null,
        ];

        if ($request->filled('department_id')) {
            $department = Department::find($request->input('department_id'));
            $filters['department'] = $department ? $department->name : null;
        }

        $logoBase64 = $this->getLogoBase64($settings);
        
        // Get watermark and footer logo as base64
        $watermarkBase64 = $this->getImageBase64('storage/notepedimage/wathermarklogonootpade.png');
        $headerSideLogoBase64 = $this->getImageBase64('storage/notepedimage/header_side_logo.png');
        $footerLogoBase64 = $this->getImageBase64('storage/notepedimage/logofooter-removebg-preview.png');
        $defaultHeaderLogoBase64 = $this->getImageBase64('storage/notepedimage/Eak43SxD8HMSdJXdmhZ1hCFeA88sHWNSjTpynE3T.jpg');
        
        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Return HTML view with action buttons (Print and PDF download)
        // Users can use the action buttons to print or download PDF
        return view('dashboard.employee-list-pdf', [
            'employees' => $employees,
            'settings' => $settings,
            'logoBase64' => $logoBase64 ?? $defaultHeaderLogoBase64,
            'watermarkBase64' => $watermarkBase64,
            'headerSideLogoBase64' => $headerSideLogoBase64,
            'footerLogoBase64' => $footerLogoBase64,
            'backgroundImageBase64' => $backgroundImageBase64,
            'filters' => $filters,
            'generatedAt' => now(),
        ]);
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $designations = Designation::where('is_active', true)->get();
        return view('dashboard.add-employee', compact('departments', 'designations'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('documents');
        $departments = Department::where('is_active', true)->get();
        $designations = Designation::where('is_active', true)->get();
        return view('dashboard.edit-employee', compact('employee', 'departments', 'designations'));
    }

    /**
     * Employee Profile PDF-style HTML view with print & download buttons.
     * Uses AC Pad - Copy.jpg as background, without documents section.
     */
    public function getBankDetails(Employee $employee)
    {
        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->full_name,
                'employee_id' => $employee->employee_id,
                'bank_details' => [
                    'account_holder_name' => $employee->account_holder_name,
                    'account_number' => $employee->account_number,
                    'bank_name' => $employee->bank_name,
                    'ifsc_code' => $employee->ifsc_code,
                    'routing_number' => $employee->routing_number,
                    'pan_number' => $employee->pan_number,
                    'branch' => $employee->branch,
                ],
                'mobile_banking' => [
                    'type' => $employee->mobile_banking_type,
                    'number' => $employee->mobile_banking_number,
                ]
            ]
        ]);
    }

    public function employeeProfilePdf(Employee $employee)
    {
        // Same GD check as exportPdf (for dompdf/html2pdf image processing)
        if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
            return redirect()->route('hr.employee.profile', $employee)
                ->with('error', 'Profile PDF view requires the PHP GD extension. Please enable it in your server php.ini.');
        }

        $employee->load(['department', 'designation']);
        $settings = Settings::getSettings();

        // Background pad image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Employee photo as base64 so it always renders (even when /storage is blocked)
        $employeePhotoBase64 = $employee->photo
            ? $this->getImageBase64('storage/' . $employee->photo)
            : null;

        // Employee authorised signature as base64 (for reliable rendering)
        $employeeSignatureBase64 = $employee->authorised_signature
            ? $this->getImageBase64('storage/' . $employee->authorised_signature)
            : null;

        return view('dashboard.employee-profile-pdf', [
            'employee' => $employee,
            'settings' => $settings,
            'backgroundImageBase64' => $backgroundImageBase64,
            'employeePhotoBase64' => $employeePhotoBase64,
            'employeeSignatureBase64' => $employeeSignatureBase64,
            'generatedAt' => now(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|max:50|unique:employees,employee_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'blood_group' => 'nullable|string|max:5',
            'local_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'nid' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'joining_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'authorised_signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive,terminated',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'offer_letter' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'joining_letter' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'contract_agreement' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'custom_document_title' => 'nullable|string|max:255|required_with:custom_document_file',
            'custom_document_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240|required_with:custom_document_title',
            // Bank Account Details
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
            'routing_number' => 'nullable|string|max:255',
            'pan_number' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:255',
            // Mobile Banking Details
            'mobile_banking_type' => 'nullable|string|max:255|in:nagad,bkash,rocket,upay,other',
            'mobile_banking_number' => 'nullable|string|max:255',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employee-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        // Handle authorised signature upload
        if ($request->hasFile('authorised_signature')) {
            $signaturePath = $request->file('authorised_signature')->store('employee-signatures', 'public');
            $validated['authorised_signature'] = $signaturePath;
        }

        // Create employee
        $employee = Employee::create([
            'employee_id' => $validated['employee_id'],
            'user_id' => null,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? '',
            'father_name' => $validated['father_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'blood_group' => $validated['blood_group'] ?? null,
            'local_address' => $validated['local_address'] ?? null,
            'permanent_address' => $validated['permanent_address'] ?? null,
            'nid' => $validated['nid'] ?? null,
            'department_id' => $validated['department_id'],
            'designation_id' => $validated['designation_id'],
            'joining_date' => $validated['joining_date'] ?? null,
            'salary' => $validated['salary'] ?? null,
            'photo' => $validated['photo'] ?? null,
            'authorised_signature' => $validated['authorised_signature'] ?? null,
            'status' => $validated['status'],
            // Bank Account Details
            'account_holder_name' => $validated['account_holder_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'ifsc_code' => $validated['ifsc_code'] ?? null,
            'routing_number' => $validated['routing_number'] ?? null,
            'pan_number' => $validated['pan_number'] ?? null,
            'branch' => $validated['branch'] ?? null,
            // Mobile Banking Details
            'mobile_banking_type' => $validated['mobile_banking_type'] ?? null,
            'mobile_banking_number' => $validated['mobile_banking_number'] ?? null,
        ]);

        // Handle document uploads
        $documentTypes = [
            'resume' => ['title' => 'Resume', 'category' => 'Employee Documents'],
            'offer_letter' => ['title' => 'Offer Letter', 'category' => 'Employee Documents'],
            'joining_letter' => ['title' => 'Joining Letter', 'category' => 'Employee Documents'],
            'contract_agreement' => ['title' => 'Contract and Agreement', 'category' => 'Employee Documents'],
            'id_proof' => ['title' => 'ID Proof', 'category' => 'Employee Documents'],
        ];

        foreach ($documentTypes as $field => $docInfo) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . Str::slug($docInfo['title']) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs("employee-documents/{$employee->id}", $fileName, 'public');

                $employee->documents()->create([
                    'title' => $docInfo['title'],
                    'category' => $docInfo['category'],
                    'category_id' => null,
                    'description' => null,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                    'uploaded_by' => Auth::id(),
                    'upload_date' => now(),
                    'status' => 1,
                ]);
            }
        }

        // Handle custom document with title
        if ($request->hasFile('custom_document_file') && $request->filled('custom_document_title')) {
            $file = $request->file('custom_document_file');
            $title = $request->input('custom_document_title');
            $fileName = time() . '_' . Str::slug($title) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs("employee-documents/{$employee->id}", $fileName, 'public');

            $employee->documents()->create([
                'title' => $title,
                'category' => 'Employee Documents',
                'category_id' => null,
                'description' => null,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
                'upload_date' => now(),
                'status' => 1,
            ]);
        }

        return redirect()->route('hr')->with('success', 'Employee added successfully!');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|max:50|unique:employees,employee_id,' . $employee->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'blood_group' => 'nullable|string|max:5',
            'local_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'nid' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'joining_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'authorised_signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive,terminated',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'offer_letter' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'joining_letter' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'contract_agreement' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'custom_document_title' => 'nullable|string|max:255|required_with:custom_document_file',
            'custom_document_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240|required_with:custom_document_title',
            // Bank Account Details
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
            'routing_number' => 'nullable|string|max:255',
            'pan_number' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:255',
            // Mobile Banking Details
            'mobile_banking_type' => 'nullable|string|max:255|in:nagad,bkash,rocket,upay,other',
            'mobile_banking_number' => 'nullable|string|max:255',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }
            
            $photoPath = $request->file('photo')->store('employee-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        // Handle authorised signature upload
        if ($request->hasFile('authorised_signature')) {
            // Delete old signature if exists
            if ($employee->authorised_signature && Storage::disk('public')->exists($employee->authorised_signature)) {
                Storage::disk('public')->delete($employee->authorised_signature);
            }
            
            $signaturePath = $request->file('authorised_signature')->store('employee-signatures', 'public');
            $validated['authorised_signature'] = $signaturePath;
        }

        $employee->update([
            'employee_id' => $validated['employee_id'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? '',
            'father_name' => $validated['father_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'blood_group' => $validated['blood_group'] ?? null,
            'local_address' => $validated['local_address'] ?? null,
            'permanent_address' => $validated['permanent_address'] ?? null,
            'nid' => $validated['nid'] ?? null,
            'department_id' => $validated['department_id'],
            'designation_id' => $validated['designation_id'],
            'joining_date' => $validated['joining_date'] ?? null,
            'salary' => $validated['salary'] ?? null,
            'photo' => $validated['photo'] ?? $employee->photo,
            'authorised_signature' => $validated['authorised_signature'] ?? $employee->authorised_signature,
            'status' => $validated['status'],
            // Bank Account Details
            'account_holder_name' => $validated['account_holder_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'ifsc_code' => $validated['ifsc_code'] ?? null,
            'routing_number' => $validated['routing_number'] ?? null,
            'pan_number' => $validated['pan_number'] ?? null,
            'branch' => $validated['branch'] ?? null,
            // Mobile Banking Details
            'mobile_banking_type' => $validated['mobile_banking_type'] ?? null,
            'mobile_banking_number' => $validated['mobile_banking_number'] ?? null,
        ]);

        // Handle document uploads - delete old and upload new
        $documentTypes = [
            'resume' => ['title' => 'Resume', 'category' => 'Employee Documents'],
            'offer_letter' => ['title' => 'Offer Letter', 'category' => 'Employee Documents'],
            'joining_letter' => ['title' => 'Joining Letter', 'category' => 'Employee Documents'],
            'contract_agreement' => ['title' => 'Contract and Agreement', 'category' => 'Employee Documents'],
            'id_proof' => ['title' => 'ID Proof', 'category' => 'Employee Documents'],
        ];

        foreach ($documentTypes as $field => $docInfo) {
            if ($request->hasFile($field)) {
                // Find and delete old document with same title
                $oldDocument = $employee->documents()->where('title', $docInfo['title'])->first();
                if ($oldDocument) {
                    // Delete old file from storage
                    if ($oldDocument->file_path && Storage::disk('public')->exists($oldDocument->file_path)) {
                        Storage::disk('public')->delete($oldDocument->file_path);
                    }
                    // Delete old document record
                    $oldDocument->delete();
                }

                // Upload new file
                $file = $request->file($field);
                $fileName = time() . '_' . Str::slug($docInfo['title']) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs("employee-documents/{$employee->id}", $fileName, 'public');

                // Create new document record
                $employee->documents()->create([
                    'title' => $docInfo['title'],
                    'category' => $docInfo['category'],
                    'category_id' => null,
                    'description' => null,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                    'uploaded_by' => Auth::id(),
                    'upload_date' => now(),
                    'status' => 1,
                ]);
            }
        }

        // Handle custom document with title (replace if same title exists)
        if ($request->hasFile('custom_document_file') && $request->filled('custom_document_title')) {
            $title = $request->input('custom_document_title');

            // Delete old document with same title if exists
            $oldDocument = $employee->documents()->where('title', $title)->first();
            if ($oldDocument) {
                if ($oldDocument->file_path && Storage::disk('public')->exists($oldDocument->file_path)) {
                    Storage::disk('public')->delete($oldDocument->file_path);
                }
                $oldDocument->delete();
            }

            $file = $request->file('custom_document_file');
            $fileName = time() . '_' . Str::slug($title) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs("employee-documents/{$employee->id}", $fileName, 'public');

            $employee->documents()->create([
                'title' => $title,
                'category' => 'Employee Documents',
                'category_id' => null,
                'description' => null,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
                'upload_date' => now(),
                'status' => 1,
            ]);
        }

        return redirect()->route('hr')->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        // Delete employee photo if exists
        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        // Delete authorised signature if exists
        if ($employee->authorised_signature && Storage::disk('public')->exists($employee->authorised_signature)) {
            Storage::disk('public')->delete($employee->authorised_signature);
        }

        // Delete all related documents & their files
        foreach ($employee->documents as $document) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            $document->delete();
        }

        // Clean up any remaining employee document directories (by id or employee_id)
        if ($employee->id) {
            Storage::disk('public')->deleteDirectory('employee-documents/' . $employee->id);
        }
        if ($employee->employee_id) {
            Storage::disk('public')->deleteDirectory('employee-documents/' . $employee->employee_id);
        }

        $employee->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Employee deleted successfully!',
            ]);
        }

        return redirect()->route('hr')->with('success', 'Employee deleted successfully!');
    }

    // Department Management
    public function departmentIndex()
    {
        $departments = Department::where('is_active', true)->withCount('employees')->latest()->get();
        return view('dashboard.department', compact('departments'));
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'code' => 'nullable|string|max:50|unique:departments,code',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = true;
        Department::create($validated);

        return redirect()->route('hr.department')->with('success', 'Department added successfully!');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'code' => 'nullable|string|max:50|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
        ]);

        // Convert empty code to null
        if (isset($validated['code']) && empty($validated['code'])) {
            $validated['code'] = null;
        }

        $department->update($validated);

        return redirect()->route('hr.department')->with('success', 'Department updated successfully!');
    }

    public function destroyDepartment(Department $department)
    {
        // Check if department has employees
        if ($department->employees()->count() > 0) {
            return redirect()->route('hr.department')->with('error', 'Cannot delete department with existing employees!');
        }

        $department->delete();

        return redirect()->route('hr.department')->with('success', 'Department deleted successfully!');
    }

    // Designation Management
    public function designationIndex()
    {
        $designations = Designation::where('is_active', true)->with('department')->latest()->get();
        $departments = Department::where('is_active', true)->get();
        return view('dashboard.designation', compact('designations', 'departments'));
    }

    public function storeDesignation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:designations,name',
            'code' => 'nullable|string|max:50|unique:designations,code',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = true;
        Designation::create($validated);

        return redirect()->route('hr.designation')->with('success', 'Designation added successfully!');
    }

    public function updateDesignation(Request $request, Designation $designation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:designations,name,' . $designation->id,
            'code' => 'nullable|string|max:50|unique:designations,code,' . $designation->id,
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        // Convert empty code to null
        if (isset($validated['code']) && empty($validated['code'])) {
            $validated['code'] = null;
        }

        // Convert empty department_id to null
        if (isset($validated['department_id']) && empty($validated['department_id'])) {
            $validated['department_id'] = null;
        }

        $designation->update($validated);

        return redirect()->route('hr.designation')->with('success', 'Designation updated successfully!');
    }

    public function destroyDesignation(Designation $designation)
    {
        // Check if designation has employees
        if ($designation->employees()->count() > 0) {
            return redirect()->route('hr.designation')->with('error', 'Cannot delete designation with existing employees!');
        }

        $designation->delete();

        return redirect()->route('hr.designation')->with('success', 'Designation deleted successfully!');
    }

    // Employee Profile Management
    public function profile(Employee $employee)
    {
        $employee->load(['department', 'designation', 'user', 'documents' => function($query) {
            $query->latest('upload_date');
        }]);
        
        // Group documents by category - use category name from relationship or fallback to category column
        $documentsByCategory = $employee->documents->groupBy(function($doc) {
            if ($doc->categoryModel && $doc->categoryModel->name) {
                return $doc->categoryModel->name;
            }
            return $doc->category ?: 'Other Documents';
        });
        
        return view('dashboard.employee-profile', compact('employee', 'documentsByCategory'));
    }

    public function uploadDocument(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:document_categories,id',
            'description' => 'nullable|string',
            'document' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('employee-documents/' . $employee->employee_id, $fileName, 'public');
            
            $document = Document::create([
                'employee_id' => $employee->id,
                'title' => $validated['title'],
                'category_id' => $validated['category_id'] ?? null,
                'category' => 'Employee',
                'description' => $validated['description'] ?? null,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
                'upload_date' => now(),
                'status' => 1,
            ]);

            return redirect()->route('hr.employee.profile', $employee)->with('success', 'Document uploaded successfully!');
        }

        return redirect()->route('hr.employee.profile', $employee)->with('error', 'Failed to upload document!');
    }

    public function deleteDocument(Document $document)
    {
        $employee = $document->employee;
        
        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        $document->delete();
        
        return redirect()->route('hr.employee.profile', $employee)->with('success', 'Document deleted successfully!');
    }

    /**
     * Securely view an employee document (works even if direct /storage access is blocked)
     */
    public function viewEmployeeDocument(Document $document)
    {
        $path = $this->resolveDocumentPath($document->file_path);

        if (!$path) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
        ]);
    }

    /**
     * Securely download an employee document
     */
    public function downloadEmployeeDocument(Document $document)
    {
        $path = $this->resolveDocumentPath($document->file_path);

        if (!$path) {
            abort(404);
        }

        return response()->download($path, $document->file_name);
    }

    /**
     * Try to resolve the absolute filesystem path for a stored document,
     * being tolerant of older uploads that may live in different folders.
     */
    protected function resolveDocumentPath(?string $relativePath): ?string
    {
        if (!$relativePath) {
            return null;
        }

        // 1) Standard Laravel "public" disk (storage/app/public)
        if (Storage::disk('public')->exists($relativePath)) {
            return Storage::disk('public')->path($relativePath);
        }

        // 2) Files that were stored directly under public/storage
        $candidates = [
            public_path($relativePath),
            public_path('storage/' . ltrim($relativePath, '/')),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    protected function getLogoBase64(?Settings $settings): ?string
    {
        if (!$settings || !$settings->company_logo) {
            return null;
        }

        $possiblePaths = [
            storage_path('app/public/' . $settings->company_logo),
            public_path('storage/' . $settings->company_logo),
            storage_path('app/' . $settings->company_logo),
        ];

        foreach ($possiblePaths as $logoPath) {
            if (file_exists($logoPath) && is_file($logoPath)) {
                $imageData = @file_get_contents($logoPath);
                $imageInfo = @getimagesize($logoPath);

                if ($imageData && $imageInfo !== false) {
                    $mimeType = $imageInfo['mime'] ?? 'image/png';
                    return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                }
            }
        }

        return null;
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
