<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Payment - {{ $payment->employee->employee_id ?? 'N/A' }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap');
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
            font-family: 'Noto Sans Bengali', DejaVu Sans, Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #1f2933;
            font-size: 11px;
            background: #fff;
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
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .action-btn:hover {
            background: #6a6a6a;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .action-btn:active {
            transform: translateY(0);
        }
        .action-btn.print-btn {
            background: #2c5aa0;
        }
        .action-btn.print-btn:hover {
            background: #3a6bb8;
        }
        .action-btn.pdf-btn {
            background: #c0392b;
        }
        .action-btn.pdf-btn:hover {
            background: #e74c3c;
        }
        .page-container {
            width: 8.27in;
            min-height: 11.69in;
            position: relative;
            margin: 0 auto;
            padding: 1.3in 0.7in 1.1in 0.7in;
            page-break-inside: avoid;
            background-size: 8.27in 11.69in !important;
            background-position: top left !important;
            background-repeat: no-repeat !important;
        }
        .content-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-section img {
            max-height: 60px;
            width: auto;
        }
        .company-info h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2933;
            margin: 0;
        }
        .company-info p {
            font-size: 10px;
            color: #6b7280;
            margin: 2px 0 0 0;
        }
        .module-name {
            font-size: 9px;
            color: #9ca3af;
            text-align: right;
        }
        .title-section {
            text-align: center;
            margin-bottom: 25px;
            margin-top: 10px;
        }
        .title-section h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1f2933;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .employee-info {
            margin-bottom: 20px;
            padding: 15px;
        
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dotted #ddd;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #4b5563;
            width: 40%;
        }
        .info-value {
            font-weight: 400;
            color: #1f2933;
            width: 60%;
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
            border: 1px solid #ddd;
     
        }
        table thead th {
            background: #f8f9fa;
            padding: 10px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            border-bottom: 2px solid #ddd;
            color: #333;
        }
        table tbody td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
            color: #555;
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }
        table tbody tr.net-salary {
            background: #f0f9ff;
            font-weight: 700;
        }
        table tbody tr.net-salary td {
            font-size: 14px;
            color: #1f2933;
            border-top: 2px solid #28a745;
        }
        .text-right {
            text-align: right;
        }
        .footer-info {
            text-align: right;
            font-size: 9px;
            color: #6b7280;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }
        .no-print {
            display: block;
        }
        @media print {
            .action-buttons,
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }
            .page-container {
                margin: 0;
                padding: 1.3in 0.7in 1.1in 0.7in;
                page-break-after: avoid;
                page-break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .employee-info,
            table {
             
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page {
                size: A4;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="action-buttons no-print">
        <button class="action-btn print-btn" onclick="printNotebook()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <path d="M6 14h12v8H6z"></path>
            </svg>
            Print
        </button>
        <button class="action-btn pdf-btn" onclick="downloadPDF(event)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Download PDF
        </button>
    </div>

    <div id="notebookPreview" class="page-container" @if(isset($backgroundImageBase64) && $backgroundImageBase64) style="background-image: url('{{ $backgroundImageBase64 }}'); background-size: 8.27in 11.69in; background-position: top left; background-repeat: no-repeat;" @endif>
        <div class="content-wrapper">


            <div class="title-section">
                <h1>Salary Payment</h1>
            </div>

            <div class="employee-info">
                <div class="info-row">
                    <div class="info-label">Employee:</div>
                    <div class="info-value">{{ $payment->employee->first_name ?? '' }} {{ $payment->employee->last_name ?? '' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Employee ID:</div>
                    <div class="info-value">{{ $payment->employee->employee_id ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Department:</div>
                    <div class="info-value">{{ $payment->employee->department->name ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Designation:</div>
                    <div class="info-value">{{ $payment->employee->designation->name ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Pay Period:</div>
                    <div class="info-value">
                        @if($payment->start_date && $payment->end_date)
                            {{ $payment->start_date->format('d/m/Y') }} - {{ $payment->end_date->format('d/m/Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($payment->payment_month . '-01')->format('F Y') }}
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Payment Date:</div>
                    <div class="info-value">{{ $payment->payment_date ? $payment->payment_date->format('d/m/Y') : '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">{{ ucfirst($payment->payment_status) }}</div>
                </div>
                @if($payment->employee->bank_name || $payment->employee->account_number)
                <div class="info-row">
                    <div class="info-label">Bank Name:</div>
                    <div class="info-value">{{ $payment->employee->bank_name ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Account No:</div>
                    <div class="info-value">{{ $payment->employee->account_number ?? '-' }}</div>
                </div>
                @if($payment->employee->branch)
                <div class="info-row">
                    <div class="info-label">Branch:</div>
                    <div class="info-value">{{ $payment->employee->branch }}</div>
                </div>
                @endif
                @if($payment->employee->routing_number)
                <div class="info-row">
                    <div class="info-label">Routing No:</div>
                    <div class="info-value">{{ $payment->employee->routing_number }}</div>
                </div>
                @endif
                @endif
                @if($payment->employee->mobile_banking_type && $payment->employee->mobile_banking_number)
                <div class="info-row">
                    <div class="info-label">Mobile Banking:</div>
                    <div class="info-value">{{ ucfirst($payment->employee->mobile_banking_type) }} ({{ $payment->employee->mobile_banking_number }})</div>
                </div>
                @endif
                @if($payment->payment_method)
                <div class="info-row">
                    <div class="info-label">Method:</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</div>
                </div>
                @endif
                @if($payment->transaction_id)
                <div class="info-row">
                    <div class="info-label">Transaction:</div>
                    <div class="info-value">{{ $payment->transaction_id }}</div>
                </div>
                @endif
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-right">Amount (৳)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="text-right">৳{{ number_format($payment->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Allowances</td>
                        <td class="text-right">৳{{ number_format($payment->allowances, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Bonuses</td>
                        <td class="text-right">৳{{ number_format($payment->bonuses, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Overtime</td>
                        <td class="text-right">৳{{ number_format($payment->overtime_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Deductions</td>
                        <td class="text-right">-৳{{ number_format($payment->deductions, 2) }}</td>
                    </tr>
                    <tr class="net-salary">
                        <td><strong>Net Salary</strong></td>
                        <td class="text-right"><strong>৳{{ number_format($payment->net_salary, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-info">
                Generated: {{ now()->format('d/m/Y') }} | Slip #{{ $payment->id }}
                @if($payment->processedBy)
                    | Processed by: {{ $payment->processedBy->name }}
                @endif
            </div>
        </div>
    </div>

    <!-- Include html2pdf library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        let pdfLibraryReady = false;
        
        function checkPDFLibrary() {
            if (typeof html2pdf !== 'undefined') {
                pdfLibraryReady = true;
                console.log('PDF library loaded successfully');
            } else {
                setTimeout(checkPDFLibrary, 100);
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', checkPDFLibrary);
        } else {
            checkPDFLibrary();
        }

        function printNotebook() {
            window.print();
        }

        function preloadImages(callback) {
            const images = document.querySelectorAll('#notebookPreview img, #notebookPreview');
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
                        img.onload = () => {
                            loaded++;
                            if (loaded === total) callback();
                        };
                        img.onerror = () => {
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
                                testImg.onload = () => {
                                    loaded++;
                                    if (loaded === total) callback();
                                };
                                testImg.onerror = () => {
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

            const element = document.getElementById('notebookPreview');
            if (!element) {
                alert('Error: Could not find notebook content.');
                return;
            }

            let pdfBtn;
            if (event && event.target) {
                pdfBtn = event.target.closest('.pdf-btn');
            } else {
                pdfBtn = document.querySelector('.pdf-btn');
            }
            
            const originalText = pdfBtn ? pdfBtn.innerHTML : '';
            if (pdfBtn) {
                pdfBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg> Generating...';
                pdfBtn.disabled = true;
            }

            preloadImages(() => {
                const opt = {
                    margin: [0, 0, 0, 0],
                    filename: 'salary-slip-{{ $payment->id }}.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { 
                        scale: 2,
                        useCORS: true,
                        logging: false,
                        backgroundColor: null,
                        allowTaint: true,
                        letterRendering: true,
                        onclone: function(clonedDoc) {
                            const clonedElement = clonedDoc.getElementById('notebookPreview');
                            if (clonedElement) {
                                clonedElement.style.width = '8.27in';
                                clonedElement.style.minHeight = '11.69in';
                                clonedElement.style.height = 'auto';
                                clonedElement.style.padding = '1.3in 0.7in 1.1in 0.7in';
                                const originalElement = document.getElementById('notebookPreview');
                                if (originalElement && originalElement.style.backgroundImage) {
                                    clonedElement.style.backgroundImage = originalElement.style.backgroundImage;
                                    clonedElement.style.backgroundSize = '8.27in 11.69in';
                                    clonedElement.style.backgroundPosition = 'top left';
                                    clonedElement.style.backgroundRepeat = 'no-repeat';
                                }
                            }
                            const employeeInfos = clonedDoc.querySelectorAll('.employee-info');
                            employeeInfos.forEach(el => {
                                el.style.background = '#ffffff';
                                el.style.backgroundColor = '#ffffff';
                            });
                            const tables = clonedDoc.querySelectorAll('table');
                            tables.forEach(el => {
                                el.style.background = '#ffffff';
                                el.style.backgroundColor = '#ffffff';
                            });
                        }
                    },
                    jsPDF: { 
                        unit: 'in', 
                        format: 'a4', 
                        orientation: 'portrait',
                        compress: true
                    },
                    pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
                };

                html2pdf().set(opt).from(element).save().then(() => {
                    if (pdfBtn) {
                        pdfBtn.innerHTML = originalText;
                        pdfBtn.disabled = false;
                    }
                }).catch((error) => {
                    console.error('PDF generation error:', error);
                    alert('Error generating PDF. Please check console for details.');
                    if (pdfBtn) {
                        pdfBtn.innerHTML = originalText;
                        pdfBtn.disabled = false;
                    }
                });
            });
        }
    </script>
</body>
</html>
