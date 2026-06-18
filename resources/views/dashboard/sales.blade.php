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
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 4px solid transparent;
        cursor: pointer;
    }
    
    .invoice-row:hover {
        background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
        border-left-color: #667eea;
        transform: translateX(8px) scale(1.01);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }
    
    .invoice-row:hover td {
        color: #495057;
    }
    
    .invoice-row:hover .badge-payment {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .invoice-row:hover .btn-group .btn {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    .badge-payment {
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .badge-payment:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    
    .table tbody tr td {
        transition: all 0.3s ease;
        vertical-align: middle;
    }
    
    .table tbody tr:hover td strong {
        color: #667eea;
        transition: color 0.3s ease;
    }
    
    .table thead th {
        transition: all 0.3s ease;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6;
    }
    
    .table thead:hover th {
        color: #667eea;
    }
    
    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table tbody tr:last-child {
        border-bottom: none;
    }
    
    .btn-group .btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .btn-group .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-group .btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-group .btn:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        z-index: 10;
    }
    
    .btn-group .btn.btn-info:hover {
        background-color: #0dcaf0;
        border-color: #0dcaf0;
        color: white;
    }
    
    .btn-group .btn.btn-warning:hover {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #000;
    }
    
    .btn-group .btn.btn-primary:hover {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }
    
    .btn-group .btn.btn-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .stat-card .btn-sm {
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 15px;
        font-weight: 600;
        opacity: 0.95;
        transition: all 0.3s ease;
    }
    
    .stat-card .btn-sm:hover {
        opacity: 1;
        transform: scale(1.05);
    }
    
    .filter-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .filter-section .form-label {
        font-size: 0.875rem;
        margin-bottom: 6px;
        color: #495057;
    }
    
    .filter-section .form-control-sm,
    .filter-section .form-select-sm {
        border-radius: 8px;
        border: 1px solid #ced4da;
        transition: all 0.3s ease;
    }
    
    .filter-section .form-control-sm:focus,
    .filter-section .form-select-sm:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .filter-section .input-group .btn {
        border-radius: 0 8px 8px 0;
    }
    
    @media (max-width: 768px) {
        .filter-section {
            padding: 15px;
        }
        
        .filter-section .row {
            margin-bottom: 10px;
        }
        
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn-group .btn {
            margin-bottom: 5px;
            border-radius: 5px !important;
        }
    }
</style>

<div class="sales-container">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-day me-2"></i>Today's Sales</h5>
                    <div class="stat-number">{{ number_format($todaySales ?? 0, 2) }}</div>
                    <small>{{ $todayInvoices ?? 0 }} Invoices</small>
                    <div class="mt-2">
                        <a href="{{ route('sales.export.today') }}" class="btn btn-sm btn-light" target="_blank" title="Download PDF">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </a>
                    </div>
                    <i class="fas fa-calendar-day stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt me-2"></i>This Month's Sales</h5>
                    <div class="stat-number">{{ number_format($monthSales ?? 0, 2) }}</div>
                    <small>Monthly Statistics</small>
                    <div class="mt-2">
                        <a href="{{ route('sales.export.monthly') }}" class="btn btn-sm btn-light" target="_blank" title="Download PDF">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </a>
                    </div>
                    <i class="fas fa-calendar-alt stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chart-line me-2"></i>Total Sales</h5>
                    <div class="stat-number">{{ number_format($totalSales ?? 0, 2) }}</div>
                    <small>{{ $totalInvoices ?? 0 }} Total Invoices</small>
                    <div class="mt-2">
                        <a href="{{ route('sales.export.total') }}" class="btn btn-sm btn-light" target="_blank" title="Download PDF">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </a>
                    </div>
                    <i class="fas fa-chart-line stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-gradient-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-exclamation-circle me-2"></i>Pending Payment</h5>
                    <div class="stat-number">{{ number_format($pendingPayments ?? 0, 2) }}</div>
                    <small>Awaiting</small>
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
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Sales List</h5>
                    <div>
                        <a href="{{ route('sales.export.pdf', request()->all()) }}" class="btn btn-danger btn-sm me-2" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </a>
                        <a href="{{ route('sales.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus me-1"></i>New Sale
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters & Search -->
                    <div class="filter-section mb-4">
                        <form method="GET" action="{{ route('sales') }}" id="filterForm">
                            <div class="row g-3">
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-calendar-alt me-1 text-primary"></i>Start Date
                                    </label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate ?? '' }}">
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-calendar-check me-1 text-primary"></i>End Date
                                    </label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate ?? '' }}">
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-credit-card me-1 text-primary"></i>Payment Status
                                    </label>
                                    <select name="payment_status" class="form-select form-select-sm">
                                        <option value="all" {{ ($paymentStatus ?? 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                                        <option value="paid" {{ ($paymentStatus ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="partial" {{ ($paymentStatus ?? '') === 'partial' ? 'selected' : '' }}>Partial</option>
                                        <option value="pending" {{ ($paymentStatus ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-search me-1 text-primary"></i>Search
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Invoice #, Customer, Phone..." value="{{ $search ?? '' }}">
                                        <button type="submit" class="btn btn-primary btn-sm" title="Search">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-sm me-2">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('sales') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-redo me-1"></i>Reset
                                    </a>
                                    @if($startDate || $endDate || $search || ($paymentStatus ?? 'all') !== 'all')
                                    <span class="badge bg-info ms-2">
                                        <i class="fas fa-info-circle me-1"></i>Filters Active
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="text-muted">Showing <strong>{{ $invoices->firstItem() ?? 0 }}</strong> to <strong>{{ $invoices->lastItem() ?? 0 }}</strong> of <strong>{{ $invoices->total() }}</strong> invoices</span>
                        </div>
                    </div>
                    @if($invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Actions</th>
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
                                            <td>{{ $invoice->items->count() }} items</td>
                                            <td><strong class="text-success">{{ number_format($invoice->total, 2) }}</strong></td>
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
                                                    <a href="{{ route('sales.edit', $invoice) }}" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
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
                        <div class="mt-4">
                            <div class="d-flex justify-content-center">
                                {{ $invoices->appends(request()->query())->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No sales records found</p>
                            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Create New Sale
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
        title: 'Are you sure?',
        text: `Do you want to delete Invoice #${invoiceNumber}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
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
                        title: 'Success!',
                        text: 'Invoice deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to delete invoice'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete invoice'
                });
            });
        }
    });
}
</script>
@endsection

