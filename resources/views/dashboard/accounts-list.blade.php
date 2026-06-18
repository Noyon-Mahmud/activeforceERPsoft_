@extends('layouts.app')

@section('title', 'Accounts & Finance List')
@section('page-title', 'Accounts & Finance List')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Accounts & Finance List</h5>
                <div>
                    <button type="button" id="bulkDeleteBtn" class="btn btn-warning btn-sm me-2" onclick="bulkDelete()" style="display: none;">
                        <i class="fas fa-trash me-1"></i>Delete Selected (<span id="selectedCount">0</span>)
                    </button>
                    <a href="{{ route('income') }}" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Add Income
                    </a>
                    <a href="{{ route('expense') }}" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Add Expense
                    </a>
                    <a href="{{ route('accounts.export.pdf') }}?{{ http_build_query(request()->only(['type', 'start_date', 'end_date', 'search'])) }}" class="btn btn-danger btn-sm" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i>Export PDF
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form method="GET" action="{{ route('accounts.list') }}" class="mb-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All</option>
                                <option value="income" {{ $type === 'income' ? 'selected' : '' }}>Income</option>
                                <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>Expense</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ $search }}">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <a href="{{ route('accounts.list') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Summary Cards -->
                <style>
                    .summary-card {
                        border: 2px solid #005BAA;
                        border-radius: 5px;
                        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
                        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
                        transition: transform 0.2s, box-shadow 0.2s;
                    }
                    .summary-card:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
                    }
                </style>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card text-white summary-card">
                            <div class="card-body">
                                <h6 class="card-title">Total Income</h6>
                                <h3 class="mb-0">{{ number_format($totalIncome, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white summary-card">
                            <div class="card-body">
                                <h6 class="card-title">Total Expense</h6>
                                <h3 class="mb-0">{{ number_format($totalExpense, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white summary-card">
                            <div class="card-body">
                                <h6 class="card-title">Net Amount</h6>
                                <h3 class="mb-0">{{ number_format($netAmount, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                                </th>
                                <th>Type</th>
                                <th>Number</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Source/Category</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginator as $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="item-checkbox" 
                                               data-type="{{ $item['type'] }}" 
                                               data-id="{{ $item['id'] }}"
                                               onchange="updateSelectedCount()">
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $item['type'] === 'income' ? 'success' : 'danger' }}">
                                            {{ ucfirst($item['type']) }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $item['number'] }}</strong></td>
                                    <td>{{ $item['title'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}</td>
                                    <td>{{ $item['source'] }}</td>
                                    <td>
                                        <strong class="text-{{ $item['type'] === 'income' ? 'success' : 'danger' }}">
                                            {{ $item['type'] === 'income' ? '+' : '-' }}৳{{ number_format($item['amount'], 2) }}
                                        </strong>
                                    </td>
                                    <td>{{ $item['payment_method'] ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ $item['type'] === 'income' ? route('income') : route('expense') }}?edit={{ $item['id'] }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ $item['type'] === 'income' ? route('income.pdf', $item['id']) : route('expense.pdf', $item['id']) }}" 
                                               class="btn btn-outline-info" 
                                               title="View PDF"
                                               target="_blank">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    title="Delete"
                                                    onclick="deleteRecord('{{ $item['type'] }}', {{ $item['id'] }}, '{{ $item['title'] }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No records found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if(isset($paginator) && $paginator->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $paginator->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Select All functionality
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateSelectedCount();
}

// Update selected count
function updateSelectedCount() {
    const selected = document.querySelectorAll('.item-checkbox:checked');
    const count = selected.length;
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('bulkDeleteBtn').style.display = count > 0 ? 'inline-block' : 'none';
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.item-checkbox');
    const selectAllCheckbox = document.getElementById('selectAll');
    if (allCheckboxes.length > 0) {
        selectAllCheckbox.checked = selected.length === allCheckboxes.length;
    }
}

// Bulk Delete
function bulkDelete() {
    const selected = document.querySelectorAll('.item-checkbox:checked');
    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Selection',
            text: 'Please select at least one record to delete.',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const items = Array.from(selected).map(cb => ({
        type: cb.getAttribute('data-type'),
        id: cb.getAttribute('data-id')
    }));
    
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete ${items.length} selected record(s)?`,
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
                text: `Deleting ${items.length} record(s), please wait`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const deletePromises = items.map(item => {
                const url = item.type === 'income' 
                    ? '{{ url("/income") }}/' + item.id
                    : '{{ url("/expense") }}/' + item.id;
                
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
                        });
                    }
                    return response.json();
                });
            });
            
            Promise.allSettled(deletePromises).then(results => {
                const successful = results.filter(r => r.status === 'fulfilled' && r.value.success).length;
                const failed = results.filter(r => r.status === 'rejected' || (r.status === 'fulfilled' && !r.value.success)).length;
                
                if (failed === 0) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: `${successful} record(s) deleted successfully.`,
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
                        text: `${successful} record(s) deleted, ${failed} failed.`,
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

function deleteRecord(type, id, title) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete "${title}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const url = type === 'income' 
                ? '{{ url("/income") }}/' + id
                : '{{ url("/expense") }}/' + id;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => {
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
            })
            .then(data => {
                if (data && data.success) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: data.message || 'Record has been deleted successfully.',
                        icon: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: (data && data.message) ? data.message : 'Failed to delete record.',
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred: ' + (error.message || 'Unknown error'),
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}
</script>
@endsection

