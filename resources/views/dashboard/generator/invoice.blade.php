@extends('layouts.app')

@section('title', 'Invoice Generator')
@section('page-title', 'Invoice Generator')

@section('content')
<style>
    .invoice-generator-container {
        padding: 20px 0;
    }
    
    .invoice-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
    }
    
    .total-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }
    
    .total-amount {
        font-size: 2rem;
        font-weight: 700;
        color: #28a745;
    }
    
    .form-control-lg, .form-select-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
    
    .summary-card {
        border: 2px solid #005BAA;
        border-radius: 5px;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s;
    }
    
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    
    .summary-card .card-body {
        padding: 20px;
    }
    
    .summary-title {
        font-size: 14px;
        color: #fff;
        margin-bottom: 10px;
        font-weight: 500;
    }
    
    .summary-amount {
        font-size: 24px;
        font-weight: 600;
        color: #fff;
    }
</style>

<div class="invoice-generator-container">
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-title">Today's Invoices</div>
                    <div class="summary-amount">{{ number_format($todayTotal, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-title">Monthly Invoices</div>
                    <div class="summary-amount">{{ number_format($monthlyTotal, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-title">Total Invoices</div>
                    <div class="summary-amount">{{ number_format($totalAmount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice List Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Invoice List</h5>
                    <div>
                        <a href="{{ route('generator.invoice.create') }}" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-plus me-1"></i>Create New Invoice
                        </a>
                        <button type="button" class="btn btn-light btn-sm" onclick="loadInvoices()">
                            <i class="fas fa-sync me-1"></i>Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter and Search Section -->
                    <form method="GET" action="{{ route('generator.invoice') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="">All</option>
                                    <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="generated" {{ $status == 'generated' ? 'selected' : '' }}>Generated</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Invoice No, Name, Address...">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    @if($startDate || $endDate || $status || $search)
                                        <a href="{{ route('generator.invoice') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    @if($startDate || $endDate || $status || $search)
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-filter me-2"></i>Filters Active
                            @if($startDate || $endDate)
                                | Date: {{ $startDate ? $startDate : 'Start' }} to {{ $endDate ? $endDate : 'End' }}
                            @endif
                            @if($status)
                                | Status: {{ ucfirst($status) }}
                            @endif
                            @if($search)
                                | Search: {{ $search }}
                            @endif
                        </div>
                    @endif
                    @if($invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Date</th>
                                        <th>Bill To</th>
                                        <th>Items</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="invoiceListBody">
                                    @foreach($invoices as $invoice)
                                        <tr>
                                            <td><strong>{{ $invoice->invoice_no }}</strong></td>
                                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                            <td>{{ $invoice->bill_to_name }}</td>
                                            <td>{{ is_array($invoice->items) ? count($invoice->items) : 0 }} items</td>
                                            <td><strong class="text-success">৳{{ number_format($invoice->total_amount, 2) }}</strong></td>
                                            <td>
                                                @if($invoice->status == 'generated')
                                                    <span class="badge bg-success">Generated</span>
                                                @else
                                                    <span class="badge bg-warning">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-info" onclick="editInvoice({{ $invoice->id }})" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-success" onclick="viewInvoicePDF({{ $invoice->id }})" title="View PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteInvoice({{ $invoice->id }})" title="Delete">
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
                            <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No invoices found. Create your first invoice below.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function loadInvoices() {
    window.location.reload();
}

function editInvoice(id) {
    window.location.href = `/generator/invoice/${id}/edit`;
}

function viewInvoicePDF(id) {
    window.open(`/generator/invoice/${id}/print`, '_blank');
}

function deleteInvoice(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this invoice?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/generator/invoice/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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

