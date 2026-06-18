<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoiceGenerator->invoice_no }}</title>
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
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #000;
            font-size: 13px;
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .action-btn:hover {
            background: #6a6a6a;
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
            padding: 1.5in 0.6in 1.0in 0.6in;
            page-break-inside: avoid;
            background-size: 8.27in 11.69in !important;
            background-position: top left !important;
            background-repeat: no-repeat !important;
        }
        .content-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1px solid #000;
        }
        .header-table td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
            font-size: 13px;
            font-weight: bold;
        }
        .header-table td b {
            font-weight: bold;
        }
        .invoice-details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 8px;
            border: 1px solid #ddd;
        }
        .invoice-details-table td {
            padding: 5px 6px;
            border: 1px solid #eee;
            color: #1f2933;
        }
        .invoice-details-table td:first-child {
            font-weight: 600;
            width: 20%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
            border: 2px solid #000;
        }
        table thead th {
            padding: 10px 12px;
            text-align: center;
            font-weight: 700;
            font-size: 12px;
            border: 1px solid #000;
            background-color: #f5f5f5;
            color: #000;
        }
        table tbody td {
            padding: 10px 12px;
            border: 1px solid #000;
            font-size: 11px;
            color: #000;
            line-height: 1.4;
            font-weight: 600;
        }
        table tbody tr.total-row td {
            font-weight: 700;
            background-color: #f9f9f9;
            font-size: 12px;
        }
        .text-right {
            text-align: right;
        }
        .total-amount-section {
            margin-top: 15px;
            text-align: right;
        }
        .total-amount-row {
            font-size: 10px;
            font-weight: 700;
            padding: 8px 0;
        }
        .total-amount-label {
            margin-right: 15px;
        }
        .total-amount-value {
            font-size: 12px;
            color: #28a745;
        }
        .total-in-word {
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
        }
        .subject-line {
            font-size: 13px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            padding: 8px 0;
            margin-bottom: 10px;
        }
        .attachment-section {
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
        }
        .attachment-section ol {
            margin: 5px 0;
            padding-left: 20px;
        }
        .signature-section {
            margin-top: 40px;
            font-size: 13px;
        }
        .signature-section > div {
            width: 45%;
            display: inline-block;
            vertical-align: top;
        }
        .signature-section > div:last-child {
            text-align: right;
        }
        .signature-section b {
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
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
                padding: 1.5in 0.6in 1.0in 0.6in;
                page-break-after: avoid;
                page-break-inside: avoid;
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
        <button class="action-btn print-btn" onclick="window.print()">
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
            <!-- Header Table -->
            <table class="header-table">
                <tr>
                    <td><b>Buyer Name:{{ $invoiceGenerator->bill_to_name ?? '' }}</b></td>
                    <td><b>Date:{{ $invoiceGenerator->invoice_date->format('d/m/Y') }}</b></td>
                </tr>
                <tr>
                    <td><b>Address:{{ $invoiceGenerator->bill_to_address ?? '' }}</b></td>
                    <td><b>Invoice No:{{ $invoiceGenerator->invoice_no }}</b></td>
                </tr>
                <tr>
                    <td><b>Attention:{{ $invoiceGenerator->attention ?? '' }}</b></td>
                    <td><b>PO No:{{ $invoiceGenerator->po_no ?? '' }}</b></td>
                </tr>
                <tr>
                    <td><b>Item Name:{{ $invoiceGenerator->item_name ?? '' }}</b></td>
                    <td><b>PO Date:{{ $invoiceGenerator->po_date ? $invoiceGenerator->po_date->format('d/m/Y') : '' }}</b></td>
                </tr>
            </table>

            <br>
            <b>Sub:</b> Bill for {{ $invoiceGenerator->bill_to_name ?? 'Service' }}.
            <br><br>

            <div class="title">INVOICE / BILL</div>

            <table>
                <thead>
                    <tr class="text-center bold">
                        <th>SL</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @if(is_array($invoiceGenerator->items))
                        @foreach($invoiceGenerator->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{!! nl2br(e($item['description'] ?? 'N/A')) !!}</td>
                                <td class="text-center">{{ $item['quantity'] ?? '-' }}</td>
                                <td class="text-center">{{ number_format($item['unit_price'] ?? 0, 2, '.', ',') }}</td>
                                <td class="text-right">{{ number_format($item['total'] ?? ($item['unit_price'] ?? 0), 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                    @endif
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Total Amount:</td>
                        <td class="text-right">{{ number_format($invoiceGenerator->total_amount, 2, '.', ',') }}</td>
                    </tr>
                </tbody>
            </table>

            <br>
            <b>In Word:</b> 
            @php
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
                $amount = (int)$invoiceGenerator->total_amount;
                $amountWords = numberToWords($amount);
            @endphp
            {{ ucwords(strtolower($amountWords)) }} Taka Only.
            <br><br>

            @if($invoiceGenerator->attachment)
            <b>Attachment:</b>
            <ol>
                @foreach(explode("\n", $invoiceGenerator->attachment) as $line)
                    @if(trim($line))
                        <li>{{ trim($line) }}</li>
                    @endif
                @endforeach
            </ol>
            @endif

            <!-- Signature -->
            <div class="signature-section">
                <div>
                    Thanks & Regards for<br><br>
                    <b>{{ $invoiceGenerator->thanks_regards_name ?? 'Md. Abdul Aziz' }}</b><br>
                    {{ $invoiceGenerator->thanks_regards_title ?? 'Accounts & Admin' }}
                </div>
                <div>
                    Authorized by<br><br>
                    <b>{{ $invoiceGenerator->authorized_by_name ?? 'Md. Mahadi Hasan' }}</b><br>
                    {{ $invoiceGenerator->authorized_by_title ?? 'Chief Executive Officer' }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF(event) {
            if (typeof html2pdf === 'undefined') {
                alert('PDF library is still loading. Please wait a moment and try again.');
                return;
            }

            const element = document.getElementById('notebookPreview');
            if (!element) {
                alert('Error: Could not find invoice content.');
                return;
            }

            let pdfBtn = event.target.closest('.pdf-btn') || document.querySelector('.pdf-btn');
            const originalText = pdfBtn ? pdfBtn.innerHTML : '';
            if (pdfBtn) {
                pdfBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg> Generating...';
                pdfBtn.disabled = true;
            }

            const opt = {
                margin: [0, 0, 0, 0],
                filename: 'invoice-{{ $invoiceGenerator->invoice_no ?? "receipt" }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    backgroundColor: null,
                    allowTaint: true,
                    letterRendering: true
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
        }
    </script>
</body>
</html>

