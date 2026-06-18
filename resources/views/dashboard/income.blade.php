@extends('layouts.app')

@section('title', 'Income Management')
@section('page-title', 'Income Management')

@section('content')
<div class="card mb-4 border shadow-none">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-0 text-dark fw-bold">Income Management</h4>
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0 d-flex gap-2 justify-content-md-end">
                <button type="button" class="btn btn-primary shadow-none" data-bs-toggle="modal" data-bs-target="#incomeModal">
                    <i class="fas fa-plus me-1"></i> Add New Income
                </button>
                <button type="button" class="btn btn-success ms-1" data-bs-toggle="modal" data-bs-target="#categoryModal">
                    <i class="fas fa-folder-plus me-1"></i> New Category
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Summary Section -->
    <div class="col-12 mb-4">
        <div class="card border shadow-none bg-light">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small text-uppercase">Total Balance</span>
                        <h3 class="mb-0 fw-bold text-dark">৳ {{ number_format($incomeCategories->sum('total_amount'), 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Table -->
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">Income Categories</h5>
                <button type="button" class="btn btn-primary btn-sm shadow-none px-3" data-bs-toggle="modal" data-bs-target="#incomeModal">
                    <i class="fas fa-plus me-1"></i> Add New Income
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Category Name</th>
                                <th class="text-center">Count</th>
                                <th class="text-end">Total Amount</th>
                                <th class="text-center pe-4" width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($incomeCategories as $category)
                                <tr>
                                    <td class="ps-4 font-weight-bold text-primary" onclick="window.location.href='{{ route('income.category.list', $category->source) }}'" style="cursor: pointer;">
                                       <i class="far fa-folder me-2"></i> {{ $category->source }}
                                    </td>
                                    <td class="text-center" onclick="window.location.href='{{ route('income.category.list', $category->source) }}'" style="cursor: pointer;">
                                        <span class="badge bg-secondary rounded-pill">{{ $category->entry_count }}</span>
                                    </td>
                                    <td class="text-end fw-bold" onclick="window.location.href='{{ route('income.category.list', $category->source) }}'" style="cursor: pointer;">
                                        ৳ {{ number_format($category->total_amount, 2) }}
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" onclick="editCategory('{{ $category->id }}', '{{ addslashes($category->source) }}', '{{ addslashes($category->description ?? '') }}')" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" onclick="deleteCategory('{{ $category->id }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top text-center py-2">
                <a href="{{ route('income.list') }}" class="btn btn-link btn-sm text-decoration-none text-muted">View All Transactions <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>


        <!-- Category Add Modal -->
        <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add Income Category</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                            <input type="text" id="newCategoryName" class="form-control form-control-lg" placeholder="e.g. Sales, Rent, Service">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold">Description</label>
                            <textarea id="newCategoryDesc" class="form-control" rows="2" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success px-4" onclick="saveCategory()">Save Category</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Income Add Modal -->
        <div class="modal fade" id="incomeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Income Entry</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="incomeForm">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Income No <span class="text-danger">*</span></label>
                                    <input type="text" name="income_no" class="form-control" value="INC-{{ time() }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Income Date <span class="text-danger">*</span></label>
                                    <input type="date" name="income_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Source/Category <span class="text-danger">*</span></label>
                                    <select name="source" class="form-select" required>
                                        <option value="">Select Category</option>
                                        @foreach($categoryList as $cat)
                                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Title/Subject <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="What is this for?" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" step="0.01" class="form-control" placeholder="0.00" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Payment Method</label>
                                    <select name="payment_method" class="form-select">
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Mobile Banking">Mobile Banking</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-0">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="description" class="form-control" rows="2" placeholder="Tell us more..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-4 pt-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Income</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Category Edit Modal -->
        <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Income Category</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" id="editCategoryId">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                            <input type="text" id="editCategoryName" class="form-control form-control-lg" placeholder="e.g. Sales, Rent, Service">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold">Description</label>
                            <textarea id="editCategoryDesc" class="form-control" rows="2" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4" onclick="updateCategory()">Update Category</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="card border shadow-none" id="incomePreviewCard" style="display: none;">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-check-circle me-2"></i>Income Saved Successfully</h5>
                <button type="button" class="btn btn-light btn-sm" onclick="closePreview()">
                    <i class="fas fa-times me-1"></i>Close
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 border-end">
                        <table class="table table-sm table-borderless">
                            <tr><th width="150" class="text-muted small text-uppercase">Income No:</th> <td id="incomeNumberPreview" class="fw-bold"></td></tr>
                            <tr><th class="text-muted small text-uppercase">Date:</th> <td id="incomeDatePreview"></td></tr>
                            <tr><th class="text-muted small text-uppercase">Category:</th> <td id="incomeSourcePreview" class="text-primary fw-bold"></td></tr>
                            <tr><th class="text-muted small text-uppercase">Title:</th> <td id="incomeTitlePreview"></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 ps-4">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="text-muted small text-uppercase d-block mb-1">Total Amount</span>
                            <h2 class="fw-bold text-success mb-0" id="incomeAmountPreview">৳ 0.00</h2>
                        </div>
                        <div class="mt-3 text-center">
                            <button type="button" class="btn btn-danger btn-lg w-100" onclick="downloadPDF()">
                                <i class="fas fa-file-pdf me-2"></i> Download PDF Receipt
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control, .form-select {
        border-radius: 4px;
        border: 1px solid #ced4da;
    }
    .form-control:focus, .form-select:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    .btn {
        border-radius: 4px;
        font-weight: 500;
    }
    .table th {
        font-size: 0.85rem;
        font-weight: 600;
    }
    .font-weight-bold {
        font-weight: 700 !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function saveCategory() {
    const name = document.getElementById('newCategoryName').value.trim();
    const desc = document.getElementById('newCategoryDesc').value.trim();
    if (!name) {
        Swal.fire('Error', 'Category name is required', 'error');
        return;
    }
    fetch('{{ route('income.category.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ name: name, description: desc })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 1500
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Error', data.message || 'Failed', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Failed to save category', 'error');
    });
}

function editCategory(id, name, desc) {
    document.getElementById('editCategoryId').value = id;
    document.getElementById('editCategoryName').value = name;
    document.getElementById('editCategoryDesc').value = desc;
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}

function updateCategory() {
    const id = document.getElementById('editCategoryId').value;
    const name = document.getElementById('editCategoryName').value.trim();
    const desc = document.getElementById('editCategoryDesc').value.trim();
    
    if (!name) {
        Swal.fire('Error', 'Category name is required', 'error');
        return;
    }

    let url = '{{ route('income.category.update', ':id') }}';
    url = url.replace(':id', id);

    fetch(url, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ name: name, description: desc })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 1500
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Error', data.message || 'Failed', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Failed to update category', 'error');
    });
}

function deleteCategory(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! Existing records will prevent deletion.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            let url = '{{ route('income.category.destroy', ':id') }}';
            url = url.replace(':id', id);

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', data.message, 'success')
                    .then(() => window.location.reload());
                } else {
                    Swal.fire('Error', data.message || 'Failed', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to delete category', 'error');
            });
        }
    });
}

document.getElementById('incomeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('{{ route('income.store') }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Income saved successfully',
                timer: 1500
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Error', data.message || 'Failed to save income', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Something went wrong', 'error');
    });
});
</script>
@endsection
