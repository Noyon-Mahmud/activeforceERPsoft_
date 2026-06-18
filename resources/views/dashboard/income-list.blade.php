@extends('layouts.app')

@section('title', 'All Incomes List')
@section('page-title', 'All Incomes List')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark mb-0">Company Income Records</h3>
            <p class="text-muted small mb-0">Complete history of all income transactions</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('income') }}" class="btn btn-secondary shadow-none">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border shadow-none bg-light">
                <div class="card-body p-3 text-center">
                    <span class="text-muted small text-uppercase fw-bold">Grand Total Income</span>
                    <h2 class="mb-0 fw-bold text-primary">৳ {{ number_format($incomes->sum('amount'), 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- All Records Table -->
    <div class="card border shadow-none">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-3" width="50">SL</th>
                            <th>No</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Title</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center">PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomes as $index => $item)
                        <tr>
                            <td class="ps-3 text-muted small">{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item->income_no }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($item->income_date)->format('d M Y') }}</td>
                            <td><span class="text-primary fw-bold">{{ $item->source }}</span></td>
                            <td>{{ $item->title }}</td>
                            <td class="text-end fw-bold text-dark">৳ {{ number_format($item->amount, 2) }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="/income/{{ $item->id }}/pdf" target="_blank" class="btn btn-outline-danger" title="PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-primary" onclick="editIncome({{ $item->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="deleteIncome({{ $item->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Income</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Income No <span class="text-danger">*</span></label>
                            <input type="text" name="income_no" id="edit_income_no" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="income_date" id="edit_income_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <input type="text" name="source" id="edit_source" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="edit_amount" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Payment Method</label>
                            <select name="payment_method" id="edit_payment_method" class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>
                                <option value="Mobile Banking">Mobile Banking</option>
                            </select>
                        </div>
                        <div class="col-12 mb-0">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Update Income</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table thead th {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 10px;
    }
    .table tbody td {
        padding: 15px 10px;
        font-size: 0.95rem;
    }
    .btn-group-sm > .btn, .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function editIncome(id) {
    fetch(`/income/${id}?format=json`) // We'll update the controller to handle this
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const income = data.income;
                document.getElementById('edit_id').value = income.id;
                document.getElementById('edit_income_no').value = income.income_no;
                document.getElementById('edit_income_date').value = income.income_date.split(' ')[0];
                document.getElementById('edit_source').value = income.source;
                document.getElementById('edit_title').value = income.title;
                document.getElementById('edit_amount').value = income.amount;
                document.getElementById('edit_payment_method').value = income.payment_method || 'Cash';
                document.getElementById('edit_description').value = income.description || '';
                
                new bootstrap.Modal(document.getElementById('editModal')).show();
            } else {
                Swal.fire('Error', 'Failed to fetch income data', 'error');
            }
        });
}

document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const formData = new FormData(this);
    
    fetch(`/income/${id}`, {
        method: 'POST', // Laravel uses POST with _method=PUT
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Income record has been updated.',
                timer: 1500
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Error', data.message || 'Failed to update', 'error');
        }
    });
});

function deleteIncome(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EB3431',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/income/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', 'Income record has been deleted.', 'success')
                        .then(() => window.location.reload());
                } else {
                    Swal.fire('Error', data.message || 'Failed to delete', 'error');
                }
            });
        }
    });
}
</script>
@endsection
