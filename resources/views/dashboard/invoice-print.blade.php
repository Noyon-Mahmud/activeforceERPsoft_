<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ইনভয়েস - {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }
        
        .logo-section img {
            max-height: 100px;
            max-width: 250px;
            object-fit: contain;
            border: 2px solid #e9ecef;
            padding: 10px;
            background: #fff;
            border-radius: 5px;
        }
        
        .company-info {
            text-align: right;
            flex: 1;
        }
        
        .company-info h2 {
            color: #007bff;
            font-size: 26pt;
            margin-bottom: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .company-info p {
            font-size: 11pt;
            color: #495057;
            margin: 4px 0;
            line-height: 1.5;
        }
        
        .title {
            text-align: center;
            font-size: 22pt;
            font-weight: bold;
            color: #007bff;
            margin: 30px 0;
            padding: 20px;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
            border-radius: 8px;
            box-shadow: 0 3px 6px rgba(0,123,255,0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .invoice-info-left, .invoice-info-right {
            flex: 1;
        }
        
        .invoice-info h3 {
            color: #007bff;
            font-size: 16pt;
            margin-bottom: 15px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
        }
        
        .invoice-info p {
            margin: 8px 0;
            font-size: 11pt;
        }
        
        .invoice-info strong {
            color: #495057;
            display: inline-block;
            width: 120px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .items-table thead {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
        }
        
        .items-table th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
            font-size: 12pt;
            border: 1px solid #0056b3;
        }
        
        .items-table td {
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            font-size: 11pt;
        }
        
        .items-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .items-table tbody tr:hover {
            background: #e9ecef;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .totals {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        
        .totals-table {
            width: 400px;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .totals-table td {
            padding: 12px 20px;
            border: 1px solid #dee2e6;
            font-size: 11pt;
        }
        
        .totals-table td:first-child {
            font-weight: bold;
            background: #f8f9fa;
            width: 60%;
        }
        
        .totals-table td:last-child {
            text-align: right;
            font-weight: bold;
        }
        
        .totals-table .total-row {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
            font-size: 14pt;
            font-weight: bold;
        }
        
        .totals-table .total-row td {
            border: none;
            padding: 15px 20px;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 10pt;
        }
        
        .notes {
            margin-top: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            border-radius: 4px;
        }
        
        .notes h4 {
            color: #007bff;
            margin-bottom: 10px;
            font-size: 12pt;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 11pt;
            margin-top: 10px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-partial {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .container {
                max-width: 100%;
                padding: 10px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-section">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo">
                @endif
            </div>
            <div class="company-info">
                <h2>{{ $settings->company_name ?? $settings->system_name ?? 'Active Force HRM' }}</h2>
                @if($settings->company_address)
                    <p>{{ $settings->company_address }}</p>
                @endif
                @if($settings->company_phone)
                    <p>ফোন: {{ $settings->company_phone }}</p>
                @endif
                @if($settings->company_email)
                    <p>ইমেইল: {{ $settings->company_email }}</p>
                @endif
            </div>
        </div>
        
        <div class="title">ইনভয়েস</div>
        
        <div class="invoice-info">
            <div class="invoice-info-left">
                <h3>গ্রাহক তথ্য</h3>
                <p><strong>নাম:</strong> {{ $invoice->customer_name }}</p>
                @if($invoice->customer_phone)
                    <p><strong>ফোন:</strong> {{ $invoice->customer_phone }}</p>
                @endif
                @if($invoice->customer_email)
                    <p><strong>ইমেইল:</strong> {{ $invoice->customer_email }}</p>
                @endif
                @if($invoice->customer_address)
                    <p><strong>ঠিকানা:</strong> {{ $invoice->customer_address }}</p>
                @endif
            </div>
            <div class="invoice-info-right">
                <h3>ইনভয়েস তথ্য</h3>
                <p><strong>ইনভয়েস নম্বর:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>তারিখ:</strong> {{ $invoice->invoice_date->format('d/m/Y') }}</p>
                <p><strong>পেমেন্ট স্ট্যাটাস:</strong></p>
                @php
                    $statusClasses = [
                        'pending' => 'status-pending',
                        'partial' => 'status-partial',
                        'paid' => 'status-paid'
                    ];
                    $statusNames = [
                        'pending' => 'পেন্ডিং',
                        'partial' => 'আংশিক',
                        'paid' => 'পেইড'
                    ];
                @endphp
                <span class="status-badge {{ $statusClasses[$invoice->payment_status] ?? 'status-pending' }}">
                    {{ $statusNames[$invoice->payment_status] ?? $invoice->payment_status }}
                </span>
            </div>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>ক্রমিক</th>
                    <th>পণ্যের নাম</th>
                    <th>পরিমাণ</th>
                    <th class="text-right">ইউনিট মূল্য</th>
                    <th class="text-right">মোট</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }} {{ $item->product->unit }}</td>
                        <td class="text-right">৳{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">৳{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="totals">
            <table class="totals-table">
                <tr>
                    <td>সাবটোটাল:</td>
                    <td>৳{{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                @if($invoice->discount > 0)
                    <tr>
                        <td>ছাড়:</td>
                        <td>-৳{{ number_format($invoice->discount, 2) }}</td>
                    </tr>
                @endif
                @if($invoice->tax > 0)
                    <tr>
                        <td>ট্যাক্স:</td>
                        <td>+৳{{ number_format($invoice->tax, 2) }}</td>
                    </tr>
                @endif
                <tr class="total-row">
                    <td>মোট পরিমাণ:</td>
                    <td>৳{{ number_format($invoice->total, 2) }}</td>
                </tr>
            </table>
        </div>
        
        @if($invoice->notes)
            <div class="notes">
                <h4>নোট:</h4>
                <p>{{ $invoice->notes }}</p>
            </div>
        @endif
        
        <div class="footer">
            <p><strong>{{ $settings->company_name ?? $settings->system_name ?? 'Active Force HRM' }}</strong></p>
            <p>ধন্যবাদান্তে</p>
            <p style="margin-top: 20px; font-size: 9pt; color: #6c757d;">
                এই ইনভয়েসটি {{ $invoice->created_at->format('d/m/Y h:i A') }} তারিখে তৈরি করা হয়েছে
            </p>
        </div>
    </div>
</body>
</html>

