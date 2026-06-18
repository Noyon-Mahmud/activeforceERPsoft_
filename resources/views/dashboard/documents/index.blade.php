@extends('layouts.app')

@section('title', 'Document Management')
@section('page-title', 'Document Management')

@section('content')
<!-- Sweet Alert 2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 25px;
        color: white;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }
    .stat-card.success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
    }
    .stat-card.info {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
    }
    .stat-card.warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        box-shadow: 0 8px 20px rgba(245, 87, 108, 0.3);
    }
    .stat-card .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
        margin-bottom: 10px;
    }
    .stat-card .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 10px 0;
    }
    .stat-card .stat-label {
        font-size: 1rem;
        opacity: 0.95;
        font-weight: 500;
    }
    .document-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .document-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-3px);
    }
    .file-icon {
        font-size: 3rem;
        color: #667eea;
    }
    .file-icon.pdf { color: #e74c3c; }
    .file-icon.word { color: #3498db; }
    .file-icon.excel { color: #27ae60; }
    .file-icon.image { color: #f39c12; }
</style>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
            <div class="stat-number">{{ $documents->total() }}</div>
            <div class="stat-label">Total Documents</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ $documents->where('status', 1)->count() }}</div>
            <div class="stat-label">Active Documents</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            <div class="stat-number">{{ count($categories) }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-upload"></i></div>
            <div class="stat-number">{{ $documents->where('uploaded_by', Auth::id())->count() }}</div>
            <div class="stat-label">My Uploads</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('documents.create') }}" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload Document
                        </a>
                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fas fa-plus me-1"></i>Add Category
                        </button>
                    </div>
                    <form method="GET" action="{{ route('documents.index') }}" class="d-flex gap-2 flex-wrap">
                        <input type="text" name="search" class="form-control" placeholder="Search documents..." value="{{ request('search') }}" style="min-width: 200px;">
                        <select name="category_id" class="form-select" style="min-width: 150px;">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="form-select" style="min-width: 120px;">
                            <option value="1" {{ request('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            <option value="" {{ request('status') === '' ? 'selected' : '' }}>All</option>
                        </select>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        @if(request('search') || request('category_id') || request('status'))
                            <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Clear
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Documents List -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Documents List</h5>
    </div>
    <div class="card-body">
        @if($documents->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>File Type</th>
                            <th>File Size</th>
                            <th>Uploaded By</th>
                            <th>Upload Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $document)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas {{ $document->file_icon }} me-2 file-icon {{ strtolower($document->file_type ?? '') }}"></i>
                                        <div>
                                            <strong>{{ $document->title }}</strong>
                                            @if($document->description)
                                                <br><small class="text-muted">{{ Str::limit($document->description, 50) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($document->categoryModel)
                                        <span class="badge" style="background-color: {{ $document->categoryModel->color ?? '#667eea' }}">{{ $document->categoryModel->name }}</span>
                                    @else
                                        <span class="badge bg-info">{{ $document->category ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ strtoupper($document->file_type ?? 'N/A') }}</span>
                                </td>
                                <td>{{ $document->formatted_file_size }}</td>
                                <td>{{ $document->uploader->name ?? 'N/A' }}</td>
                                <td>{{ $document->upload_date->format('M d, Y') }}</td>
                                <td>
                                    @if($document->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('documents.show', $document) }}" class="btn btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('documents.download', $document) }}" class="btn btn-success" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger" onclick="deleteDocument({{ $document->id }}, '{{ route('documents.destroy', $document) }}')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{ $documents->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No documents found</h5>
                <p class="text-muted">Upload your first document to get started!</p>
                <a href="{{ route('documents.create') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-upload me-2"></i>Upload Document
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Category Management Section -->
<div class="card mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Category Management</h5>
    </div>
    <div class="card-body">
        @if(isset($allCategories) && $allCategories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Color</th>
                            <th>Documents</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allCategories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ $category->description ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge" style="background-color: {{ $category->color ?? '#667eea' }}; width: 30px; height: 20px; display: inline-block;"></span>
                                    <small class="text-muted ms-2">{{ $category->color ?? '#667eea' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $category->documents()->count() }}</span>
                                </td>
                                <td>
                                    @if($category->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-warning" onclick="editCategory({{ $category->id }}, '{{ $category->name }}', '{{ $category->description ?? '' }}', '{{ $category->color ?? '#667eea' }}', {{ $category->status }}, {{ $category->sort_order }})" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}', '{{ route('documents.category.destroy', $category) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <p class="text-muted">No categories found. Create your first category!</p>
            </div>
        @endif
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('documents.category.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="category_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_description" class="form-label">Description</label>
                        <textarea class="form-control" id="category_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category_color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="category_color" name="color" value="#667eea" title="Choose color">
                        <small class="form-text text-muted">Choose a color for this category badge</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_category_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_category_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="edit_category_color" name="color" value="#667eea" title="Choose color">
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_category_status" name="status" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_sort_order" class="form-label">Sort Order</label>
                        <input type="number" class="form-control" id="edit_category_sort_order" name="sort_order" value="0">
                        <small class="form-text text-muted">Lower numbers appear first</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Show Sweet Alert on page load if there's a success/error message
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK',
        timer: 3000,
        timerProgressBar: true,
        toast: true,
        position: 'top-end',
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        confirmButtonText: 'OK'
    });
@endif

// Delete Document with Sweet Alert
function deleteDocument(documentId, deleteUrl) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = deleteUrl;
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add method spoofing
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Delete Category with Sweet Alert
function deleteCategory(categoryId, categoryName, deleteUrl) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete category "${categoryName}"? This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = deleteUrl;
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add method spoofing
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Edit Category function
function editCategory(id, name, description, color, status, sortOrder) {
    document.getElementById('editCategoryForm').action = '{{ url("documents/category") }}/' + id;
    document.getElementById('edit_category_name').value = name;
    document.getElementById('edit_category_description').value = description || '';
    document.getElementById('edit_category_color').value = color || '#667eea';
    document.getElementById('edit_category_status').value = status;
    document.getElementById('edit_category_sort_order').value = sortOrder || 0;
}
</script>
@endsection

