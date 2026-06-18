<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile - {{ $employee->full_name }}</title>

    <!-- Bootstrap CSS for simple grid layout -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @page {
            size: A4;
            margin: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #1f2933;
            font-size: 11px;
            background: #fff;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .no-print {
            display: block;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 20px;
        }
        .action-btn {
            background: #4a4a4a;
            color: white;
            border: none;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .action-btn.print-btn { background: #2c5aa0; }
        .action-btn.print-btn:hover { background: #3a6bb8; }
        .action-btn.pdf-btn { background: #c0392b; }
        .action-btn.pdf-btn:hover { background: #e74c3c; }

        .page-container {
            width: 8.27in;
            min-height: 11.69in;
            position: relative;
            margin: 0 auto;
            padding: 1.4in 0.9in 1.6in 0.9in; /* extra bottom space for fixed footer */
            page-break-inside: avoid;
        }
        .content-wrapper {
                position: relative;
                z-index: 10;
                width: 100%;
                left: 65px;
                top: 56px;
            }
        .bg-pad {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }
        /* Simple header text */
        .header {
            margin-bottom: 10px;
        }
        .company-info h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .company-info p {
            font-size: 10px;
            color: #4b5563;
        }

        /* Card layout similar to your Bootstrap example */
        .profile-card {
                max-width: 900px;
                /* margin:10px auto 0 auto; */
                /* background:#ffffffee; */
                /* border-radius:10px; */
                padding: 20px 24px;
                /* box-shadow:0 4px 12px rgba(0,0,0,0.1); */
                /* border:1px solid rgba(148,163,184,0.4); */
            }

        .profile-img{
            width:150px;
            height:150px;
            border-radius:50%;
            object-fit:cover;
         
        }
        .left-name{
            font-size:16px;
            font-weight:700;
        }
        .left-id{
            font-size:11px;
            color:#6b7280;
        }
        .left-designation{
            font-size:12px;
            font-weight:600;
            color:#0d6efd;
        }
        .left-notes{
            font-size:11px;
            color:#6b7280;
        }
        .label{
            font-weight:600;
            color:#555;
            font-size:11px;
        }
        .value{
            color:#000;
            font-size:11px;
        }
        .status-active{
            color:#fff;
            background:#198754;
            padding:4px 12px;
            border-radius:20px;
            font-size:11px;
            display:inline-block;
        }
        .signature{
            margin-top: 18px;
            width: 180px;
            text-align: center;
            font-weight: 600;
            font-size: 10px;
            padding-top: 4px;
        }
        .signature img{
            max-width: 180px;
            max-height: 70px;
            object-fit: contain;
            display: block;
            margin: 0 auto 4px auto;
        }
        .signature-line-border{
            border-top: 1px dashed #999;
            margin-top: 4px;
            padding-top: 4px;
        }
        .footer {
            position: absolute;
            left: 0.9in;
            right: 0.9in;
            bottom: 0.6in;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 9px;
            color: #6b7280;
        }
        .signature-line {
            width: 180px;
        
            margin-top: 20px;
            text-align: center;
            padding-top: 4px;
        }
        .id-signature {
            margin-top: 10px;
            font-size: 9px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="action-buttons no-print">

        <button class="action-btn pdf-btn" onclick="downloadPDF(event)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Download PDF
        </button>
    </div>

    <div id="profilePage" class="page-container">
        @if($backgroundImageBase64)
            <img src="{{ $backgroundImageBase64 }}" alt="Background" class="bg-pad">
        @endif
        <div class="content-wrapper">
            <div class="header">
                <div class="company-info">
                    <!-- <h1>{{ $settings->company_name ?? 'Active Securities & IT Solution' }}</h1> -->
                    @if($settings->company_address)
                        <p>{{ $settings->company_address }}</p>
                    @endif
                    @if($settings->company_phone || $settings->company_email)
                        <p>
                            @if($settings->company_phone)
                                Phone: {{ $settings->company_phone }}
                            @endif
                            @if($settings->company_email)
                                {{ $settings->company_phone ? ' | ' : '' }}Email: {{ $settings->company_email }}
                            @endif
                        </p>
                    @endif
                </div>
            </div>

            <div class="profile-card">
                <div class="row">
                    <!-- Left Section -->
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            @if(!empty($employeePhotoBase64))
                                <img src="{{ $employeePhotoBase64 }}" class="profile-img" alt="Employee Photo">
                            @elseif($employee->photo)
                                <img src="{{ asset('storage/app/public/' . $employee->photo) }}" class="profile-img" alt="Employee Photo">
                            @else
                                <img src="https://via.placeholder.com/150x150.png?text=No+Photo" class="profile-img" alt="Employee Photo">
                            @endif
                        </div>
                        <h4 class="mb-0 left-name">{{ $employee->full_name }}</h4>
                        <p class="left-id mb-1">ID: {{ $employee->employee_id }}</p>
                        <p class="left-designation mb-1">{{ $employee->designation->name ?? 'N/A' }}</p>
                        <p class="left-notes mb-0">{{ $employee->notes ?? 'Marketer' }}</p>

                        <div class="signature mt-4">
                            @if(!empty($employeeSignatureBase64))
                                <img src="{{ $employeeSignatureBase64 }}" alt="Authorised Signature">
                            @elseif($employee->authorised_signature)
                                <img src="{{ asset('storage/app/public/' . $employee->authorised_signature) }}" alt="Authorised Signature">
                            @endif
                            <div class="signature-line-border">
                                Authorised Signature
                            </div>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="col-md-8">
                        <div class="row mb-2">
                            <div class="col-sm-4 label">Status</div>
                            <div class="col-sm-8">
                                <span class="status-active">{{ ucfirst($employee->status) }}</span>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Date of Birth</div>
                            <div class="col-sm-8 value">{{ $employee->date_of_birth ? $employee->date_of_birth->format('d M Y') : 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Gender</div>
                            <div class="col-sm-8 value">{{ $employee->gender ? ucfirst($employee->gender) : 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Blood Group</div>
                            <div class="col-sm-8 value">{{ $employee->blood_group ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Father's Name</div>
                            <div class="col-sm-8 value">{{ $employee->father_name ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">NID</div>
                            <div class="col-sm-8 value">{{ $employee->nid ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Email</div>
                            <div class="col-sm-8 value">{{ $employee->email }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Phone</div>
                            <div class="col-sm-8 value">{{ $employee->phone ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Joining Date</div>
                            <div class="col-sm-8 value">{{ $employee->joining_date ? $employee->joining_date->format('d M Y') : 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Salary</div>
                            <div class="col-sm-8 value">{{ $employee->salary ? number_format($employee->salary, 2) . ' BDT' : 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Local Address</div>
                            <div class="col-sm-8 value">{{ $employee->local_address ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Permanent Address</div>
                            <div class="col-sm-8 value">{{ $employee->permanent_address ?? 'N/A' }}</div>
                        </div>

                        <!-- Bank Account Details -->
                        <div class="mt-4 mb-2">
                             <h6 class="fw-bold text-primary border-bottom pb-1" style="font-size: 13px;">Bank Account Details</h6>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Holder Name</div>
                            <div class="col-sm-8 value">{{ $employee->account_holder_name ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Bank Name</div>
                            <div class="col-sm-8 value">{{ $employee->bank_name ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Account Number</div>
                            <div class="col-sm-8 value">{{ $employee->account_number ?? 'N/A' }}</div>
                        </div>

                        @if($employee->branch)
                        <div class="row mb-2">
                            <div class="col-sm-4 label">Branch</div>
                            <div class="col-sm-8 value">{{ $employee->branch }}</div>
                        </div>
                        @endif

                        @if($employee->routing_number)
                        <div class="row mb-2">
                            <div class="col-sm-4 label">Routing Number</div>
                            <div class="col-sm-8 value">{{ $employee->routing_number }}</div>
                        </div>
                        @endif

                        <!-- Mobile Banking Details -->
                        <div class="mt-4 mb-2">
                             <h6 class="fw-bold text-primary border-bottom pb-1" style="font-size: 13px;">Mobile Banking Details</h6>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Type</div>
                            <div class="col-sm-8 value">{{ $employee->mobile_banking_type ? ucfirst($employee->mobile_banking_type) : 'N/A' }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4 label">Number</div>
                            <div class="col-sm-8 value">{{ $employee->mobile_banking_number ?? 'N/A' }}</div>
                        </div>

                        <div class="mt-3" style="font-size:10px; color:#6b7280;">
                            Generated at: {{ $generatedAt->format('d M Y, h:i A') }}<br>
                            Generated by Active HRM System
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div></div>
            </div>
        </div>
    </div>

    <!-- html2pdf library (same CDN as accounts/employee list) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        let pdfLibraryReady = false;

        function checkPDFLibrary() {
            if (typeof html2pdf !== 'undefined') {
                pdfLibraryReady = true;
            } else {
                setTimeout(checkPDFLibrary, 100);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', checkPDFLibrary);
        } else {
            checkPDFLibrary();
        }

        function preloadImages(callback) {
            const images = document.querySelectorAll('#profilePage img, #profilePage');
            let loaded = 0;
            const total = images.length;
            if (total === 0) {
                callback();
                return;
            }
            images.forEach((img) => {
                if (img.tagName === 'IMG') {
                    if (img.complete) {
                        loaded++;
                        if (loaded === total) callback();
                    } else {
                        img.onload = img.onerror = () => {
                            loaded++;
                            if (loaded === total) callback();
                        };
                    }
                } else {
                    const bgImage = window.getComputedStyle(img).backgroundImage;
                    if (bgImage && bgImage !== 'none') {
                        const testImg = new Image();
                        const match = bgImage.match(/url\(['"]?(.+?)['"]?\)/);
                        if (match && match[1]) {
                            testImg.src = match[1];
                            if (testImg.complete) {
                                loaded++;
                                if (loaded === total) callback();
                            } else {
                                testImg.onload = testImg.onerror = () => {
                                    loaded++;
                                    if (loaded === total) callback();
                                };
                            }
                        } else {
                            loaded++;
                            if (loaded === total) callback();
                        }
                    } else {
                        loaded++;
                        if (loaded === total) callback();
                    }
                }
            });
        }

        function downloadPDF(event) {
            if (typeof html2pdf === 'undefined' || !pdfLibraryReady) {
                alert('PDF library is still loading. Please wait a moment and try again.');
                return;
            }

            const element = document.getElementById('profilePage');
            if (!element) {
                alert('Error: Could not find profile content.');
                return;
            }

            let pdfBtn = event && event.target ? event.target.closest('.pdf-btn') : document.querySelector('.pdf-btn');
            const originalText = pdfBtn ? pdfBtn.innerHTML : '';
            if (pdfBtn) {
                pdfBtn.innerHTML = 'Generating...';
                pdfBtn.disabled = true;
            }

            preloadImages(() => {
                const opt = {
                    margin: [0, 0, 0, 0],
                    filename: 'employee-profile-{{ $employee->employee_id }}.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { 
                        scale: 2,
                        useCORS: true,
                        backgroundColor: null,
                        allowTaint: true,
                        letterRendering: true,
                        onclone: function(clonedDoc) {
                            const clonedElement = clonedDoc.getElementById('profilePage');
                            if (clonedElement) {
                                clonedElement.style.width = '8.27in';
                                clonedElement.style.minHeight = '11.69in';
                                clonedElement.style.height = 'auto';
                                clonedElement.style.padding = '1.4in 0.9in 1.2in 0.9in';
                                const originalElement = document.getElementById('profilePage');
                                if (originalElement && originalElement.style.backgroundImage) {
                                    clonedElement.style.backgroundImage = originalElement.style.backgroundImage;
                                    clonedElement.style.backgroundSize = '8.27in 11.69in';
                                    clonedElement.style.backgroundPosition = 'top left';
                                    clonedElement.style.backgroundRepeat = 'no-repeat';
                                }
                            }
                        }
                    },
                    jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait', compress: true },
                    pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
                };

                html2pdf().set(opt).from(element).save().then(() => {
                    if (pdfBtn) {
                        pdfBtn.innerHTML = originalText;
                        pdfBtn.disabled = false;
                    }
                }).catch(() => {
                    if (pdfBtn) {
                        pdfBtn.innerHTML = originalText;
                        pdfBtn.disabled = false;
                    }
                    alert('Failed to generate PDF. Please try again.');
                });
            });
        }
    </script>
</body>
</html>

