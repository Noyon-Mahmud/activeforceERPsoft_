@extends('layouts.app')

@section('title', 'Sales')
@section('page-title', 'Sales')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');
    
    .sales-container {
        padding: 20px 0;
        font-family: 'Inter', 'Poppins', sans-serif;
    }
    
    .stat-card {
        border: 2px solid #005BAA;
        border-radius: 5px;
        padding: 30px;
        color: white;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    
    .stat-card .card-body {
        position: relative;
        z-index: 2;
    }
    
    .stat-card .card-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        opacity: 0.95;
        margin-bottom: 10px;
    }
    
    .stat-card.bg-gradient-success,
    .stat-card.bg-gradient-info,
    .stat-card.bg-gradient-warning,
    .stat-card.bg-gradient-danger,
    .stat-card.bg-gradient-primary {
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        border: 2px solid #005BAA;
    }
    
    .stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 1.6rem;
        font-weight: 800;
        margin: 10px 0 8px 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        letter-spacing: -1px;
        line-height: 1.1;
    }
    
    .stat-card small {
        font-size: 0.65rem;
        opacity: 0.9;
        font-weight: 500;
    }
    
    .stat-icon {
        font-size: 4.5rem;
        opacity: 0.2;
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        transition: all 0.4s ease;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    }
    
    .stat-card:hover .stat-icon {
        opacity: 0.3;
        transform: translateY(-50%) scale(1.1) rotate(5deg);
    }
    
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .invoice-row {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .invoice-row:hover {
        background-color: #f8f9fa;
        border-left-color: #667eea;
        transform: translateX(5px);
    }
    
    .badge-payment {
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>

<div class="sales-container">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-day me-2"></i>আজকের বিক্রয়</h5>
                    <div class="stat-number">{{ number_format($todaySales ?? 0, 2) }}</div>
                    <small>{{ $todayInvoices ?? 0 }} টি ইনভয়েস</small>
                    <i class="fas fa-calendar-day stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt me-2"></i>এই মাসের বিক্রয়</h5>
                    <div class="stat-number">{{ number_format($monthSales ?? 0, 2) }}</div>
                    <small>মাসিক পরিসংখ্যান</small>
                    <i class="fas fa-calendar-alt stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chart-line me-2"></i>মোট বিক্রয়</h5>
                    <div class="stat-number">{{ number_format($totalSales ?? 0, 2) }}</div>
                    <small>{{ $totalInvoices ?? 0 }} টি মোট ইনভয়েস</small>
                    <i class="fas fa-chart-line stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-exclamation-circle me-2"></i>পেন্ডিং পেমেন্ট</h5>
                    <div class="stat-number">{{ number_format($pendingPayments ?? 0, 2) }}</div>
                    <small>অপেক্ষমাণ</small>
                    <i class="fas fa-exclamation-circle stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>বিক্রয় তালিকা</h5>
                    <a href="{{ route('sales.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus me-1"></i>নতুন বিক্রয়
                    </a>
                </div>
                <div class="card-body">
                    @if($invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ইনভয়েস #</th>
                                        <th>তারিখ</th>
                                        <th>গ্রাহক</th>
                                        <th>পরিমাণ</th>
                                        <th>মোট</th>
                                        <th>পেমেন্ট</th>
                                        <th>স্ট্যাটাস</th>
                                        <th>কার্যক্রম</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoices as $invoice)
                                        <tr class="invoice-row">
                                            <td><strong>#{{ $invoice->invoice_number }}</strong></td>
                                            <td>{{ $invoice->invoice_date->format('d M, Y') }}</td>
                                            <td>
                                                <strong>{{ $invoice->customer_name }}</strong><br>
                                                <small class="text-muted">{{ $invoice->customer_phone ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $invoice->items->count() }} টি</td>
                                            <td><strong class="text-success">৳{{ number_format($invoice->total, 2) }}</strong></td>
                                            <td>
                                                @if($invoice->payment_status == 'paid')
                                                    <span class="badge bg-success badge-payment">Paid</span>
                                                @elseif($invoice->payment_status == 'partial')
                                                    <span class="badge bg-warning badge-payment">Partial</span>
                                                @else
                                                    <span class="badge bg-danger badge-payment">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $invoice->payment_method ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('sales.show', $invoice) }}" class="btn btn-sm btn-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('sales.print', $invoice) }}" class="btn btn-sm btn-primary" title="Print" target="_blank">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteInvoice({{ $invoice->id }}, '{{ $invoice->invoice_number }}')" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $invoices->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">কোন বিক্রয় রেকর্ড পাওয়া যায়নি</p>
                            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>নতুন বিক্রয় করুন
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteInvoice(invoiceId, invoiceNumber) {
    Swal.fire({
        title: 'আপনি কি নিশ্চিত?',
        text: `ইনভয়েস #${invoiceNumber} মুছে ফেলবেন?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'হ্যাঁ, মুছে ফেলুন',
        cancelButtonText: 'বাতিল'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/sales/${invoiceId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'সফল!',
                        text: 'ইনভয়েস সফলভাবে মুছে ফেলা হয়েছে',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'ত্রুটি!',
                        text: data.message || 'ইনভয়েস মুছে ফেলতে সমস্যা হয়েছে'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'ত্রুটি!',
                    text: 'ইনভয়েস মুছে ফেলতে সমস্যা হয়েছে'
                });
            });
        }
    });
}
</script>
@endsection

