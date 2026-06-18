<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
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
            margin-bottom: 15px;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-section img {
            max-height: 50px;
            width: auto;
        }
        .company-info h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2933;
            margin: 0;
        }
        .company-info p {
            font-size: 9px;
            color: #6b7280;
            margin: 2px 0 0 0;
        }
        .slogan {
            font-size: 9px;
            color: #9ca3af;
            text-align: right;
            margin-top: 5px;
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
        .invoice-details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
            border: 1px solid #ddd;
        }
        .invoice-details-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        .invoice-details-table td:first-child {
            font-weight: 600;
            color: #4b5563;
            width: 25%;
            background: #f8f9fa;
        }
        .invoice-details-table td:last-child {
            color: #1f2933;
        }
        .subject-line {
            margin: 15px 0;
            font-size: 11px;
            font-weight: 600;
            color: #1f2933;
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
        .text-right {
            text-align: right;
        }
        .totals-section {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .totals-table {
            width: 350px;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px 15px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .totals-table td:first-child {
            font-weight: 600;
            background: #f8f9fa;
            width: 60%;
        }
        .totals-table td:last-child {
            text-align: right;
            font-weight: 600;
        }
        .totals-table .total-row {
            background: #f0f9ff;
            font-weight: 700;
            font-size: 13px;
            border-top: 2px solid #28a745;
        }
        .totals-table .total-row td {
            color: #1f2933;
        }
        .total-amount-section {
            margin-top: 15px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .total-amount-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 11px;
        }
        .total-amount-label {
            font-weight: 600;
            color: #4b5563;
        }
        .total-amount-value {
            font-weight: 700;
            color: #1f2933;
            font-size: 12px;
        }
        .total-in-word {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #1f2933;
        }
        .attachment-section {
            margin-top: 15px;
            font-size: 10px;
            color: #1f2933;
        }
        .authorization-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }
        .auth-left, .auth-right {
            flex: 1;
        }
        .auth-left {
            text-align: left;
        }
        .auth-right {
            text-align: right;
        }
        .auth-label {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .auth-name {
            font-size: 11px;
            font-weight: 600;
            color: #1f2933;
            margin-bottom: 3px;
        }
        .auth-designation {
            font-size: 9px;
            color: #6b7280;
        }
        .footer-info {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            font-size: 9px;
            color: #6b7280;
        }
        .footer-company {
            font-weight: 600;
            color: #1f2933;
            margin-bottom: 5px;
        }
        .footer-contact {
            margin: 3px 0;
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
            .invoice-info,
            table,
            .totals-table {
                background: transparent !important;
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


            <table class="invoice-details-table">
                <tr>
                    <td>Buyer Name:</td>
                    <td>{{ $invoice->customer_name ?? '-' }}</td>
                    <td>Date:</td>
                    <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Address:</td>
                    <td>{{ $invoice->customer_address ?? '-' }}</td>
                    <td>Invoice No:</td>
                    <td>{{ $invoice->invoice_number }}</td>
                </tr>
                <tr>
                    <td>Attention:</td>
                    <td>{{ $invoice->attention ?: '-' }}</td>
                    <td>PO No:</td>
                    <td>{{ $invoice->po_no ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Item Name:</td>
                    <td>{{ $invoice->item_name ?: '-' }}</td>
                    <td>PO Date:</td>
                    <td>{{ $invoice->po_date ? $invoice->po_date->format('d/m/Y') : '-' }}</td>
                </tr>
            </table>

            <div class="subject-line">
                Sub: Bill for {{ $invoice->items->first()->product->name ?? 'Product/Service' }}.
            </div>

            <div style="text-align: center; font-weight: 600; font-size: 11px; margin-bottom: 10px;">INVOICE/BILL</div>

            <table>
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $index => $item)
                        <tr>
                            <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                {{ $item->product->name ?? 'N/A' }}
                                @if($item->product && $item->product->productCategory)
                                    - {{ $item->product->productCategory->name }}
                                @endif
                            </td>
                            <td>{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-amount-section">
                <div class="total-amount-row">
                    <span class="total-amount-label">Total Amount:</span>
                    <span class="total-amount-value">{{ number_format($invoice->total, 2) }}</span>
                </div>
                <div class="total-in-word">
                    <strong>In Word:</strong> 
                    @php
                        $amount = (int)$invoice->total;
                        $words = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 
                                 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                        
                        function numberToWords($num) {
                            if ($num == 0) return 'Zero';
                            if ($num < 20) {
                                $words = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 
                                         'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                                return $words[$num];
                            }
                            if ($num < 100) {
                                $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                                return $tens[(int)($num/10)] . ($num%10 ? ' ' . numberToWords($num%10) : '');
                            }
                            if ($num < 1000) {
                                return numberToWords((int)($num/100)) . ' Hundred' . ($num%100 ? ' ' . numberToWords($num%100) : '');
                            }
                            if ($num < 100000) {
                                return numberToWords((int)($num/1000)) . ' Thousand' . ($num%1000 ? ' ' . numberToWords($num%1000) : '');
                            }
                            if ($num < 10000000) {
                                return numberToWords((int)($num/100000)) . ' Lakh' . ($num%100000 ? ' ' . numberToWords($num%100000) : '');
                            }
                            return numberToWords((int)($num/10000000)) . ' Crore' . ($num%10000000 ? ' ' . numberToWords($num%10000000) : '');
                        }
                        $amountWords = numberToWords($amount);
                        $paise = (int)(($invoice->total - $amount) * 100);
                        $paiseWords = $paise > 0 ? ' and ' . numberToWords($paise) . ' Paise' : '';
                    @endphp
                    {{ ucwords(strtolower($amountWords)) }}{{ $paiseWords }} Taka Only.
                </div>
            </div>

            @if($invoice->notes)
            <div class="attachment-section">
                <strong>Attachment:</strong><br>
                {{ $invoice->notes }}
            </div>
            @endif

            <div class="authorization-section">
                <div class="auth-left">
                    <div class="auth-label">Thanks & Regards for</div>
                    <div class="auth-name">{{ $invoice->creator->name ?? 'Admin' }}</div>
                    <div class="auth-designation">Accounts & Admin</div>
                </div>
                <div class="auth-right">
                    <div class="auth-label">Authorized by</div>
                    <div class="auth-name">{{ $settings->company_name ?? 'Management' }}</div>
                    <div class="auth-designation">Chief Executive Officer</div>
                </div>
            </div>

            <div class="footer-info">
                <div class="footer-company">{{ $settings->company_name ?? 'Active Securities & IT Solution' }}</div>
                @if($settings->company_address)
                <div class="footer-contact">Corporate Office: {{ $settings->company_address }}</div>
                @endif
                @if($settings->company_phone)
                <div class="footer-contact">Telephone: {{ $settings->company_phone }}</div>
                @endif
                @if($settings->company_email)
                <div class="footer-contact">Email: {{ $settings->company_email }}</div>
                @endif
                @if($settings->company_website)
                <div class="footer-contact">Website: {{ $settings->company_website }}</div>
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
                    filename: 'invoice-{{ $invoice->invoice_number }}.pdf',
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
                            const invoiceInfos = clonedDoc.querySelectorAll('.invoice-info');
                            invoiceInfos.forEach(el => {
                                el.style.background = 'transparent';
                                el.style.backgroundColor = 'transparent';
                            });
                            const tables = clonedDoc.querySelectorAll('table');
                            tables.forEach(el => {
                                el.style.background = 'transparent';
                                el.style.backgroundColor = 'transparent';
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
