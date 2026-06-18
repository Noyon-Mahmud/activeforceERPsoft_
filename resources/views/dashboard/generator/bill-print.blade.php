<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - {{ $bill->bill_no }}</title>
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
            border: 1px solid #333;
        }
        .header-table td {
            border: 1px solid #333;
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
            margin-bottom: 10px;
        }
        table td, table th {
            border: 1px solid #333;
            padding: 6px;
            vertical-align: top;
            font-size: 13px;
        }
        table thead th {
            text-align: center;
            font-weight: bold;
        }
        table tbody td {
            color: #000;
        }
        table tbody tr.total-row td {
            font-weight: bold;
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
            margin-bottom: -5px;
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
                    <td><b>Buyer Name:</b> <span style="font-weight: normal;">{{ $bill->customer_name }}</span></td>
                    <td><b>Date:</b> <span style="font-weight: normal;">{{ $bill->bill_date->format('d/m/Y') }}</span></td>
                </tr>
                <tr>
                    <td><b>Address:</b> <span style="font-weight: normal;">{{ $bill->customer_address ?? '' }}</span></td>
                    <td><b>Invoice No:</b> <span style="font-weight: normal;">{{ $bill->bill_no }}</span></td>
                </tr>
                <tr>
                    <td><b>Attention:</b> <span style="font-weight: normal;">{{ $bill->attention ?? '' }}</span></td>
                    <td><b>PO No:</b> <span style="font-weight: normal;">{{ $bill->po_no ?? '' }}</span></td>
                </tr>
                <tr>
                    <td><b>Item Name:</b> <span style="font-weight: normal;">{{ $bill->item_name ?? '' }}</span></td>
                    <td><b>PO Date:</b> <span style="font-weight: normal;">{{ $bill->po_date ? $bill->po_date->format('d/m/Y') : '' }}</span></td>
                </tr>
            </table>

            <br>
            <b>Sub:</b>
            @if(!empty($bill->subject))
                <span>Bill for</span> {{ $bill->subject }}
            @else
                Bill for Service
            @endif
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
                    @if(is_array($bill->items))
                        @foreach($bill->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{!! nl2br(e($item['description'] ?? 'N/A')) !!}</td>
                                <td class="text-center">{{ $item['quantity'] ?? '-' }}</td>
                                <td class="text-center">{{ number_format($item['rate'] ?? $item['unit_price'] ?? 0, 2, '.', ',') }}</td>
                                <td class="text-center">{{ number_format($item['amount'] ?? ($item['total'] ?? ($item['rate'] ?? $item['unit_price'] ?? 0)), 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                    @endif
                    @php
                        $subtotal = $bill->subtotal ?? 0;
                        if (!$subtotal && is_array($bill->items)) {
                            foreach ($bill->items as $item) {
                                if (isset($item['amount'])) {
                                    $subtotal += (float) $item['amount'];
                                } elseif (isset($item['total'])) {
                                    $subtotal += (float) $item['total'];
                                }
                            }
                        }
                        $vatAmount = $bill->vat ?? 0;
                        $taxAmount = $bill->tax ?? 0;
                        $vatPercent = $bill->vat_percent ?? null;
                        $taxPercent = $bill->tax_percent ?? null;
                        $discountPercent = $bill->discount_percent ?? null;
                        $discountAmount = $bill->discount_amount ?? 0;
                    @endphp
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Subtotal:</td>
                        <td class="text-center">{{ number_format($subtotal, 2, '.', ',') }}</td>
                    </tr>
                    @if($vatAmount > 0)
                        <tr class="total-row">
                            <td colspan="4" class="text-right">VAT{{ $vatPercent > 0 ? ' ('.rtrim(rtrim(number_format($vatPercent, 2, '.', ''), '0'), '.').'%)' : '' }}:</td>
                            <td class="text-center">{{ number_format($vatAmount, 2, '.', ',') }}</td>
                        </tr>
                    @endif
                    @if($taxAmount > 0)
                        <tr class="total-row">
                            <td colspan="4" class="text-right">Tax{{ $taxPercent > 0 ? ' ('.rtrim(rtrim(number_format($taxPercent, 2, '.', ''), '0'), '.').'%)' : '' }}:</td>
                            <td class="text-center">{{ number_format($taxAmount, 2, '.', ',') }}</td>
                        </tr>
                    @endif
                    @if($discountAmount > 0)
                        <tr class="total-row">
                            <td colspan="4" class="text-right">Discount{{ $discountPercent > 0 ? ' ('.rtrim(rtrim(number_format($discountPercent, 2, '.', ''), '0'), '.').'%)' : '' }}:</td>
                            <td class="text-center">-{{ number_format($discountAmount, 2, '.', ',') }}</td>
                        </tr>
                    @endif
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Total Amount:</td>
                        <td class="text-center">{{ number_format($bill->total_amount, 2, '.', ',') }}</td>
                    </tr>
                    @php
                        $advanceAmount = $bill->advance_amount ?? 0;
                        $dueAmount = $bill->due_amount ?? 0;
                    @endphp
                    @if($advanceAmount > 0)
                        <tr class="total-row">
                            <td colspan="4" class="text-right">Advance Amount:</td>
                            <td class="text-center">{{ number_format($advanceAmount, 2, '.', ',') }}</td>
                        </tr>
                    @endif
                    @if($dueAmount > 0)
                        <tr class="total-row">
                            <td colspan="4" class="text-right">Due Amount:</td>
                            <td class="text-center">{{ number_format($dueAmount, 2, '.', ',') }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <br>
            <b>IN WORD:</b> 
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
                $amount = (int)$bill->total_amount;
                $amountWords = numberToWords($amount);
            @endphp
            {{ ucwords(strtolower($amountWords)) }} Taka Only.
            <br><br>

            {{-- Terms & Conditions section --}}
            @if(!empty($bill->terms_conditions) && is_array($bill->terms_conditions) && count($bill->terms_conditions) > 0)
                <div class="terms-conditions-section" style="margin-top: 20px;">
                    <div style="font-weight: bold; margin-bottom: 10px; text-align: center;">TERMS & CONDITIONS:</div>
                    <table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
                        @foreach($bill->terms_conditions as $index => $term)
                            @if(!empty($term['title']) || !empty($term['details']))
                                <tr>
                                    <td style="border: 1px solid #000; padding: 8px; width: 10%; text-align: center; font-weight: 600;">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td style="border: 1px solid #000; padding: 8px; width: 25%; font-weight: 600;">
                                        {{ $term['title'] ?? '' }}
                                    </td>
                                    <td style="border: 1px solid #000; padding: 8px;">
                                        {{ $term['details'] ?? '' }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </table>
                </div>
                <br>
            @endif

            {{-- Attachment section --}}
            @if(!empty($bill->attachment))
                <div class="attachment-section">
                    <span>Attachment:</span>
                    @php
                        $attachments = array_filter(preg_split("/\r\n|\n|\r/", $bill->attachment));
                    @endphp
                    @if(count($attachments))
                        <ol>
                            @foreach($attachments as $att)
                                <li>{{ $att }}</li>
                            @endforeach
                        </ol>
                    @else
                        <div>{{ $bill->attachment }}</div>
                    @endif
                </div>
                <br>
            @endif

            <!-- Signature -->
            <div class="signature-section">
                <div>
                    Thanks & Regards for<br><br><br>
                    <span style="margin-top: 30px; display: block;"> <b>{{ $bill->thanks_regards_name ?? 'Md. Abdul Aziz' }}</b><br>
                    {{ $bill->thanks_regards_title ?? 'Accounts & Admin' }}</span>
                </div>
                <div>
                    <span style="
    margin: 50px;
">Authorized by</span><br><br><br>
                    <span style="margin-top: 30px; display: block;"><b style="
    margin: 17px;
">{{ $bill->authorized_by_name ?? 'Md. Mahadi Hasan' }}</b><br>
                    {{ $bill->authorized_by_title ?? 'Chief Executive Officer' }}</span>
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
                alert('Error: Could not find bill content.');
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
                filename: 'bill-{{ $bill->bill_no ?? "receipt" }}.pdf',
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

