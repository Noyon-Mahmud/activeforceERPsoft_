<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales List</title>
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
            font-size: 9px;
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
            padding: 1.2in 0.6in 1.0in 0.6in;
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
        .title-section {
            text-align: center;
            margin-bottom: 12px;
            margin-top: 0;
        }
        .title-section h1 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2933;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .meta-info {
            text-align: center;
            font-size: 8px;
            color: #4b5563;
            margin-bottom: 12px;
            padding: 6px 10px;
            background: #ffffff;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
        }
        .summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 12px;
            padding: 10px 8px;
            background: #ffffff;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .summary-item {
            text-align: center;
            flex: 1;
            padding: 0 6px;
        }
        .summary-item h6 {
            margin: 0 0 6px 0;
            font-size: 9px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .summary-item strong {
            font-size: 14px;
            font-weight: 700;
            display: block;
        }
        .text-success {
            color: #28a745;
        }
        .text-danger {
            color: #dc3545;
        }
        .text-primary {
            color: #007bff;
        }
        .text-warning {
            color: #ffc107;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8px;
            border: 1px solid #ddd;
        }
        table thead th {
            background: #f8f9fa;
            padding: 5px 6px;
            text-align: left;
            font-weight: 600;
            font-size: 8px;
            border-bottom: 2px solid #ddd;
            color: #333;
        }
        table tbody td {
            padding: 5px 6px;
            border-bottom: 1px solid #eee;
            font-size: 8px;
            color: #555;
            line-height: 1.3;
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: 500;
            display: inline-block;
        }
        .badge-success {
            background: #28a745;
            color: white;
        }
        .badge-danger {
            background: #dc3545;
            color: white;
        }
        .badge-warning {
            background: #ffc107;
            color: #000;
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
                padding: 1.2in 0.6in 1.0in 0.6in;
                page-break-after: avoid;
                page-break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .summary {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            table {
                background: transparent !important;
            }
            .meta-info {
                background: #ffffff !important;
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
                <h1>Sales List</h1>
            </div>

            <div class="meta-info">
                <strong>Generated:</strong> {{ $generatedAt->format('d/m/Y H:i') }}
                @if(isset($filters['type']) && $filters['type'] !== 'filtered')
                    | <strong>Type:</strong> {{ ucfirst($filters['type']) }}
                @endif
                @if(isset($filters['start_date']) && $filters['start_date'])
                    | <strong>From:</strong> {{ $filters['start_date'] }}
                @endif
                @if(isset($filters['end_date']) && $filters['end_date'])
                    | <strong>To:</strong> {{ $filters['end_date'] }}
                @endif
                @if(isset($filters['search']) && $filters['search'])
                    | <strong>Search:</strong> {{ $filters['search'] }}
                @endif
                @if(isset($filters['payment_status']) && $filters['payment_status'] !== 'all')
                    | <strong>Payment:</strong> {{ ucfirst($filters['payment_status']) }}
                @endif
                @if(isset($settings->company_name) && $settings->company_name)
                    | <strong>Company:</strong> {{ $settings->company_name }}
                @endif
            </div>

            <div class="summary">
                <div class="summary-item">
                    <h6>Total Sales</h6>
                    <strong class="text-success">৳{{ number_format($totalAmount, 2) }}</strong>
                </div>
                <div class="summary-item">
                    <h6>Total Invoices</h6>
                    <strong class="text-primary">{{ $totalInvoices }}</strong>
                </div>
                <div class="summary-item">
                    <h6>Paid</h6>
                    <strong class="text-success">{{ $paidInvoices }}</strong>
                </div>
                <div class="summary-item">
                    <h6>Pending</h6>
                    <strong class="text-danger">{{ $pendingInvoices }}</strong>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment Status</th>
                        <th>Payment Method</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>
                                <strong style="font-size: 8px;">{{ $invoice->customer_name }}</strong>
                                @if($invoice->customer_phone)
                                    <br><small style="font-size: 7px;">{{ $invoice->customer_phone }}</small>
                                @endif
                            </td>
                            <td>{{ $invoice->items->count() }} items</td>
                            <td class="text-success"><strong>৳{{ number_format($invoice->total, 2) }}</strong></td>
                            <td>
                                @if($invoice->payment_status == 'paid')
                                    <span class="badge badge-success">Paid</span>
                                @elseif($invoice->payment_status == 'partial')
                                    <span class="badge badge-warning">Partial</span>
                                @else
                                    <span class="badge badge-danger">Pending</span>
                                @endif
                            </td>
                            <td>{{ $invoice->payment_method ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding: 15px; font-size: 8px;">No sales records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
                    filename: 'sales-list.pdf',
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
                            const summaries = clonedDoc.querySelectorAll('.summary');
                            summaries.forEach(el => {
                                el.style.background = '#ffffff';
                                el.style.backgroundColor = '#ffffff';
                            });
                            const tables = clonedDoc.querySelectorAll('table');
                            tables.forEach(el => {
                                el.style.background = '#ffffff';
                                el.style.backgroundColor = '#ffffff';
                            });
                            const metaInfos = clonedDoc.querySelectorAll('.meta-info');
                            metaInfos.forEach(el => {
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

