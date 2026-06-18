@extends('layouts.app')

@section('title', 'All Expenses')
@section('page-title', 'Expense List')

@section('content')
<div class="card mb-4 border shadow-none">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-0 text-dark fw-bold">All Expense Transactions</h4>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('expense') }}" class="btn btn-secondary shadow-none">
                    <i class="fas fa-arrow-left me-1"></i> Back to Categories
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card border shadow-none">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3" width="50">#</th>
                        <th>Expense No</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th class="text-end">Amount</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $index => $item)
                    <tr>
                        <td class="ps-3 text-muted small">{{ $index + 1 }}</td>
                        <td><span class="text-dark fw-bold">{{ $item->expense_no }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($item->expense_date)->format('d M Y') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->category }}</span></td>
                        <td>{{ $item->title }}</td>
                        <td class="text-end fw-bold text-dark">৳ {{ number_format($item->amount, 2) }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="/expense/{{ $item->id }}/pdf" target="_blank" class="btn btn-outline-danger" title="PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <button type="button" class="btn btn-outline-primary" onclick="editExpense({{ $item->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger" onclick="deleteExpense({{ $item->id }})" title="Delete">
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

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Expense No <span class="text-danger">*</span></label>
                            <input type="text" name="expense_no" id="edit_expense_no" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" id="edit_expense_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="edit_category" class="form-control" readonly>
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
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Vendor</label>
                            <input type="text" name="vendor" id="edit_vendor" class="form-control">
                        </div>
                        <div class="col-12 mb-0">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Update Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .btn-group-sm > .btn, .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function editExpense(id) {
    fetch(`/expense/${id}?format=json`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const expense = data.expense;
                document.getElementById('edit_id').value = expense.id;
                document.getElementById('edit_expense_no').value = expense.expense_no;
                document.getElementById('edit_expense_date').value = expense.expense_date.split(' ')[0];
                document.getElementById('edit_category').value = expense.category;
                document.getElementById('edit_title').value = expense.title;
                document.getElementById('edit_amount').value = expense.amount;
                document.getElementById('edit_payment_method').value = expense.payment_method || 'Cash';
                document.getElementById('edit_vendor').value = expense.vendor || '';
                document.getElementById('edit_description').value = expense.description || '';
                
                new bootstrap.Modal(document.getElementById('editModal')).show();
            } else {
                Swal.fire('Error', 'Failed to fetch expense data', 'error');
            }
        });
}

document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const formData = new FormData(this);
    
    fetch(`/expense/${id}`, {
        method: 'POST',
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
                text: 'Expense record has been updated.',
                timer: 1500
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Error', data.message || 'Failed to update', 'error');
        }
    });
});

function deleteExpense(id) {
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
            fetch(`/expense/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', 'Expense record has been deleted.', 'success')
                        .then(() => window.location.reload());
                } else {
                    Swal.fire('Error', data.message || 'Failed to delete', 'error');
                }
            });
        }
    });
}
</script>
