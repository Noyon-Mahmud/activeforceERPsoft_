@extends('layouts.app')

@section('title', 'Notebook Generator')
@section('page-title', 'Notebook Generator')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('generator.notebook') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Notebook Generator</h5>
                <div>
                    <div class="btn-group me-3" role="group">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="showLeaveApplicationModal()" title="Load Leave Application Template">
                            <i class="fas fa-calendar-alt me-1"></i>Leave Application
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="showJoiningLetterModal()" title="Load Joining Letter Template">
                            <i class="fas fa-file-signature me-1"></i>Joining Letter
                        </button>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveNotebook()">
                        <i class="fas fa-save me-2"></i>Save
                    </button>
                    <button type="button" class="btn btn-success btn-sm ms-2" onclick="printNotebook()">
                        <i class="fas fa-print me-2"></i>Print
                    </button>
                    <button type="button" class="btn btn-danger btn-sm ms-2" onclick="downloadPDF()">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="notebookPreview" class="notebook-container">
                    <div class="notebook-page" style="background-image: url('{{ asset('storage/pdf-image/AC Pad - Copy.jpg') }}'); background-size: 8.27in 11.69in; background-position: top left; background-repeat: no-repeat;">
                        <div class="notebook-content">
                            <div class="notebook-text-area" contenteditable="true" id="notebookTextArea">
                                @if(isset($notebook) && $notebook)
                                    {!! $notebook->content !!}
                                @else
                                    <p>Write your notes here...</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Save Notebook Modal -->
<div class="modal fade" id="saveNotebookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Save Notebook</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="saveNotebookForm">
                    <div class="mb-3">
                        <label for="notebookTitle" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="notebookTitle" name="title" placeholder="Enter notebook title" value="{{ isset($notebook) && $notebook ? $notebook->title : '' }}" required>
                    </div>
                    <input type="hidden" id="notebookContent" name="content">
                    <input type="hidden" id="notebookId" name="id" value="{{ isset($notebook) && $notebook ? $notebook->id : '' }}">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmSaveNotebook()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Leave Application Template Modal -->
<div class="modal fade" id="leaveApplicationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i>Leave Application Template</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="leaveApplicationForm">
                    <div class="mb-3">
                        <label for="leaveEmployee" class="form-label">Employee <span class="text-danger">*</span></label>
                        <select class="form-select" id="leaveEmployee" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" 
                                    data-name="{{ $employee->full_name }}"
                                    data-id="{{ $employee->employee_id }}"
                                    data-designation="{{ $employee->designation->name ?? 'N/A' }}"
                                    data-department="{{ $employee->department->name ?? 'N/A' }}">
                                    {{ $employee->full_name }} ({{ $employee->employee_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="leaveStartDate" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="leaveStartDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="leaveEndDate" class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="leaveEndDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="leaveReason" class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="leaveReason" rows="3" required placeholder="Enter leave reason"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="loadLeaveApplicationTemplate()">Load Template</button>
            </div>
        </div>
    </div>
</div>

<!-- Joining Letter Template Modal -->
<div class="modal fade" id="joiningLetterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-file-signature me-2"></i>Joining Letter Template</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="joiningLetterForm">
                    <div class="mb-3">
                        <label for="joiningEmployee" class="form-label">Employee <span class="text-danger">*</span></label>
                        <select class="form-select" id="joiningEmployee" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    data-name="{{ $employee->full_name }}"
                                    data-first-name="{{ $employee->first_name }}"
                                    data-id="{{ $employee->employee_id }}"
                                    data-designation="{{ $employee->designation->name ?? 'N/A' }}"
                                    data-department="{{ $employee->department->name ?? 'N/A' }}"
                                    data-joining-date="{{ $employee->joining_date ? $employee->joining_date->format('d F Y') : '' }}"
                                    data-salary="{{ $employee->salary ?? '' }}"
                                    data-address="{{ $employee->address ?? '' }}">
                                    {{ $employee->full_name }} ({{ $employee->employee_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="loadJoiningLetterTemplate()">Load Template</button>
            </div>
        </div>
    </div>
</div>

<!-- Include html2pdf library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
    .notebook-container {
        background: #f5f5f5;
        padding: 20px;
        min-height: 600px;
    }
    .notebook-page {
        width: 8.27in;
        min-height: 11.69in;
        height: 11.69in;
        background: white;
        margin: 0 auto;
        padding: 1.3in 0.7in 1.1in 0.7in;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        position: relative;
        background-size: 8.27in 11.69in !important;
        background-position: top left !important;
        background-repeat: no-repeat !important;
    }
    .notebook-content {
        position: relative;
        z-index: 10;
        width: 100%;
        min-height: 400px;
    }
    .notebook-text-area {
        position: relative;
        z-index: 10;
        min-height: 500px;
        padding: 20px;
        font-size: 14px;
        line-height: 1.6;
        color: #000;
        outline: none;
        text-align: left;
    }
    .notebook-text-area:focus {
        outline: none;
    }
    .notebook-text-area p {
        margin-bottom: 10px;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        .notebook-page, .notebook-page * {
            visibility: visible;
        }
        .notebook-page {
            position: absolute;
            left: 0;
            top: 0;
            width: 8.27in;
            min-height: 11.69in;
            height: 11.69in;
            margin: 0;
            padding: 1.3in 0.7in 1.1in 0.7in;
            box-shadow: none;
        }
        .notebook-container {
            background: white;
            padding: 0;
        }
        .no-print {
            display: none !important;
        }
        @page {
            size: A4;
            margin: 0;
        }
    }
</style>

<script>
    function printNotebook() {
        const content = document.getElementById('notebookTextArea').innerHTML;
        const title = '{{ isset($notebook) && $notebook ? $notebook->title : "Notebook" }}';
        
        // Create form and submit to print route
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("generator.notebook.print") }}';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const contentInput = document.createElement('input');
        contentInput.type = 'hidden';
        contentInput.name = 'content';
        contentInput.value = content;
        form.appendChild(contentInput);
        
        const titleInput = document.createElement('input');
        titleInput.type = 'hidden';
        titleInput.name = 'title';
        titleInput.value = title;
        form.appendChild(titleInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    function downloadPDF() {
        const content = document.getElementById('notebookTextArea').innerHTML;
        const title = '{{ isset($notebook) && $notebook ? $notebook->title : "Notebook" }}';
        
        // Create form and submit to print route
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("generator.notebook.print") }}';
        form.target = '_blank';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const contentInput = document.createElement('input');
        contentInput.type = 'hidden';
        contentInput.name = 'content';
        contentInput.value = content;
        form.appendChild(contentInput);
        
        const titleInput = document.createElement('input');
        titleInput.type = 'hidden';
        titleInput.name = 'title';
        titleInput.value = title;
        form.appendChild(titleInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    function saveNotebook() {
        const content = document.getElementById('notebookTextArea').innerHTML;
        document.getElementById('notebookContent').value = content;
        const modal = new bootstrap.Modal(document.getElementById('saveNotebookModal'));
        modal.show();
    }

    function confirmSaveNotebook() {
        const form = document.getElementById('saveNotebookForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const title = document.getElementById('notebookTitle').value;
        const content = document.getElementById('notebookContent').value;
        const notebookId = document.getElementById('notebookId').value;

        const url = notebookId ? `{{ route("generator.notebook.update", ":id") }}`.replace(':id', notebookId) : '{{ route("generator.notebook.save") }}';
        const method = notebookId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                title: title,
                content: content
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Notebook saved successfully!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '{{ route("generator.notebook") }}';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Error saving notebook'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error saving notebook'
            });
        });
    }

    function showLeaveApplicationModal() {
        const modal = new bootstrap.Modal(document.getElementById('leaveApplicationModal'));
        modal.show();
    }

    function showJoiningLetterModal() {
        const modal = new bootstrap.Modal(document.getElementById('joiningLetterModal'));
        modal.show();
    }

    function loadLeaveApplicationTemplate() {
        const employeeSelect = document.getElementById('leaveEmployee');
        const startDate = document.getElementById('leaveStartDate').value;
        const endDate = document.getElementById('leaveEndDate').value;
        const reason = document.getElementById('leaveReason').value;

        if (!employeeSelect.value || !startDate || !endDate || !reason) {
            alert('Please fill in all required fields');
            return;
        }

        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const employeeName = selectedOption.getAttribute('data-name');
        const employeeId = selectedOption.getAttribute('data-id');
        const designation = selectedOption.getAttribute('data-designation');
        const department = selectedOption.getAttribute('data-department');

        const startDateObj = new Date(startDate);
        const endDateObj = new Date(endDate);
        const totalDays = Math.ceil((endDateObj - startDateObj) / (1000 * 60 * 60 * 24)) + 1;

        const startDateStr = startDateObj.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
        const endDateStr = endDateObj.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
        const currentDate = new Date();
        const dateStr = currentDate.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });

        const template = `Date: ${dateStr}

Subject: Application for Leave

Dear Sir/Madam,

I, ${employeeName} (Employee ID: ${employeeId}), working as ${designation} in the ${department} department, would like to apply for leave from ${startDateStr} to ${endDateStr} (${totalDays} days).

Reason: ${reason}

I request you to kindly approve my leave application. I will ensure that all my pending work is completed before my leave period.

Thank you for your consideration.

Yours sincerely,

${employeeName}
Employee ID: ${employeeId}
Date: ${dateStr}`;

        // Format template with proper line breaks
        const formattedTemplate = template.split('\n').map(line => line.trim() ? `<p>${line}</p>` : '<p><br></p>').join('');
        document.getElementById('notebookTextArea').innerHTML = formattedTemplate;
        bootstrap.Modal.getInstance(document.getElementById('leaveApplicationModal')).hide();
    }

    function loadJoiningLetterTemplate() {
        const employeeSelect = document.getElementById('joiningEmployee');

        if (!employeeSelect.value) {
            alert('Please select an employee');
            return;
        }

        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const employeeName = selectedOption.getAttribute('data-name');
        const firstName = selectedOption.getAttribute('data-first-name');
        const employeeId = selectedOption.getAttribute('data-id');
        const designation = selectedOption.getAttribute('data-designation');
        const department = selectedOption.getAttribute('data-department');
        const joiningDate = selectedOption.getAttribute('data-joining-date') || 'N/A';
        const salary = selectedOption.getAttribute('data-salary') || 'N/A';
        const address = selectedOption.getAttribute('data-address') || '';

        const currentDate = new Date();
        const dateStr = currentDate.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });

        const companyName = '{{ $settings->company_name ?? "Active Securities & IT Solution" }}';
        const companyAddress = '{{ $settings->company_address ?? "House# 5/4, Block# 1, Monipuripara, Sangsad Avenue, Tejgaon, Dhaka-1215" }}';
        const currencySymbol = '{{ $settings->currency_symbol ?? "৳" }}';
        const companyPhone = '{{ $settings->company_phone ?? "" }}';
        const companyEmail = '{{ $settings->company_email ?? "" }}';

        const template = `<div style="text-align: left; line-height: 1.8;">
            <p style="margin-bottom: 20px;"><strong>Date:</strong> ${dateStr}</p>
            
            <p style="margin-bottom: 5px;"><strong>To,</strong></p>
            <p style="margin-bottom: 5px; margin-left: 20px;">${employeeName}</p>
            <p style="margin-bottom: 5px; margin-left: 20px;">Employee ID: ${employeeId}</p>
            ${address ? `<p style="margin-bottom: 20px; margin-left: 20px;">${address}</p>` : '<p style="margin-bottom: 20px;"></p>'}
            
            <p style="margin-bottom: 20px;"><strong>Subject: Appointment Letter - Joining Confirmation</strong></p>
            
            <p style="margin-bottom: 15px;">Dear ${firstName},</p>
            
            <p style="margin-bottom: 15px; text-align: justify;">We are pleased to confirm your appointment as <strong>${designation}</strong> in the <strong>${department}</strong> department of ${companyName}.</p>
            
            <p style="margin-bottom: 15px; text-align: justify;">Your joining date is <strong>${joiningDate}</strong>.</p>
            
            ${salary !== 'N/A' ? `<p style="margin-bottom: 15px; text-align: justify;">Your initial salary will be <strong>${currencySymbol}${salary}</strong> per month.</p>` : ''}
            
            <p style="margin-bottom: 15px; text-align: justify;">We welcome you to our team and look forward to your valuable contributions. Please report to the office on your joining date.</p>
            
            <p style="margin-bottom: 15px; text-align: justify;">If you have any questions, please feel free to contact us.</p>
            
            <p style="margin-bottom: 20px; margin-top: 30px;">Best regards,</p>
            
            <div style="margin-top: 30px; margin-bottom: 10px;">
                <p style="margin-bottom: 5px;"><strong>${companyName}</strong></p>
                <p style="margin-bottom: 5px;">Corporate Office: ${companyAddress}</p>
                <p style="margin-bottom: 5px;">${companyAddress}</p>
                ${companyPhone || companyEmail ? `<p style="margin-bottom: 10px;">${companyPhone ? 'T: ' + companyPhone : ''} ${companyPhone && companyEmail ? '|' : ''} ${companyEmail ? 'E: ' + companyEmail : ''} ${companyEmail ? 'W: www.activesecbd.com' : ''}</p>` : ''}
            </div>
            
            <p style="margin-top: 30px; text-align: center;"><strong>Date:</strong> ${dateStr}</p>
        </div>`;
        
        document.getElementById('notebookTextArea').innerHTML = template;
        bootstrap.Modal.getInstance(document.getElementById('joiningLetterModal')).hide();
    }
</script>
@endsection
