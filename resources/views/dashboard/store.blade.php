@extends('layouts.app')

@section('title', 'Store & Inventory')
@section('page-title', 'Store & Inventory')

@section('content')

<style>
    .product-image {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        transition: opacity 0.3s ease;
    }
    .product-image:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
    .product-image-container {
        position: relative;
        width: 60px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        background: #fff;
    }
    .product-image-container:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transform: translateY(-2px);
        border-color: #007bff;
    }
    .product-image {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .product-image-container:hover .product-image {
        transform: scale(1.1);
    }
    .product-image-placeholder {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 8px;
    }
    .product-image-cell {
        padding: 8px !important;
        text-align: center;
    }
</style>

<!-- Sub Menu Tabs -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ ($tab ?? 'stock') == 'stock' ? 'active' : '' }}" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stock" type="button" role="tab">
            <i class="fas fa-boxes me-2"></i>Stock
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ ($tab ?? '') == 'categories' ? 'active' : '' }}" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
            <i class="fas fa-tags me-2"></i>Categories
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ ($tab ?? '') == 'sizes' ? 'active' : '' }}" id="sizes-tab" data-bs-toggle="tab" data-bs-target="#sizes" type="button" role="tab">
            <i class="fas fa-ruler me-2"></i>Sizes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ ($tab ?? '') == 'colors' ? 'active' : '' }}" id="colors-tab" data-bs-toggle="tab" data-bs-target="#colors" type="button" role="tab">
            <i class="fas fa-palette me-2"></i>Colors
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content">
    <!-- Stock Tab -->
    <div class="tab-pane fade {{ ($tab ?? 'stock') == 'stock' ? 'show active' : '' }}" id="stock" role="tabpanel">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-boxes me-2"></i>Stock Management</h6>
                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus me-1"></i>Add Product
                </button>
            </div>
            <div class="card-body">
                <!-- Search and Filter Section -->
                <form method="GET" action="{{ route('store') }}" class="mb-4">
                    <input type="hidden" name="tab" value="stock">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="search" 
                                   placeholder="Search by name, code, description..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                                @if(isset($oldCategories) && $oldCategories->count() > 0)
                                    @foreach($oldCategories as $oldCat)
                                        <option value="{{ $oldCat }}" {{ request('category') == $oldCat ? 'selected' : '' }}>
                                            {{ $oldCat }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Size</label>
                            <select class="form-select" name="size">
                                <option value="">All Sizes</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}" {{ request('size') == $size->id ? 'selected' : '' }}>
                                        {{ $size->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Color</label>
                            <select class="form-select" name="color">
                                <option value="">All Colors</option>
                                @foreach($colors as $color)
                                    <option value="{{ $color->id }}" {{ request('color') == $color->id ? 'selected' : '' }}>
                                        {{ $color->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Stock Status</label>
                            <select class="form-select" name="stock_status">
                                <option value="">All Status</option>
                                <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        @if(request('search') || request('category') || request('size') || request('color') || request('stock_status'))
                        <div class="col-md-12">
                            <a href="{{ route('store', ['tab' => 'stock']) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-times me-1"></i>Clear Filters
                            </a>
                            <small class="text-muted ms-2">
                                Showing {{ $products->count() }} result(s)
                            </small>
                        </div>
                        @endif
                    </div>
                </form>
                
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-sm table-hover">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Size</th>
                                <th>Color</th>
                                <th>Weight (kg)</th>
                                <th>Purchase Price</th>
                                <th>Selling Price</th>
                                <th>Wholesale Price</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($products) && count($products) > 0)
                                @foreach($products as $product)
                                <tr class="{{ $product->current_stock <= 0 ? 'table-warning' : '' }}">
                                    <td class="product-image-cell">
                                        @if($product->image)
                                            <div class="product-image-container">
                                                @php
                                                    $imageUrl = $product->image_url ?? route('store.product.image', ['product' => $product->id, 'v' => $product->updated_at?->timestamp ?? time()]);
                                                @endphp
                                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" 
                                                     class="product-image" 
                                                     style="cursor: pointer; position: relative; z-index: 1;" 
                                                     data-product-id="{{ $product->id }}"
                                                     onload="handleImageLoad(this);"
                                                     onerror="handleImageError(this);"
                                                     onclick="viewProductImage('{{ $imageUrl }}', '{{ $product->name }}')">
                                                <div class="bg-light d-flex align-items-center justify-content-center product-image-placeholder" style="width: 60px; height: 60px; display: none; position: absolute; top: 0; left: 0; z-index: 0;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="product-image-container" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                                                <div class="d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-image text-muted" style="font-size: 20px;"></i>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        <br><small class="text-muted">{{ $product->product_code }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $product->productCategory->name ?? ($product->category ?? 'N/A') }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $product->productSize->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($product->productColor)
                                            <span class="badge" style="background-color: {{ $product->productColor->color_code ?? '#6c757d' }}">
                                                {{ $product->productColor->name }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $product->weight ? number_format($product->weight, 3) : 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($product->purchase_price, 2) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">{{ number_format($product->selling_price, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if($product->wholesale_price)
                                            <strong class="text-info">{{ number_format($product->wholesale_price, 2) }}</strong>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $product->current_stock > 0 ? 'success' : 'danger' }}">
                                            {{ $product->current_stock }}
                                        </span>
                                    </td>
                                    <td><small>{{ $product->unit }}</small></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-info" onclick="viewProduct({{ $product->id }})" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" onclick="editProduct({{ $product->id }})" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="adjustStock({{ $product->id }}, '{{ $product->name }}', {{ $product->current_stock }}, {{ $product->weight ?? 0 }})" title="Stock">
                                                <i class="fas fa-boxes"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
            </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>No products found. Please add new products.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
        </div>
    </div>
            </div>
        </div>

    <!-- Categories Tab -->
    <div class="tab-pane fade {{ ($tab ?? '') == 'categories' ? 'show active' : '' }}" id="categories" role="tabpanel">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-tags me-2"></i>Categories Management</h6>
                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fas fa-plus me-1"></i>Add Category
                </button>
    </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Products Count</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td><strong>{{ $category->name }}</strong></td>
                                    <td><small>{{ $category->description ?? 'N/A' }}</small></td>
                                    <td><span class="badge bg-primary">{{ $category->products->count() }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $category->is_active ? 'success' : 'danger' }}">
                                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editCategory({{ $category->id }}, '{{ $category->name }}', '{{ $category->description ?? '' }}', {{ $category->is_active ? 'true' : 'false' }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteProductCategory({{ $category->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>No categories found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>

    <!-- Sizes Tab -->
    <div class="tab-pane fade {{ ($tab ?? '') == 'sizes' ? 'show active' : '' }}" id="sizes" role="tabpanel">
        <div class="card">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-ruler me-2"></i>Sizes Management</h6>
                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addSizeModal">
                    <i class="fas fa-plus me-1"></i>Add Size
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Products Count</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sizes as $size)
                                <tr>
                                    <td>{{ $size->id }}</td>
                                    <td><strong>{{ $size->name }}</strong></td>
                                    <td><small>{{ $size->description ?? 'N/A' }}</small></td>
                                    <td><span class="badge bg-primary">{{ $size->products->count() }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $size->is_active ? 'success' : 'danger' }}">
                                            {{ $size->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editSize({{ $size->id }}, '{{ $size->name }}', '{{ $size->description ?? '' }}', {{ $size->is_active ? 'true' : 'false' }})">
                                            <i class="fas fa-edit"></i>
                    </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteProductSize({{ $size->id }})">
                                            <i class="fas fa-trash"></i>
                    </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>No sizes found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>

    <!-- Colors Tab -->
    <div class="tab-pane fade {{ ($tab ?? '') == 'colors' ? 'show active' : '' }}" id="colors" role="tabpanel">
<div class="card">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-palette me-2"></i>Colors Management</h6>
                <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#addColorModal">
                    <i class="fas fa-plus me-1"></i>Add Color
                </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Color</th>
                                <th>Description</th>
                                <th>Products Count</th>
                                <th>Status</th>
                                <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                            @forelse($colors as $color)
                                <tr>
                                    <td>{{ $color->id }}</td>
                                    <td><strong>{{ $color->name }}</strong></td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $color->color_code ?? '#6c757d' }}; min-width: 60px;">
                                            {{ $color->color_code ?? 'N/A' }}
                                </span>
                            </td>
                                    <td><small>{{ $color->description ?? 'N/A' }}</small></td>
                                    <td><span class="badge bg-primary">{{ $color->products->count() }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $color->is_active ? 'success' : 'danger' }}">
                                            {{ $color->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editColor({{ $color->id }}, '{{ $color->name }}', '{{ $color->color_code ?? '' }}', '{{ $color->description ?? '' }}', {{ $color->is_active ? 'true' : 'false' }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteProductColor({{ $color->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>No colors found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addProductForm" action="{{ route('store.product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Code</label>
                            <input type="text" class="form-control" name="product_code" placeholder="Auto-generated">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" id="add_category_id">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Size</label>
                            <select class="form-select" name="size_id" id="add_size_id">
                                <option value="">Select Size</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Color</label>
                            <select class="form-select" name="color_id" id="add_color_id">
                                <option value="">Select Color</option>
                                @foreach($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" step="0.001" class="form-control" name="weight" placeholder="0.000">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unit <span class="text-danger">*</span></label>
                            <select class="form-select" name="unit" required>
                                <option value="pcs">PCS</option>
                                <option value="kg">KG</option>
                                <option value="liter">Liter</option>
                                <option value="box">Box</option>
                                <option value="pack">Pack</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Purchase Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="purchase_price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Selling Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="selling_price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Wholesale Price</label>
                            <input type="number" step="0.01" class="form-control" name="wholesale_price" placeholder="0.00">
                            <small class="text-muted">Price for bulk sales</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image" id="productImageInput" accept="image/*" onchange="previewProductImage(this)">
                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addProductSubmitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body" id="editProductContent">
                    <!-- Form content will be loaded here by JavaScript -->
                        </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                        </div>
            </form>
                        </div>
    </div>
</div>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adjust Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="adjustStockForm" action="{{ route('store.stock.adjust') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" id="stock_product_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control" id="stock_product_name" readonly>
                        <small class="text-muted">Current Stock: <span id="stock_current_stock">0</span> | Unit Weight: <span id="stock_unit_weight">0</span> kg</small>
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="type" id="stock_type" required>
                            <option value="in">Stock In</option>
                            <option value="out">Stock Out</option>
                            <option value="adjustment">Adjustment</option>
                            </select>
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" name="quantity" id="stock_quantity" required min="0" oninput="calculateTotalWeight()">
                        <small class="text-muted">Total Weight: <span id="stock_total_weight">0.000</span> kg</small>
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Total Weight (kg)</label>
                        <input type="number" step="0.001" class="form-control" name="weight" id="stock_weight" placeholder="Auto calculated">
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" id="stock_notes" rows="3"></textarea>
                        </div>
                        </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                        </div>
            </form>
                        </div>
                        </div>
</div>

<!-- Add/Edit Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="categoryForm" action="{{ route('store.product-category.store') }}" method="POST">
                @csrf
                <div id="categoryMethodInput"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="category_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="category_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                            <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="category_is_active" checked>
                            <label class="form-check-label" for="category_is_active">Active</label>
                            </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add/Edit Size Modal -->
<div class="modal fade" id="addSizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sizeModalTitle">Add Size</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="sizeForm" action="{{ route('store.product-size.store') }}" method="POST">
                @csrf
                <div id="sizeMethodInput"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Size Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="size_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="size_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="size_is_active" checked>
                            <label class="form-check-label" for="size_is_active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Product Modal -->
<div class="modal fade" id="viewProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewProductContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Product Image Modal -->
<!-- View Product Image Modal -->
<div class="modal fade" id="viewProductImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewImageTitle">
                    <i class="fas fa-image me-2"></i>Product Image
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4" style="background: #f8f9fa;">
                <div style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: inline-block; max-width: 100%;">
                    <img id="viewProductImageSrc" src="" alt="" class="img-fluid" style="max-height: 600px; width: auto; display: block;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Color Modal -->
<div class="modal fade" id="addColorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="colorModalTitle">Add Color</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="colorForm" action="{{ route('store.product-color.store') }}" method="POST">
                @csrf
                <div id="colorMethodInput"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Color Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="color_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color Code (Hex) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="color" class="form-control form-control-color" id="color_picker" onchange="updateColorCode()">
                            <input type="text" class="form-control" name="color_code" id="color_code" placeholder="#000000" maxlength="7" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="color_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="color_is_active" checked>
                            <label class="form-check-label" for="color_is_active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let productsData = @json($productsData ?? []);
let unitWeight = 0;
let categoriesData = @json($categories);
let sizesData = @json($sizes);
let colorsData = @json($colors);

// Handle Image Load Success
function handleImageLoad(img) {
    // Force image to be visible
    img.style.display = 'block';
    img.style.visibility = 'visible';
    img.style.opacity = '1';
    
    const placeholder = img.nextElementSibling;
    if (placeholder && placeholder.classList.contains('product-image-placeholder')) {
        placeholder.style.display = 'none';
    }
}

// Handle Image Error
function handleImageError(img) {
    img.style.display = 'none';
    const placeholder = img.nextElementSibling;
    if (placeholder && placeholder.classList.contains('product-image-placeholder')) {
        placeholder.style.display = 'flex';
    }
}

// Fix all product images on page load
document.addEventListener('DOMContentLoaded', function() {
    const productImages = document.querySelectorAll('.product-image');
    productImages.forEach(img => {
        // Force image to be visible initially
        img.style.display = 'block';
        img.style.visibility = 'visible';
        img.style.opacity = '1';
        
        // If image is already loaded, show it and hide placeholder
        if (img.complete && img.naturalHeight !== 0) {
            handleImageLoad(img);
        } else if (img.complete && img.naturalHeight === 0) {
            // Image failed to load
            handleImageError(img);
        }
        
        // Add error handler
        img.addEventListener('error', function() {
            handleImageError(this);
        });
        
        // Add load handler for images that load after DOM is ready
        img.addEventListener('load', function() {
            handleImageLoad(this);
        });
    });
});

// Also run immediately in case DOM is already loaded
(function() {
    if (document.readyState === 'loading') {
        return; // Wait for DOMContentLoaded
    }
    // DOM already loaded, run immediately
    const productImages = document.querySelectorAll('.product-image');
    productImages.forEach(img => {
        img.style.display = 'block';
        img.style.visibility = 'visible';
        img.style.opacity = '1';
        if (img.complete && img.naturalHeight !== 0) {
            handleImageLoad(img);
        }
    });
})();

// Preview Product Image on Upload
function previewProductImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Preview Edit Product Image
function previewEditProductImage(input) {
    const preview = document.getElementById('editImagePreview');
    const previewImg = document.getElementById('editPreviewImg');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// View Product Image
function viewProductImage(imageSrc, productName) {
    document.getElementById('viewImageTitle').textContent = productName + ' - Image';
    document.getElementById('viewProductImageSrc').src = imageSrc;
    document.getElementById('viewProductImageSrc').alt = productName;
    const modal = new bootstrap.Modal(document.getElementById('viewProductImageModal'));
    modal.show();
}

// View Product Details
function viewProduct(productId) {
    const product = productsData.find(p => p.id === productId);
    if (!product) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Product not found'
        });
        return;
    }
    
    let imageHtml = '';
    if (product.image_url) {
        imageHtml = `<img src="${product.image_url}" alt="${product.name}" class="img-fluid rounded mb-3" style="max-height: 200px;" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%23f0f0f0%27/%3E%3Ctext x=%2750%25%27 y=%2750%25%27 dominant-baseline=%27middle%27 text-anchor=%27middle%27 fill=%27%23999%27%3ENo Image%3C/text%3E%3C/svg%3E';">`;
    } else {
        imageHtml = '<div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" style="height: 200px;"><i class="fas fa-image fa-3x text-muted"></i></div>';
    }
    
    const categoryName = (product.product_category && product.product_category.name) ? product.product_category.name : (product.category || 'N/A');
    const sizeName = (product.product_size && product.product_size.name) ? product.product_size.name : 'N/A';
    const colorName = (product.product_color && product.product_color.name) ? product.product_color.name : 'N/A';
    
    const html = `
        <div class="row">
            <div class="col-md-4">
                ${imageHtml}
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th width="40%">Product Code</th><td>${product.product_code || 'N/A'}</td></tr>
                    <tr><th>Product Name</th><td><strong>${product.name}</strong></td></tr>
                    <tr><th>Description</th><td>${product.description || 'N/A'}</td></tr>
                    <tr><th>Category</th><td><span class="badge bg-info">${categoryName}</span></td></tr>
                    <tr><th>Size</th><td><span class="badge bg-secondary">${sizeName}</span></td></tr>
                    <tr><th>Color</th><td><span class="badge bg-secondary">${colorName}</span></td></tr>
                    <tr><th>Weight</th><td>${product.weight ? product.weight + ' kg' : 'N/A'}</td></tr>
                    <tr><th>Unit</th><td>${product.unit || 'N/A'}</td></tr>
                    <tr><th>Purchase Price</th><td><strong>${parseFloat(product.purchase_price || 0).toFixed(2)}</strong></td></tr>
                    <tr><th>Selling Price</th><td><strong class="text-success">${parseFloat(product.selling_price || 0).toFixed(2)}</strong></td></tr>
                    <tr><th>Wholesale Price</th><td><strong class="text-info">${product.wholesale_price ? parseFloat(product.wholesale_price).toFixed(2) : 'N/A'}</strong></td></tr>
                    <tr><th>Current Stock</th><td><span class="badge bg-${product.current_stock > 0 ? 'success' : 'danger'}">${product.current_stock}</span></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-${product.is_active ? 'success' : 'danger'}">${product.is_active ? 'Active' : 'Inactive'}</span></td></tr>
                </table>
            </div>
        </div>
    `;
    
    document.getElementById('viewProductContent').innerHTML = html;
    const modal = new bootstrap.Modal(document.getElementById('viewProductModal'));
    modal.show();
}

// Edit Product
function editProduct(productId) {
    const product = productsData.find(p => p.id === productId);
    if (!product) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Product not found'
        });
        return;
    }
    
    // Set form action
    document.getElementById('editProductForm').action = `/store/product/${productId}`;
    
    // Create form HTML
    const formHtml = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Code</label>
                <input type="text" class="form-control" name="product_code" value="${product.product_code || ''}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="${product.name || ''}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id" id="edit_category_id">
                    <option value="">Select Category</option>
                    ${categoriesData.map(cat => `<option value="${cat.id}" ${product.category_id == cat.id ? 'selected' : ''}>${cat.name}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Size</label>
                <select class="form-select" name="size_id" id="edit_size_id">
                    <option value="">Select Size</option>
                    ${sizesData.map(size => `<option value="${size.id}" ${product.size_id == size.id ? 'selected' : ''}>${size.name}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Color</label>
                <select class="form-select" name="color_id" id="edit_color_id">
                    <option value="">Select Color</option>
                    ${colorsData.map(color => `<option value="${color.id}" ${product.color_id == color.id ? 'selected' : ''}>${color.name}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Weight (kg)</label>
                <input type="number" step="0.001" class="form-control" name="weight" value="${product.weight || ''}" placeholder="0.000">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Unit <span class="text-danger">*</span></label>
                <select class="form-select" name="unit" required>
                    <option value="pcs" ${product.unit == 'pcs' ? 'selected' : ''}>PCS</option>
                    <option value="kg" ${product.unit == 'kg' ? 'selected' : ''}>KG</option>
                    <option value="liter" ${product.unit == 'liter' ? 'selected' : ''}>Liter</option>
                    <option value="box" ${product.unit == 'box' ? 'selected' : ''}>Box</option>
                    <option value="pack" ${product.unit == 'pack' ? 'selected' : ''}>Pack</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Purchase Price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control" name="purchase_price" value="${product.purchase_price || ''}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Selling Price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control" name="selling_price" value="${product.selling_price || ''}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Wholesale Price</label>
                <input type="number" step="0.01" class="form-control" name="wholesale_price" value="${product.wholesale_price || ''}" placeholder="0.00">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file" class="form-control" name="image" id="editProductImageInput" accept="image/*" onchange="previewEditProductImage(this)">
                ${product.image_url ? `
                    <div class="mt-2">
                        <small class="text-muted d-block mb-2">Current Image:</small>
                        <img src="${product.image_url}" alt="Current" class="img-thumbnail" style="max-width: 150px; max-height: 150px; object-fit: cover;" onerror="this.style.display='none'">
                    </div>
                ` : ''}
                <div id="editImagePreview" class="mt-2" style="display: none;">
                    <small class="text-muted d-block mb-2">New Image Preview:</small>
                    <img id="editPreviewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px; object-fit: cover;">
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3">${product.description || ''}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" ${product.is_active ? 'checked' : ''}>
                    <label class="form-check-label" for="edit_is_active">Active</label>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('editProductContent').innerHTML = formHtml;
    const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    modal.show();
}

// Delete Product
function deleteProduct(productId, productName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete the product "${productName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/store/product/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                return response.text().then(text => {
                    // If not JSON, still reload (for redirect responses)
                    if (response.redirected) {
                        window.location.href = response.url;
                        return;
                    }
                    throw new Error(text);
                });
            })
            .then(data => {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
                    text: 'Product deleted successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            })
            .catch(error => {
                console.error('Error:', error);
                // If redirect happened, just reload
                if (window.location.pathname.includes('/store')) {
                    window.location.reload();
                    return;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete product'
                });
            });
        }
    });
}

// Stock Adjustment Functions
function adjustStock(productId, productName, currentStock, weight = 0) {
    document.getElementById('stock_product_id').value = productId;
    document.getElementById('stock_product_name').value = productName;
    document.getElementById('stock_current_stock').textContent = currentStock;
    document.getElementById('stock_unit_weight').textContent = weight || 0;
    unitWeight = weight || 0;
    document.getElementById('stock_quantity').value = '';
    document.getElementById('stock_weight').value = '';
    document.getElementById('stock_notes').value = '';
    document.getElementById('stock_type').value = 'in';
    document.getElementById('stock_total_weight').textContent = '0.000';
    const modal = new bootstrap.Modal(document.getElementById('adjustStockModal'));
    modal.show();
}

function calculateTotalWeight() {
    const quantity = parseFloat(document.getElementById('stock_quantity').value) || 0;
    const totalWeight = quantity * unitWeight;
    document.getElementById('stock_total_weight').textContent = totalWeight.toFixed(3);
    document.getElementById('stock_weight').value = totalWeight > 0 ? totalWeight.toFixed(3) : '';
}

// Category Management
function editCategory(id, name, description, isActive) {
    document.getElementById('categoryModalTitle').textContent = 'Edit Category';
    document.getElementById('categoryForm').action = `{{ url('/store/product-category') }}/${id}`;
    document.getElementById('categoryMethodInput').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('category_name').value = name;
    document.getElementById('category_description').value = description;
    document.getElementById('category_is_active').checked = isActive;
    const modal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
    modal.show();
}

function deleteProductCategory(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'If you delete this category, the category will be removed from all products using it.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/store/product-category/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
                        text: 'Category deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to delete category'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete category'
                });
            });
        }
    });
}

// Size Management
function editSize(id, name, description, isActive) {
    document.getElementById('sizeModalTitle').textContent = 'Edit Size';
    document.getElementById('sizeForm').action = `{{ url('/store/product-size') }}/${id}`;
    document.getElementById('sizeMethodInput').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('size_name').value = name;
    document.getElementById('size_description').value = description;
    document.getElementById('size_is_active').checked = isActive;
    const modal = new bootstrap.Modal(document.getElementById('addSizeModal'));
    modal.show();
}

function deleteProductSize(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'If you delete this size, the size will be removed from all products using it.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/store/product-size/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
                        text: 'Size deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
                        text: data.message || 'Failed to delete size'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete size'
                });
            });
        }
    });
}

// Color Management
function editColor(id, name, colorCode, description, isActive) {
    document.getElementById('colorModalTitle').textContent = 'Edit Color';
    document.getElementById('colorForm').action = `{{ url('/store/product-color') }}/${id}`;
    document.getElementById('colorMethodInput').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('color_name').value = name;
    document.getElementById('color_code').value = colorCode || '#000000';
    if (colorCode) {
        document.getElementById('color_picker').value = colorCode;
    }
    document.getElementById('color_description').value = description;
    document.getElementById('color_is_active').checked = isActive;
    const modal = new bootstrap.Modal(document.getElementById('addColorModal'));
    modal.show();
}

function deleteProductColor(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'If you delete this color, the color will be removed from all products using it.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/store/product-color/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Color deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to delete color'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete color'
                });
            });
        }
    });
}

function updateColorCode() {
    document.getElementById('color_code').value = document.getElementById('color_picker').value;
}

// Form submissions
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const methodInput = form.querySelector('input[name="_method"]');
    const isUpdate = methodInput && methodInput.value === 'PUT';
    let action = form.action || '{{ route("store.product-category.store") }}';
    
    // Ensure we're not posting to /store
    if (action.includes('/store') && !action.includes('/store/product-category')) {
        action = '{{ route("store.product-category.store") }}';
    }
    
    fetch(action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok && response.status === 422) {
            return response.json().then(data => {
                throw new Error(data.message || 'Validation error');
            });
        }
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Category saved successfully',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else if (data) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Failed to save category'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to save category'
        });
    });
});

document.getElementById('sizeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const methodInput = form.querySelector('input[name="_method"]');
    const isUpdate = methodInput && methodInput.value === 'PUT';
    let action = form.action || '{{ route("store.product-size.store") }}';
    
    // Ensure we're not posting to /store
    if (action.includes('/store') && !action.includes('/store/product-size')) {
        action = '{{ route("store.product-size.store") }}';
    }
    
    fetch(action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok && response.status === 422) {
            return response.json().then(data => {
                throw new Error(data.message || 'Validation error');
            });
        }
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Size saved successfully',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else if (data) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Failed to save size'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to save size'
        });
    });
});

document.getElementById('colorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const methodInput = form.querySelector('input[name="_method"]');
    const isUpdate = methodInput && methodInput.value === 'PUT';
    let action = form.action || '{{ route("store.product-color.store") }}';
    
    // Ensure we're not posting to /store
    if (action.includes('/store') && !action.includes('/store/product-color')) {
        action = '{{ route("store.product-color.store") }}';
    }
    
    fetch(action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok && response.status === 422) {
            return response.json().then(data => {
                throw new Error(data.message || 'Validation error');
            });
        }
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Color saved successfully',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else if (data) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Failed to save color'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
    Swal.fire({
        icon: 'error',
        title: 'Error!',
            text: error.message || 'Failed to save color'
        });
    });
});

// Reset modals when closed
document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryModalTitle').textContent = 'Add Category';
    document.getElementById('categoryForm').action = '{{ route("store.product-category.store") }}';
    document.getElementById('categoryMethodInput').innerHTML = '';
});

document.getElementById('addSizeModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('sizeForm').reset();
    document.getElementById('sizeModalTitle').textContent = 'Add Size';
    document.getElementById('sizeForm').action = '{{ route("store.product-size.store") }}';
    document.getElementById('sizeMethodInput').innerHTML = '';
});

document.getElementById('addColorModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('colorForm').reset();
    document.getElementById('colorModalTitle').textContent = 'Add Color';
    document.getElementById('colorForm').action = '{{ route("store.product-color.store") }}';
    document.getElementById('colorMethodInput').innerHTML = '';
    document.getElementById('color_picker').value = '#000000';
    document.getElementById('color_code').value = '';
});

// Handle Edit Product Form Submission
document.getElementById('editProductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (response.ok) {
            return response;
        }
        return response.json().then(data => {
            if (data.errors) {
                let errorMessages = [];
                for (let field in data.errors) {
                    errorMessages.push(data.errors[field][0]);
                }
                throw new Error(errorMessages.join('\n'));
            }
            throw new Error(data.message || 'An error occurred');
        });
    })
    .then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Product updated successfully!',
        confirmButtonText: 'OK',
            timer: 2000,
        timerProgressBar: true
        }).then(() => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
            modal.hide();
            window.location.reload();
    });
    })
    .catch(error => {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
            text: error.message || 'Failed to update product',
        confirmButtonText: 'OK'
    });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// Handle Edit Product Form Submission
if (document.getElementById('editProductForm')) {
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (response.ok || response.redirected) {
                return { success: true };
            }
            return response.json().then(data => {
                if (data.errors) {
                    let errorMessages = [];
                    for (let field in data.errors) {
                        errorMessages.push(data.errors[field][0]);
                    }
                    throw new Error(errorMessages.join('\n'));
                }
                throw new Error(data.message || 'An error occurred');
            });
        })
        .then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Product updated successfully!',
                confirmButtonText: 'OK',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
                if (modal) modal.hide();
                window.location.reload();
            });
        })
        .catch(error => {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
                text: error.message || 'Failed to update product',
        confirmButtonText: 'OK'
    });
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        });
    });
}

// Handle Add Product Form Submission with AJAX
document.getElementById('addProductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('addProductSubmitBtn');
    const originalBtnText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        return response.json().then(data => {
            if (!response.ok) {
                if (data.errors) {
                    let errorMessages = [];
                    for (let field in data.errors) {
                        errorMessages.push(data.errors[field][0]);
                    }
                    throw new Error(errorMessages.join('\n'));
                }
                throw new Error(data.message || 'An error occurred');
            }
            return data;
        }).catch(error => {
            if (response.ok) {
                return { success: true, message: 'Product added successfully!' };
            }
            throw error;
        });
    })
    .then(data => {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: data.message || 'Product added successfully!',
            confirmButtonText: 'OK',
            timer: 2000,
            timerProgressBar: true
        }).then(() => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
            modal.hide();
            form.reset();
            window.location.reload();
        });
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to add product',
            confirmButtonText: 'OK'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// Handle Stock Adjustment Form Submission
document.getElementById('adjustStockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('adjustStockModal')).hide();
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Stock updated successfully',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Failed to update stock'
            });
    submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Failed to update stock'
        });
    submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// Show SweetAlert on page load if there's a success/error message
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK',
        timer: 3000,
        timerProgressBar: true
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
</script>
@endsection



