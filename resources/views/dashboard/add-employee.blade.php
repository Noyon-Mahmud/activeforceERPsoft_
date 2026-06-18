@extends('layouts.app')

@section('title', 'Add New Employee')
@section('page-title', '+ New Employee')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hr') }}">Employees</a></li>
                    <li class="breadcrumb-item active">New Employee</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ route('hr.employee.store') }}" method="POST" enctype="multipart/form-data" id="addEmployeeForm">
        @csrf
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-md-6">
                <!-- Personal Details Section -->
                <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                        <i class="fas fa-user me-2"></i>Personal Details
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="mb-3 text-center">
                            <div id="photoPreview" style="width: 200px; height: 166px; border: 2px dashed #e9ecef; border-radius: 8px; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; overflow: hidden;">
                                <i class="fas fa-camera fa-3x text-muted" id="photoIcon"></i>
                                <img id="photoPreviewImg" src="" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <label for="photo" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-image me-1"></i>Select image
                            </label>
                            <input type="file" class="d-none" id="photo" name="photo" accept="image/*" onchange="previewPhoto(this)">
                            <div class="mt-2">
                                <small class="text-danger"><strong>NOTE! Image Size must be (872px by 724px)</strong></small>
                            </div>
                            @error('photo')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="first_name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Employee Name" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="father_name" class="form-label fw-semibold">Father's Name</label>
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                   id="father_name" name="father_name" value="{{ old('father_name') }}" placeholder="Father Name">
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label fw-semibold">Gender</label>
                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="blood_group" class="form-label fw-semibold">Blood Group</label>
                            <input type="text" class="form-control @error('blood_group') is-invalid @enderror"
                                   id="blood_group" name="blood_group" value="{{ old('blood_group') }}" placeholder="e.g., O+">
                            @error('blood_group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contact Number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="local_address" class="form-label fw-semibold">Local Address</label>
                            <textarea class="form-control @error('local_address') is-invalid @enderror" 
                                      id="local_address" name="local_address" rows="2">{{ old('local_address') }}</textarea>
                            @error('local_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="permanent_address" class="form-label fw-semibold">Permanent Address</label>
                            <textarea class="form-control @error('permanent_address') is-invalid @enderror" 
                                      id="permanent_address" name="permanent_address" rows="2">{{ old('permanent_address') }}</textarea>
                            @error('permanent_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <!-- Company Details Section -->
                <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                        <i class="fas fa-briefcase me-2"></i>Company Details
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="mb-3">
                            <label for="employee_id" class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('employee_id') is-invalid @enderror" 
                                   id="employee_id" name="employee_id" value="{{ old('employee_id') }}" placeholder="Employee ID" required>
                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="department_id" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                            <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="designation_id" class="form-label fw-semibold">Designation <span class="text-danger">*</span></label>
                            <select class="form-select @error('designation_id') is-invalid @enderror" id="designation_id" name="designation_id" required>
                                <option value="">Select Designation</option>
                                @foreach($designations as $desig)
                                    <option value="{{ $desig->id }}" {{ old('designation_id') == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                                @endforeach
                            </select>
                            @error('designation_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="joining_date" class="form-label fw-semibold">Date of Joining</label>
                            <input type="date" class="form-control @error('joining_date') is-invalid @enderror" 
                                   id="joining_date" name="joining_date" value="{{ old('joining_date') }}">
                            @error('joining_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="salary" class="form-label fw-semibold">Joining Salary</label>
                            <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                   id="salary" name="salary" value="{{ old('salary') }}" placeholder="Current Salary">
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="authorised_signature" class="form-label fw-semibold">Authorised Signature</label>
                            <input type="file" class="form-control @error('authorised_signature') is-invalid @enderror" 
                                   id="authorised_signature" name="authorised_signature" accept="image/*" onchange="previewSignature(this)">
                            <small class="text-muted">Upload signature image (JPG, PNG, GIF)</small>
                            <div id="signaturePreview" class="mt-2" style="display: none;">
                                <img id="signaturePreviewImg" src="" alt="Signature Preview" style="max-width: 200px; max-height: 100px; border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                            </div>
                            @error('authorised_signature')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Section (Full Width) -->
        <div class="card mb-3" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; padding: 15px 20px;">
                <i class="fas fa-file-alt me-2"></i>Documents
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="resume" class="form-label fw-semibold">Resume</label>
                        <input type="file" class="form-control @error('resume') is-invalid @enderror" 
                               id="resume" name="resume" accept=".pdf,.doc,.docx">
                        @error('resume')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="offer_letter" class="form-label fw-semibold">Offer Letter</label>
                        <input type="file" class="form-control @error('offer_letter') is-invalid @enderror" 
                               id="offer_letter" name="offer_letter" accept=".pdf,.doc,.docx">
                        @error('offer_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="joining_letter" class="form-label fw-semibold">Joining Letter</label>
                        <input type="file" class="form-control @error('joining_letter') is-invalid @enderror" 
                               id="joining_letter" name="joining_letter" accept=".pdf,.doc,.docx">
                        @error('joining_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="contract_agreement" class="form-label fw-semibold">Contract and Agreement</label>
                        <input type="file" class="form-control @error('contract_agreement') is-invalid @enderror" 
                               id="contract_agreement" name="contract_agreement" accept=".pdf,.doc,.docx">
                        @error('contract_agreement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="id_proof" class="form-label fw-semibold">ID Proof</label>
                        <input type="file" class="form-control @error('id_proof') is-invalid @enderror" 
                               id="id_proof" name="id_proof" accept=".pdf,.jpg,.jpeg,.png">
                        @error('id_proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="custom_document_title" class="form-label fw-semibold">Document Title</label>
                        <input type="text" class="form-control @error('custom_document_title') is-invalid @enderror"
                               id="custom_document_title" name="custom_document_title"
                               value="{{ old('custom_document_title') }}" placeholder="e.g. Experience Letter">
                        @error('custom_document_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="custom_document_file" class="form-label fw-semibold">Upload Document</label>
                        <input type="file" class="form-control @error('custom_document_file') is-invalid @enderror" 
                               id="custom_document_file" name="custom_document_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="text-muted">Add any additional document with the title above.</small>
                        @error('custom_document_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mb-4">
            <button type="submit" class="btn btn-success btn-lg" id="submitBtn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; padding: 12px 40px;">
                <i class="fas fa-save me-2"></i>Submit
            </button>
        </div>
    </form>
</div>

<script>
    // Photo Preview Function
    function previewPhoto(input) {
        const preview = document.getElementById('photoPreviewImg');
        const icon = document.getElementById('photoIcon');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (icon) icon.style.display = 'none';
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
            if (icon) icon.style.display = 'block';
        }
    }

    // Signature Preview Function
    function previewSignature(input) {
        const previewContainer = document.getElementById('signaturePreview');
        const preview = document.getElementById('signaturePreviewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            previewContainer.style.display = 'none';
        }
    }

    // Form Submission Handler
    document.getElementById('addEmployeeForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
    });

    // Sweet Alert for Success Message (will show on HR page after redirect)
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            timerProgressBar: true,
            background: '#fff',
            color: '#333'
        });
    @endif

    // Sweet Alert for Error Messages
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: '<ul style="text-align: left; margin: 0; padding-left: 20px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#667eea'
        });
    @endif
</script>
@endsection

