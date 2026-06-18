<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visiting Card - {{ $visitingCard->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap');
        @page {
            size: 3.5in 4in;
            margin: 0;
        }
        * { 
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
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
            width: 3.5in;
            margin: 0 auto;
            padding: 20px;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .visiting-card {
            width: 3.5in;
            height: 2in;
            margin: 0 auto 20px;
            position: relative;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            page-break-inside: avoid;
            page-break-after: always;
        }
        .card-front {
            width: 100%;
            height: 100%;
            position: relative;
            border: 1px solid #ddd;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
        }
        .card-front-bg {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            background: #ffffff;
        }
        .card-front-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            background: #ffffff;
        }
        .card-front-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 15px 18px;
            z-index: 2;
        }
        .card-back {
            width: 100%;
            height: 100%;
            position: relative;
            border: 1px solid #ddd;
            overflow: hidden;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            color-adjust: exact;
        }
        .card-back-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            position: absolute;
            top: 0;
            left: 0;
        }
        .card-front-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 0;
            z-index: 2;
        }
        .card-name {
            position: absolute;
            top: 8px;
            left: 22px;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            text-align: left;
            line-height: 1.3;
            margin: 0;
        }
        .card-designation {
            position: absolute;
            top: 30px;
            left: 23px;
            font-size: 10px;
            color: #000;
            text-align: left;
            line-height: 1.3;
            margin: 0;
        }
        .card-phone {
            position: absolute;
            top: 144px;
            left: 35px;
            font-size: 8px;
            color: #000;
            text-align: left;
            line-height: 1.4;
            font-weight: normal;
            margin: 0;
        }
        .card-email {
            position: absolute;
            top: 156px;
            left: 37px;
            font-size: 8px;
            color: #000;
            text-align: left;
            line-height: 1.4;
            font-weight: normal;
            margin: 0;
        }
        .card-back-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        .card-back-logo img {
            max-width: 120px;
            max-height: 60px;
            filter: brightness(0) invert(1);
        }
        .card-back-phone-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }
        .card-back-phone-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-back-phone-icon i {
            color: #1a237e;
            font-size: 12px;
        }
        .card-back-phone {
            font-size: 11px;
            color: white;
            font-weight: 500;
        }
        .card-logo-container {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 5px;
        }
        .card-logo-container img {
            max-height: 35px;
            object-fit: contain;
        }
        .card-content-left {
            flex: 1;
            padding-right: 70px;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            .action-buttons {
                display: none !important;
            }
            body {
                background: white;
                margin: 0;
                padding: 0;
            }
            .page-container {
                padding: 0;
                margin: 0;
                width: 3.5in;
            }
            .visiting-card {
                page-break-after: always;
                page-break-inside: avoid;
                margin: 0;
                width: 3.5in;
                height: 2in;
            }
            .visiting-card:last-child {
                page-break-after: auto;
            }
            .card-back {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            .card-back-image {
                display: block !important;
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
            }
            .card-front-image {
                display: block !important;
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
            }
            .card-front-content {
                position: relative !important;
                z-index: 2 !important;
            }
            @page {
                size: 3.5in 2in;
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
        <button class="action-btn pdf-btn" onclick="downloadPDF()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Download PDF
        </button>
    </div>

    <div class="page-container">
        @php
            $phoneDisplay = '';
            if ($visitingCard->phone) {
                $phoneDisplay = $visitingCard->phone;
                if ($visitingCard->phone2) {
                    $phoneDisplay .= ', ' . $visitingCard->phone2;
                }
            } else if ($visitingCard->phone2) {
                $phoneDisplay = $visitingCard->phone2;
            }
            
            $companyName = $visitingCard->company_name ?? ($settings->company_name ?? 'Active Securities & IT Solution');
            $companyAddress = $visitingCard->company_address ?? ($settings->company_address ?? 'House# 5/4, Block# 1. Monipuripara, Sangsad Avenue, Tejgaon, Dhaka-1215');
            $companyPhone = $visitingCard->company_phone ?? ($settings->company_phone ?? '01844 223070');
            $companyWebsite = $visitingCard->company_website ?? ($settings->company_website ?? 'www.activesisbd.com');
            $website = $visitingCard->website ?? 'https://activesisbd.com/';
            
            $isCEO = str_contains(strtolower($visitingCard->designation ?? ''), 'ceo');
        @endphp

        <!-- Front Card -->
        <div class="visiting-card">
            <div class="card-front">
                <div class="card-front-bg"></div>
                <img src="{{ $frontPartImage }}" alt="Front Part" class="card-front-image">
                <div class="card-front-content">
                    <div class="card-name">{{ $visitingCard->name }}</div>
                    <div class="card-designation">{{ $visitingCard->designation }}</div>
                    @if(!empty($phoneDisplay))
                        <div class="card-phone">{{ $phoneDisplay }}</div>
                    @endif
                    @if($visitingCard->email)
                        <div class="card-email">{{ $visitingCard->email }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Back Card -->
        <div class="visiting-card">
            <div class="card-back">
                <img src="{{ $backPartImage }}" alt="Back Part" class="card-back-image">
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.querySelector('.page-container');
            const opt = {
                margin: [0.5, 0.5],
                filename: 'visiting-card-{{ $visitingCard->name }}-{{ $visitingCard->id }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>

