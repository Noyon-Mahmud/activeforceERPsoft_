<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $employee->full_name }}</title>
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
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .id-card {
            width: 330px;
            height: 525px;
            border-radius: 0px;
            overflow: hidden;
            font-family: 'Arial', sans-serif;
            box-shadow: 0 4px 25px rgba(0,0,0,0.25);
            margin: 0 auto 20px;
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
            }
            .id-card {
                page-break-after: always;
                page-break-inside: avoid;
                margin: 0;
            }
            .id-card:last-child {
                page-break-after: auto;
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
        <!-- Front Card -->
        <div class="id-card">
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
                    <img src="{{ $headerLogo }}" style="width:160px;display:block;">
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
                    @if($cardData['photo'])
                        <img src="{{ $cardData['photo'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;
                             font-size:11px;color:#555;background:#f0f0f0;border-radius:50%;">No Photo</div>
                    @endif
                </div>
                <div style="
                    margin-top:25px;text-align:center;position:relative;z-index:10;
                ">
                    <span style="font-size:18px;font-weight:600;color:rgba(255, 255, 255, 0.799);">
                        {{ $cardData['name'] }}
                    </span>
                </div>
                <div style="
                    text-align:center;color:#ffffff;margin-top:5px;
                    font-size:13px;z-index:10;position:relative;
                ">
                    {{ $cardData['designation'] }}<br>{{ $cardData['role'] }}
                </div>
                <!-- Decorative dots -->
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
                        <td>{{ $cardData['department'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">ID No :</td>
                        <td>{{ $cardData['idNumber'] }}</td>
                    </tr>
                    @if(isset($cardData['bloodGroup']) && $cardData['bloodGroup'] !== null && $cardData['bloodGroup'] !== '')
                    <tr>
                        <td style="font-weight:bold;">Blood :</td>
                        <td>{{ $cardData['bloodGroup'] }}</td>
                    </tr>
                    @endif
                </table>
                <div style="
                position: absolute;
    right: -4px;
    bottom: 45px;
                ">
                    <img src="{{ $footerLogo }}" style="width:155px;display:block;">
                </div>
            </div>
        </div>

        <!-- Back Card -->
        <div class="id-card">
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
                    <img src="{{ $headerLogo }}" style="width:118px;margin: auto;">
                </div>
            </div>
            <div style="height:445px; padding:22px 22px 0; position:relative;">
                <div style="font-size:15px;font-weight:700;margin-bottom: 9px;margin-right: 100px;text-align:left;">
                    TERM & CONDITION
                </div>
                <div style="font-size:13px;line-height:1.38;color:#333;text-align:left;">
                    {{ $cardData['term1'] }}<br>
                    {{ $cardData['term2'] }}<br><br>
                    {{ $cardData['term3'] }}<br><br>
                    <div style="margin-left:20px;text-align:left;">
                        {!! nl2br(e($cardData['companyAddress'])) !!}<br><br>
                    </div>
                    <span style="color:#D91E18;font-weight:700;text-align:left;">
                        EMERGENCY CONTACT:
                    </span>
                    <span style="font-weight:700;color:black;">{{ $cardData['emergencyContact'] }}</span>
                </div>
                <div style="
                    position:absolute;
                    left:22px;
                    bottom:58px;
                    text-align:center;
                ">
                    @if($cardData['signature'])
                        <img src="{{ $cardData['signature'] }}" style="width:72px;height:32px;margin-bottom:8px;object-fit:contain;">
                    @endif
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
                    @if($cardData['qrCode'])
                        <img src="{{ $cardData['qrCode'] }}" style="width:72px;height:72px;display:block;margin:auto;object-fit:contain;">
                    @else
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=72x72&data={{ urlencode($cardData['companyTagline'] . "\n" . $cardData['name'] . "\n" . $cardData['designation'] . "\nID: " . $cardData['idNumber']) }}" style="width:72px;height:72px;display:block;margin:auto;">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.querySelector('.page-container');
            const opt = {
                margin: [0.5, 0.5],
                filename: 'id-card-{{ $employee->full_name }}-{{ $employee->id }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>

