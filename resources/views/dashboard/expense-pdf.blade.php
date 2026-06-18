<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Receipt - {{ $expense->expense_no }}</title>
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
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            padding: 8px 0;
            margin-bottom: -5px;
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
        .no-print {
            display: block;
        }
        @media print {
            .action-buttons, .no-print {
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

    <div id="notebookPreview" class="page-container" @if(isset($backgroundImageBase64) && $backgroundImageBase64) style="background-image: url('{{ $backgroundImageBase64 }}');" @endif>
        <div class="content-wrapper">
            <!-- Header Table -->
            <table class="header-table">
                <tr>
                    <td><b>Vendor Name:</b> <span style="font-weight: normal;">{{ $expense->vendor ?? '-' }}</span></td>
                    <td><b>Date:</b> <span style="font-weight: normal;">{{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}</span></td>
                </tr>
                <tr>
                    <td><b>Category:</b> <span style="font-weight: normal;">{{ $expense->category }}</span></td>
                    <td><b>Expense No:</b> <span style="font-weight: normal;">{{ $expense->expense_no }}</span></td>
                </tr>
                <tr>
                    <td><b>Reference:</b> <span style="font-weight: normal;">{{ $expense->reference ?? '-' }}</span></td>
                    <td><b>Payment:</b> <span style="font-weight: normal;">{{ $expense->payment_method ?? '-' }}</span></td>
                </tr>
            </table>

            <br>
            <b>Sub:</b> <span>Expense Voucher for {{ $expense->title }}</span>
            <br><br>

            <div class="title">EXPENSE VOUCHER</div>

            <table>
                <thead>
                    <tr class="text-center bold">
                        <th width="10%">SL</th>
                        <th width="60%">Description</th>
                        <th width="10%">Qty</th>
                        <th width="20%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">01</td>
                        <td>
                            <b>{{ $expense->title }}</b><br>
                            <span style="font-size: 11px; color: #555;">{{ $expense->description }}</span>
                        </td>
                        <td class="text-center">1</td>
                        <td class="text-center">{{ number_format($expense->amount, 2) }}</td>
                    </tr>
                    <tr class="bold">
                        <td colspan="3" class="text-right">Total Amount:</td>
                        <td class="text-center">{{ number_format($expense->amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <br>
            <b>IN WORD:</b> 
            @php
                if (!function_exists('numberToWords')) {
                    function numberToWords($num) {
                        $ones = array(0 =>"ZERO",1 => "ONE",2 => "TWO",3 => "THREE",4 => "FOUR",5 => "FIVE",6 => "SIX",7 => "SEVEN",8 => "EIGHT",9 => "NINE",10 => "TEN",11 => "ELEVEN",12 => "TWELVE",13 => "THIRTEEN",14 => "FOURTEEN",15 => "FIFTEEN",16 => "SIXTEEN",17 => "SEVENTEEN",18 => "EIGHTEEN",19 => "NINETEEN");
                        $tens = array(0 => "ZERO",1 => "TEN",2 => "TWENTY",3 => "THIRTY",4 => "FORTY",5 => "FIFTY",6 => "SIXTY",7 => "SEVENTY",8 => "EIGHTY",9 => "NINETY");
                        
                        if ($num == 0) return "ZERO";
                        
                        $res = "";
                        if ($num >= 10000000) { $res .= numberToWords(floor($num / 10000000)) . " CRORE "; $num %= 10000000; }
                        if ($num >= 100000) { $res .= numberToWords(floor($num / 100000)) . " LAKH "; $num %= 100000; }
                        if ($num >= 1000) { $res .= numberToWords(floor($num / 1000)) . " THOUSAND "; $num %= 1000; }
                        if ($num >= 100) { $res .= numberToWords(floor($num / 100)) . " HUNDRED "; $num %= 100; }
                        
                        if ($num > 0) {
                            if ($num < 20) $res .= $ones[$num];
                            else { $res .= $tens[floor($num / 10)]; if ($num % 10 > 0) $res .= " " . $ones[$num % 10]; }
                        }
                        return $res;
                    }
                }
                $amountWords = numberToWords((int)$expense->amount);
            @endphp
            {{ $amountWords }} TAKA ONLY.
            <br><br>

            @if($expense->notes)
            <b>Notes:</b><br>
            <p>{{ $expense->notes }}</p>
            <br>
            @endif

            <!-- Signature -->
            <div class="signature-section">
                <div>
                    Prepared By<br><br><br>
                    <b>{{ auth()->user()->name }}</b>
                </div>
                <div>
                    Authorized by<br><br><br>
                    <b>{{ $settings->company_name ?? 'Active Force' }}</b>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF(event) {
            const element = document.getElementById('notebookPreview');
            const opt = {
                margin: 0,
                filename: 'expense-{{ $expense->expense_no }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
