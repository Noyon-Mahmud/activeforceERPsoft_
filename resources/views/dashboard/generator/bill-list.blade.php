@extends('layouts.app')

@section('title', 'Bill Generator')
@section('page-title', 'Bill Generator')

@section('content')
<style>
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

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card summary-card">
            <div class="card-body">
                <div class="summary-title">Today's Bills</div>
                <div class="summary-amount">{{ number_format($todayTotal, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card summary-card">
            <div class="card-body">
                <div class="summary-title">Monthly Bills</div>
                <div class="summary-amount">{{ number_format($monthlyTotal, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card summary-card">
            <div class="card-body">
                <div class="summary-title">Total Bills</div>
                <div class="summary-amount">{{ number_format($totalAmount, 2) }}</div>
            </div>
        </div>
    </div>
</div>

@if(($totalAdvancePlusPaidFiltered ?? 0) > 0 || ($totalDueFiltered ?? 0) > 0)
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card summary-card">
            <div class="card-body">
                <div class="summary-title">Total Advance + Paid (Filtered)</div>
                <div class="summary-amount">{{ number_format($totalAdvancePlusPaidFiltered ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card summary-card">
            <div class="card-body">
                <div class="summary-title">Total Due (Filtered)</div>
                <div class="summary-amount">{{ number_format($totalDueFiltered ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Bill List</h5>
                <div>
                    <button type="button" id="bulkDeleteBtn" class="btn btn-warning btn-sm me-2" onclick="bulkDeleteBills()" style="display: none;">
                        <i class="fas fa-trash me-1"></i>Delete Selected (<span id="selectedCount">0</span>)
                    </button>
                    <a href="{{ route('generator.bill.create') }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Create New Bill
                    </a>
                    <button type="button" class="btn btn-light btn-sm" onclick="window.location.reload()">
                        <i class="fas fa-sync me-1"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter and Search Section -->
                <form id="billFilterForm" method="GET" action="{{ route('generator.bill') }}" class="mb-4">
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
                            <label class="form-label">Receipt Status</label>
                            <select class="form-select" name="status">
                                <option value="">All</option>
                                <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>Draft / Due</option>
                                <option value="pending_receipt" {{ $status == 'pending_receipt' ? 'selected' : '' }}>Pending</option>
                                <option value="generated" {{ $status == 'generated' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="has_advance" {{ $status == 'has_advance' ? 'selected' : '' }}>Advance</option>
                                <option value="has_due" {{ $status == 'has_due' ? 'selected' : '' }}>Due</option>
                                <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Total Paid</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method">
                                <option value="">All</option>
                                <option value="cash" {{ ($paymentMethod ?? '') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="bank" {{ ($paymentMethod ?? '') == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="cheque" {{ ($paymentMethod ?? '') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                <option value="mobile_banking" {{ ($paymentMethod ?? '') == 'mobile_banking' ? 'selected' : '' }}>Mobile Banking</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Bill No, Customer Name...">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if($startDate || $endDate || $status || $search)
                                    <a href="{{ route('generator.bill') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
                
                @if($startDate || $endDate || $status || $search || ($paymentMethod ?? null))
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-filter me-2"></i>Filters Active
                        @if($startDate || $endDate)
                            | Date: {{ $startDate ? $startDate : 'Start' }} to {{ $endDate ? $endDate : 'End' }}
                        @endif
                        @if($status)
                            | Status: {{ ucfirst($status) }}
                        @endif
                        @if($paymentMethod ?? false)
                            | Payment: {{ ucfirst($paymentMethod) }}
                        @endif
                        @if($search)
                            | Search: {{ $search }}
                        @endif
                    </div>
                @endif
                
                <div id="billListSection">
                @if($bills->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAllBills" onchange="toggleSelectAllBills(this)">
                                    </th>
                                    <th>SL</th>
                                    <th>Bill No</th>
                                    <th>Date</th>
                                    <th>Customer Name</th>
                                    <th>Items</th>
                                    <th>Total Amount</th>
                                    <th>Receipt Status / Due / Advance</th>
                                    <th>Payment Method</th>
                                    <th>Receipt Details</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bills as $index => $bill)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="bill-checkbox" 
                                                   data-id="{{ $bill->id }}"
                                                   data-bill-no="{{ $bill->bill_no }}"
                                                   onchange="updateSelectedBillCount()">
                                        </td>
                                        <td>{{ $bills->firstItem() + $index }}</td>
                                        <td>{{ $bill->bill_no }}</td>
                                        <td>{{ $bill->bill_date->format('d/m/Y') }}</td>
                                        <td>{{ $bill->customer_name }}</td>
                                        <td>{{ is_array($bill->items) ? count($bill->items) : 0 }} items</td>
                                        <td><strong class="text-success">৳{{ number_format($bill->total_amount, 2) }}</strong></td>
                                        <td>
                                            @if($bill->status === 'generated')
                                                <span class="badge bg-success">Confirmed</span>
                                            @elseif($bill->status === 'pending_receipt')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($bill->status === 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-secondary">Draft / Due</span>
                                            @endif

                                            @php
                                                $advanceAmount = $bill->advance_amount ?? 0;
                                                $dueAmount = $bill->due_amount ?? 0;
                                            @endphp
                                            @if($advanceAmount > 0 || $dueAmount > 0)
                                                <div class="mt-1 small text-muted">
                                                    @if($advanceAmount > 0)
                                                        <div>Advance: ৳{{ number_format($advanceAmount, 2) }}</div>
                                                    @endif
                                                    @if($dueAmount > 0)
                                                        <div>Due: ৳{{ number_format($dueAmount, 2) }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($bill->payment_method === 'cash')
                                                <span class="badge bg-info text-dark">Cash</span>
                                            @elseif($bill->payment_method === 'bank')
                                                <span class="badge bg-primary">Bank</span>
                                            @elseif($bill->payment_method === 'cheque')
                                                <span class="badge bg-dark">Cheque</span>
                                            @elseif($bill->payment_method === 'mobile_banking')
                                                <span class="badge bg-success text-dark">Mobile Banking</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $bill->payment_reference ?? '-' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-info" onclick="editBill({{ $bill->id }})" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success" onclick="viewBillPDF({{ $bill->id }})" title="View PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteBill({{ $bill->id }})" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $bills->firstItem() ?? 0 }} to {{ $bills->lastItem() ?? 0 }} of {{ $bills->total() }} bills
                        </div>
                        <div>
                            {{ $bills->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No bills found. Create your first bill.</p>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Select All Bills functionality
function toggleSelectAllBills(checkbox) {
    const checkboxes = document.querySelectorAll('.bill-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateSelectedBillCount();
}

// Update selected bill count
function updateSelectedBillCount() {
    const selected = document.querySelectorAll('.bill-checkbox:checked');
    const count = selected.length;
    document.getElementById('selectedCount').textContent = count;
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    if (bulkDeleteBtn) {
        bulkDeleteBtn.style.display = count > 0 ? 'inline-block' : 'none';
    }
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.bill-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllBills');
    if (allCheckboxes.length > 0 && selectAllCheckbox) {
        selectAllCheckbox.checked = selected.length === allCheckboxes.length;
    }
}

// Bulk Delete Bills
function bulkDeleteBills() {
    const selected = document.querySelectorAll('.bill-checkbox:checked');
    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Selection',
            text: 'Please select at least one bill to delete.',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const bills = Array.from(selected).map(cb => ({
        id: cb.getAttribute('data-id'),
        billNo: cb.getAttribute('data-bill-no')
    }));
    
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete ${bills.length} selected bill(s)?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete them!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: `Deleting ${bills.length} bill(s), please wait`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const deletePromises = bills.map(bill => {
                const url = '{{ url("/generator/bill") }}/' + bill.id;
                
                return fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            throw new Error(data.message || `HTTP ${response.status}`);
                        }).catch(() => {
                            return response.text().then(text => {
                                throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
                            });
                        });
                    }
                    return response.json();
                });
            });
            
            Promise.allSettled(deletePromises).then(results => {
                const successful = results.filter(r => r.status === 'fulfilled' && r.value && r.value.success).length;
                const failed = results.filter(r => r.status === 'rejected' || (r.status === 'fulfilled' && (!r.value || !r.value.success))).length;
                
                if (failed === 0) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: `${successful} bill(s) deleted successfully.`,
                        icon: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Partial Success',
                        text: `${successful} bill(s) deleted, ${failed} failed.`,
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            }).catch(error => {
                console.error('Bulk delete error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred during bulk delete.',
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

function editBill(id) {
    window.location.href = `/generator/bill/${id}/edit`;
}

function viewBillPDF(id) {
    window.open(`/generator/bill/${id}/print`, '_blank');
}

function deleteBill(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this bill?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/generator/bill/${id}`, {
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
                        text: 'Bill deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to delete bill'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete bill'
                });
            });
        }
    });
}

// Receipt Status filter AJAX (Advance / Due / Total Paid সহ)
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('billFilterForm');
    const statusSelect = filterForm ? filterForm.querySelector('select[name=\"status\"]') : null;
    const billListSection = document.getElementById('billListSection');

    if (filterForm && statusSelect && billListSection) {
        statusSelect.addEventListener('change', function () {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData);
            const url = filterForm.action + '?' + params.toString();

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newSection = doc.getElementById('billListSection');
                    if (newSection) {
                        billListSection.innerHTML = newSection.innerHTML;
                    } else {
                        // fallback: full reload if কিছু সমস্যা হয়
                        window.location.href = url;
                    }
                })
                .catch(() => {
                    window.location.href = url;
                });
        });
    }
});
</script>
@endsection

