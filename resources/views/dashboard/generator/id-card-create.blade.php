@extends('layouts.app')

@section('title', 'Create ID Card')
@section('page-title', 'Create ID Card')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('generator.id-card') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-address-card me-2"></i>Card Information</h5>
            </div>
            <div class="card-body">
                <form id="idCardForm">
                    <div class="mb-3">
                        <label for="employeeSelect" class="form-label">Employee</label>
                        <select class="form-select" id="employeeSelect" name="employee_id">
                            <option value="">-- Select Employee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" 
                                    data-name="{{ $emp->full_name }}"
                                    data-designation="{{ $emp->designation ? $emp->designation->name : '' }}"
                                    data-department="{{ $emp->department ? $emp->department->name : '' }}"
                                    data-employee-id="{{ $emp->employee_id }}"
                                    data-blood-group="{{ $emp->blood_group }}"
                                    data-photo="{{ $emp->photo ? asset('storage/' . $emp->photo) : '' }}"
                                    data-signature="{{ $emp->authorised_signature ? asset('storage/' . $emp->authorised_signature) : '' }}"
                                    @if(isset($employee) && $employee->id == $emp->id) selected @endif>
                                    {{ $emp->full_name }} - {{ $emp->employee_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cardName" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardName" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardDesignation" class="form-label">Designation <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardDesignation" name="designation" placeholder="e.g., Manager" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardRole" class="form-label">Role/Department Detail</label>
                        <input type="text" class="form-control" id="cardRole" name="role" placeholder="e.g., HK & Pest Control">
                    </div>
                    <div class="mb-3">
                        <label for="cardDepartment" class="form-label">Department <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardDepartment" name="department" placeholder="e.g., Operation" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardIdNumber" class="form-label">ID Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardIdNumber" name="id_number" placeholder="e.g., AF-HPM-1013" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardBloodGroup" class="form-label">Blood Group</label>
                        <input type="text" class="form-control" id="cardBloodGroup" name="blood_group" placeholder="e.g., O+" readonly>
                        <small class="text-muted">Blood group is automatically loaded from employee data and cannot be changed here.</small>
                    </div>
                    <div class="mb-3">
                        <label for="employeePhoto" class="form-label">Employee Photo</label>
                        <input type="file" class="form-control" id="employeePhoto" name="photo" accept="image/*">
                        <small class="text-muted">Upload employee photo</small>
                    </div>
                    <div class="mb-3">
                        <label for="signatureImage" class="form-label">Signature Image</label>
                        <input type="file" class="form-control" id="signatureImage" name="signature" accept="image/*">
                        <small class="text-muted">Upload signature image for back side</small>
                    </div>
                    <div class="mb-3">
                        <label for="qrCodeUpload" class="form-label">QR Code (Optional)</label>
                        <input type="file" class="form-control" id="qrCodeUpload" name="qr_code" accept="image/*">
                        <small class="text-muted">Upload QR Code Image for back side</small>
                    </div>
                    <hr>
                    <h6 class="mb-3">Back Side - Terms & Conditions</h6>
                    <div class="mb-3">
                        <label for="term1" class="form-label">Term 1</label>
                        <input type="text" class="form-control" id="term1" name="term1" placeholder="This card is not transferable.">
                    </div>
                    <div class="mb-3">
                        <label for="term2" class="form-label">Term 2</label>
                        <input type="text" class="form-control" id="term2" name="term2" placeholder="This card is not valid unless signed. Please report the loss of your card immediately to the company.">
                    </div>
                    <div class="mb-3">
                        <label for="term3" class="form-label">Term 3</label>
                        <input type="text" class="form-control" id="term3" name="term3" placeholder="This card is the property of 'Active Securities & IT Solutions' and must be returned upon request.">
                    </div>
                    <div class="mb-3">
                        <label for="cardAddress" class="form-label">Company Address</label>
                        <textarea class="form-control" id="cardAddress" name="address" rows="3" placeholder="Monipuripara, Sangsad Avenue&#10;Tejgoan-1215, Dhaka Bangladesh,&#10;House/Flat no. 5/4, Level 2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="cardEmergency" class="form-label">Emergency Contact</label>
                        <input type="text" class="form-control" id="cardEmergency" name="emergency" placeholder="01844-223071">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="generateCard()">
                            <i class="fas fa-magic me-2"></i>Generate Card
                        </button>
                        <button type="button" class="btn btn-success" onclick="saveIdCard()">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                        <a href="{{ route('generator.id-card') }}" class="btn btn-info">
                            <i class="fas fa-list me-2"></i>Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Card Preview</h5>
            </div>
            <div class="card-body">
                <div id="cardPreview" class="text-center">
                    <p class="text-muted">Fill in the card information and generate</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .id-card {
        width: 225px;
        height: 350px;
        margin: 0 auto 20px;
        position: relative;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        page-break-inside: avoid;
        border-radius: 8px;
        overflow: hidden;
    }
    .id-card-front, .id-card-back {
        width: 100%;
        height: 100%;
        position: relative;
        display: flex;
        flex-direction: column;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #cardPreview, #cardPreview * {
            visibility: visible;
        }
        #cardPreview {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .id-card {
            page-break-after: always;
            page-break-inside: avoid;
            margin: 0;
        }
        .no-print {
            display: none !important;
        }
        @page {
            size: 225px 350px;
            margin: 0;
        }
    }
</style>

<script>
    let currentCardData = null;
    let employeePhotoImage = null;
    let signatureImage = null;
    let qrCodeImage = null;
    const employees = @json($employees);
    const settings = @json($settings);

    // Default logos
    const headerLogo = '{{ asset("storage/logos/idcardLOGO.png") }}';
    const footerLogo = '{{ asset("storage/logos/logofooter-removebg-preview.png") }}';

    // Load employee data if selected
    @if(isset($employee) && $employee)
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('employeeSelect').value = '{{ $employee->id }}';
            document.getElementById('cardName').value = '{{ $employee->full_name }}';
            document.getElementById('cardDesignation').value = '{{ $employee->designation ? $employee->designation->name : '' }}';
            document.getElementById('cardDepartment').value = '{{ $employee->department ? $employee->department->name : '' }}';
            document.getElementById('cardIdNumber').value = '{{ $employee->employee_id }}';
            document.getElementById('cardBloodGroup').value = '{{ $employee->blood_group ?? '' }}';
            @if($employee->photo)
                employeePhotoImage = '{{ asset("storage/" . $employee->photo) }}';
            @endif
            @if($employee->authorised_signature)
                signatureImage = '{{ asset("storage/" . $employee->authorised_signature) }}';
            @endif
        });
    @endif

    // Auto-fill from employee selection
    document.getElementById('employeeSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            document.getElementById('cardName').value = selectedOption.getAttribute('data-name') || '';
            document.getElementById('cardDesignation').value = selectedOption.getAttribute('data-designation') || '';
            document.getElementById('cardDepartment').value = selectedOption.getAttribute('data-department') || '';
            document.getElementById('cardIdNumber').value = selectedOption.getAttribute('data-employee-id') || '';
            document.getElementById('cardBloodGroup').value = selectedOption.getAttribute('data-blood-group') || '';
            const photoUrl = selectedOption.getAttribute('data-photo');
            if (photoUrl) {
                employeePhotoImage = photoUrl;
            }
            const signatureUrl = selectedOption.getAttribute('data-signature');
            if (signatureUrl) {
                signatureImage = signatureUrl;
            }
        }
    });

    // Handle employee photo upload
    document.getElementById('employeePhoto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                employeePhotoImage = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle signature upload
    document.getElementById('signatureImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                signatureImage = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle QR code upload
    document.getElementById('qrCodeUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                qrCodeImage = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    function generateCard() {
        const form = document.getElementById('idCardForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const cardData = {
            name: document.getElementById('cardName').value,
            designation: document.getElementById('cardDesignation').value,
            role: document.getElementById('cardRole').value || '',
            department: document.getElementById('cardDepartment').value,
            idNumber: document.getElementById('cardIdNumber').value,
            bloodGroup: document.getElementById('cardBloodGroup').value,
            photo: employeePhotoImage,
            signature: signatureImage,
            qrCode: qrCodeImage,
            companyName: 'ACTIVE FORCE',
            companyTagline: settings.company_name || 'Active Securities & IT Solution',
            term1: document.getElementById('term1').value || 'This card is not transferable.',
            term2: document.getElementById('term2').value || 'This card is not valid unless signed. Please report the loss of your card immediately to the company.',
            term3: document.getElementById('term3').value || 'This card is the property of \'Active Securities & IT Solutions\' and must be returned upon request.',
            companyAddress: document.getElementById('cardAddress').value || settings.company_address || 'Monipuripara, Sangsad Avenue\nTejgoan-1215, Dhaka Bangladesh,\nHouse/Flat no. 5/4, Level 2',
            emergencyContact: document.getElementById('cardEmergency').value || settings.company_phone || '01844-223071'
        };

        currentCardData = cardData;
        renderCard(cardData);
    }

    function saveIdCard() {
        const form = document.getElementById('idCardForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Ensure card data is up to date
        generateCard();

        if (!currentCardData) {
            alert('Please generate card first');
            return;
        }

        // Show success message and redirect
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'ID Card saved successfully!',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            // Redirect to list page after save
            window.location.href = '{{ route("generator.id-card") }}';
        });
    }

    function renderCard(data) {
        // Use the exact design structure (front and back)
        const cardHtml = `
        <div style="
            width:330px;
            height:525px;
            border-radius:0px;
            overflow:hidden;
            font-family:'Arial',sans-serif;
            box-shadow:0 4px 25px rgba(0,0,0,0.25);
            margin:0 auto;
        ">
            <div style="
                background:#1E4B97;
                padding:25px 22px 0;
                height:350px;
                position:relative;
            ">
                <div style="
                    position:absolute; inset:0;
                    background:repeating-linear-gradient(
                        to right,
                        rgba(255,255,255,0.12) 0px,
                        rgba(255,255,255,0.12) 1px,
                        transparent 1px,
                        transparent 6px
                    );
                    opacity:.5;
                "></div>
                <div style="
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    z-index:10;
                    position:relative;
                ">
                    <img src="${headerLogo}" style="width:160px;display:block;">
                </div>
                <div style="
                    width:125px;height:125px;
                    border-radius:50%;
                    border:5px solid #DCE8FF;
                    padding:5px;
                    box-sizing:border-box;
                    margin:25px auto 0;
                    overflow:hidden;
                    z-index:10;
                    position:relative;
                ">
                    ${data.photo
                        ? `<img src="${data.photo}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                        : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;
                             font-size:11px;color:#555;background:#f0f0f0;border-radius:50%;">No Photo</div>`
                    }
                </div>
                <div style="
                    margin-top:25px;text-align:center;position:relative;z-index:10;
                ">
                    <span style="font-size:18px;font-weight:600;color:rgba(255, 255, 255, 0.799);">
                        ${data.name}
                    </span>
                </div>
                <div style="
                    text-align:center;color:#ffffff;margin-top:5px;
                    font-size:13px;z-index:10;position:relative;
                ">
                    ${data.designation}<br>${data.role || ''}
                </div>
                <div style="
                    position:absolute;
                    right:20px;
                    bottom:20px;
                    z-index:10;
                    display:flex;
                    flex-direction:column;
                    gap:2px;
                    align-items:flex-end;
                ">
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px; justify-content:flex-end;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px; justify-content:flex-end;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px; justify-content:flex-end;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px; justify-content:flex-end;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                </div>
                <div style="
                    position:absolute;left: 20px;
                    right:20px;
                    bottom:20px;
                    z-index:10;
                    display:flex;
                    flex-direction:column;
                    gap:2px;
                ">
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                    <div style="display:flex; gap:2px;">
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                        <div style="width:4px;height:4px;background:#DCE8FF;border-radius:50%;"></div>
                    </div>
                </div>
            </div>
            <div style="background:white;height:215px;padding:22px;position:relative;box-sizing:border-box;">
                <table style="width:100%;font-size:14px;">
                    <tr>
                        <td style="width:80px;font-weight:bold;">Dept :</td>
                        <td>${data.department}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">ID No :</td>
                        <td>${data.idNumber}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Blood :</td>
                        <td>${data.bloodGroup || ''}</td>
                    </tr>
                </table>
                <div style="
                position: absolute;
    right: -4px;
    bottom: 45px;
                ">
                    <img src="${footerLogo}" style="width:155px;display:block;">
                </div>
            </div>
        </div>
        <div style="
            width:330px;
            height:525px;
            border-radius:0px;
            overflow:hidden;
            font-family:'Arial',sans-serif;
            background:#ffffff;
            box-shadow:0 4px 25px rgba(0,0,0,0.25);
            margin:20px auto 0;
        ">
            <div style="
                background:#1E4B97;
                height:80px;
                padding-top:14px;
                position:relative;
            ">
                <div style="
                    position:absolute; inset:0;
                    background:repeating-linear-gradient(
                        to right,
                        rgba(255,255,255,0.12) 0px,
                        rgba(255,255,255,0.12) 1px,
                        transparent 1px,
                        transparent 6px
                    );
                    opacity:.55;
                "></div>
                <div style="position:relative;z-index:2;text-align:center;">
                    <img src="${headerLogo}" style="width:118px;margin: auto;">
                </div>
            </div>
            <div style="height:445px; padding:22px 22px 0; position:relative;">
                <div style="font-size:15px;font-weight:700;margin-bottom: 9px;margin-right: 100px;text-align:left;">
                    TERM & CONDITION
                </div>
                <div style="font-size:13px;line-height:1.38;color:#333;text-align:left;">
                    ${data.term1}<br>
                    ${data.term2}<br><br>
                    ${data.term3}<br><br>
                    <div style="margin-left:20px;text-align:left;">
                        ${data.companyAddress.replace(/\n/g, '<br>')}<br><br>
                    </div>
                    <span style="color:#D91E18;font-weight:700;text-align:left;">
                        EMERGENCY CONTACT:
                    </span>
                    <span style="font-weight:700;color:black;">${data.emergencyContact}</span>
                </div>
                <div style="
                    position:absolute;
                    left:22px;
                    bottom:58px;
                    text-align:center;
                ">
                    ${data.signature ? `<img src="${data.signature}" style="width:72px;height:32px;margin-bottom:8px;object-fit:contain;">` : ''}
                    <hr style="margin:8px 0;border:0;border-top:1px solid #ddd;">
                    <div style="font-size:12px;font-weight: bold;">Authorized Signature</div>
                </div>
                <div style="
                    position:absolute;
                    right:0;
                    bottom:0;
                    width:180px;
                    height:140px;
                    background:#1E4B97;
                    clip-path: polygon(0% 100%, 60% 35%, 100% 0%, 100% 100%);
                "></div>
                <div style="
                    position:absolute;
                    right:22px;
                    bottom:38px;
                    width:82px;
                    height:82px;
                    z-index:5;
                ">
                    ${data.qrCode 
                        ? `<img src="${data.qrCode}" style="width:72px;height:72px;display:block;margin:auto;object-fit:contain;">`
                        : `<img src="https://api.qrserver.com/v1/create-qr-code/?size=72x72&data=${encodeURIComponent(data.companyTagline + '\\n' + data.name + '\\n' + data.designation + '\\nID: ' + data.idNumber)}" style="width:72px;height:72px;display:block;margin:auto;">`
                    }
                </div>
            </div>
        </div>
        `;

        document.getElementById('cardPreview').innerHTML = cardHtml;
    }

</script>
@endsection

