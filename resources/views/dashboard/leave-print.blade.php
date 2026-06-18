<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ছুটি আবেদন - #{{ $application->id }}</title>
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
        
        .application-details {
            margin: 30px 0;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 12px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        
        .detail-label {
            width: 280px;
            font-weight: bold;
            color: #495057;
            font-size: 12pt;
        }
        
        .label-bilingual {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .label-bengali {
            font-size: 12pt;
            color: #495057;
        }
        
        .label-english {
            font-size: 10pt;
            color: #6c757d;
            font-style: italic;
        }
        
        .detail-value {
            flex: 1;
            color: #212529;
            font-size: 12pt;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 11pt;
        }
        
        .status-pending {
            background: #ffc107;
            color: #000;
        }
        
        .status-approved {
            background: #28a745;
            color: #fff;
        }
        
        .status-rejected {
            background: #dc3545;
            color: #fff;
        }
        
        .reason-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 5px solid #007bff;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .reason-box h4 {
            color: #007bff;
            margin-bottom: 15px;
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .reason-box p {
            color: #212529;
            line-height: 1.8;
            font-size: 12pt;
            text-align: justify;
        }
        
        .signature-section {
            margin-top: 80px;
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 3px solid #007bff;
            padding-top: 15px;
            margin-top: 60px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        
        .signature-box p {
            font-weight: bold;
            margin-top: 10px;
            font-size: 12pt;
            color: #212529;
        }
        
        .signature-box p:first-child {
            color: #007bff;
            font-size: 11pt;
            margin-bottom: 40px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            font-size: 10pt;
            color: #6c757d;
        }
        
        .application-details {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .container {
                padding: 15px;
            }
            
            .no-print {
                display: none;
            }
            
            .header {
                box-shadow: none;
                page-break-inside: avoid;
            }
            
            .signature-section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Logo -->
        <div class="header">
            <div class="logo-section">
                @if(isset($logoBase64) && $logoBase64)
                    <img src="{{ $logoBase64 }}" alt="{{ $settings->company_name ?? $settings->system_name ?? 'Company Logo' }}" style="display: block;">
                @else
                    <div style="min-width: 200px; min-height: 80px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px; padding: 10px; background: #f8f9fa;">
                        <span style="color: #6c757d; font-size: 10pt;">{{ $settings->company_name ?? 'Company Logo' }}</span>
                    </div>
                @endif
            </div>
            <div class="company-info">
                <h2>{{ $settings->company_name ?? $settings->system_name ?? 'Active Force HRM' }}</h2>
                @if($settings->company_address)
                    <p>{{ $settings->company_address }}</p>
                @endif
                @if($settings->company_phone)
                    <p>ফোন / Phone: {{ $settings->company_phone }}</p>
                @endif
                @if($settings->company_email)
                    <p>ইমেইল / Email: {{ $settings->company_email }}</p>
                @endif
            </div>
        </div>
        
        <!-- Title -->
        <div class="title">
            LEAVE APPLICATION FORM / ছুটি আবেদন ফরম
        </div>
        
        <!-- Application Details -->
        <div class="application-details">
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">আবেদন নম্বর:</span>
                        <span class="label-english">Application No:</span>
                    </div>
                </div>
                <div class="detail-value">#{{ $application->id }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">কর্মচারীর নাম:</span>
                        <span class="label-english">Employee Name:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->employee->full_name }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">কর্মচারী ID:</span>
                        <span class="label-english">Employee ID:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->employee->employee_id }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">বিভাগ:</span>
                        <span class="label-english">Department:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->employee->department->name ?? 'N/A' }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">পদবী:</span>
                        <span class="label-english">Designation:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->employee->designation->name ?? 'N/A' }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">ছুটির ধরন:</span>
                        <span class="label-english">Leave Type:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->leaveType->name }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">শুরুর তারিখ:</span>
                        <span class="label-english">Start Date:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->start_date->format('d/m/Y') }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">শেষ তারিখ:</span>
                        <span class="label-english">End Date:</span>
                    </div>
                </div>
                <div class="detail-value">{{ $application->end_date->format('d/m/Y') }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">মোট দিন:</span>
                        <span class="label-english">Total Days:</span>
                    </div>
                </div>
                <div class="detail-value"><strong>{{ $application->total_days }} দিন / Days</strong></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">
                    <div class="label-bilingual">
                        <span class="label-bengali">স্ট্যাটাস:</span>
                        <span class="label-english">Status:</span>
                    </div>
                </div>
                <div class="detail-value">
                    <span class="status-badge status-{{ $application->status }}">
                        @if($application->status === 'pending')
                            বিচারাধীন / Pending
                        @elseif($application->status === 'approved')
                            অনুমোদিত / Approved
                        @elseif($application->status === 'rejected')
                            প্রত্যাখ্যাত / Rejected
                        @else
                            {{ $application->status }}
                        @endif
                    </span>
                </div>
            </div>
            
            @if($application->approved_by)
                <div class="detail-row">
                    <div class="detail-label">
                        <div class="label-bilingual">
                            <span class="label-bengali">অনুমোদনকারী:</span>
                            <span class="label-english">Approved By:</span>
                        </div>
                    </div>
                    <div class="detail-value">{{ $application->approver->name ?? 'N/A' }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">
                        <div class="label-bilingual">
                            <span class="label-bengali">অনুমোদনের তারিখ:</span>
                            <span class="label-english">Approval Date:</span>
                        </div>
                    </div>
                    <div class="detail-value">{{ $application->approved_at ? $application->approved_at->format('d/m/Y H:i') : 'N/A' }}</div>
                </div>
            @endif
            
            @if($application->rejection_reason)
                <div class="detail-row">
                    <div class="detail-label">
                        <div class="label-bilingual">
                            <span class="label-bengali">প্রত্যাখ্যানের কারণ:</span>
                            <span class="label-english">Rejection Reason:</span>
                        </div>
                    </div>
                    <div class="detail-value">{{ $application->rejection_reason }}</div>
                </div>
            @endif
        </div>
        
        <!-- Reason Section -->
        <div class="reason-box">
            <h4>ছুটির কারণ / Reason for Leave:</h4>
            <p>{{ $application->reason }}</p>
        </div>
        
        @if($application->remarks)
            <div class="reason-box">
                <h4>মন্তব্য / Remarks:</h4>
                <p>{{ $application->remarks }}</p>
            </div>
        @endif
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <p>আবেদনকারীর স্বাক্ষর<br><span style="font-size: 9pt; font-weight: normal;">Applicant's Signature</span></p>
                <p style="margin-top: 30px;">{{ $application->employee->full_name }}</p>
            </div>
            
            @if($application->status === 'approved' && $application->approver)
                <div class="signature-box">
                    <p>অনুমোদনকারীর স্বাক্ষর<br><span style="font-size: 9pt; font-weight: normal;">Approver's Signature</span></p>
                    <p style="margin-top: 30px;">{{ $application->approver->name }}</p>
                </div>
            @endif
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p style="margin-bottom: 5px;"><strong>এই ফরমটি {{ date('d/m/Y H:i') }} তারিখে প্রিন্ট করা হয়েছে / This form was printed on {{ date('d/m/Y H:i') }}</strong></p>
            <p style="color: #007bff; font-weight: bold;">{{ $settings->company_name ?? $settings->system_name ?? 'Active Force HRM' }} - Human Resource Management System</p>
            @if($settings->company_website)
                <p style="margin-top: 5px; font-size: 9pt;">ওয়েবসাইট / Website: {{ $settings->company_website }}</p>
            @endif
        </div>
    </div>
</body>
</html>

