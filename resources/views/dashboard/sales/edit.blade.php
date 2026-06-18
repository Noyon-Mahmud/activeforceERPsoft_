@extends('layouts.app')

@section('title', 'Edit Sale')
@section('page-title', 'Edit Sale')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
    }
    
    .sales-create-container {
        padding: 20px 0;
    }
    
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .card-header {
        border: 2px solid #005BAA;
        border-radius: 5px 5px 0 0 !important;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important;
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
        color: white;
        padding: 20px 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
    }
    .card-header:hover {
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    
    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .invoice-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .invoice-item:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }
    
    .total-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 25px;
        border-radius: 12px;
        border: 2px solid #dee2e6;
    }
    
    .total-amount {
        font-size: 2rem;
        font-weight: 800;
        color: #667eea;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn {
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
    }
</style>

<div class="sales-create-container">
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('sales') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Sales List
            </a>
        </div>
    </div>

    <form action="{{ route('sales.update', $invoice) }}" method="POST" id="salesForm">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Customer Information -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="customer_name" value="{{ $invoice->customer_name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="customer_phone" value="{{ $invoice->customer_phone }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="customer_email" value="{{ $invoice->customer_email }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="customer_address" rows="3">{{ $invoice->customer_address }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Attention</label>
                            <input type="text" class="form-control" name="attention" value="{{ $invoice->attention ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Invoice Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Invoice Number</label>
                            <input type="text" class="form-control" value="{{ $invoice->invoice_number }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="invoice_date" value="{{ $invoice->invoice_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">PO No</label>
                            <input type="text" class="form-control" name="po_no" value="{{ $invoice->po_no ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">PO Date</label>
                            <input type="date" class="form-control" name="po_date" value="{{ $invoice->po_date ? $invoice->po_date->format('Y-m-d') : '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <input type="text" class="form-control" name="item_name" value="{{ $invoice->item_name ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="payment_status" required>
                                <option value="pending" {{ $invoice->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="partial" {{ $invoice->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                                <option value="paid" {{ $invoice->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method">
                                <option value="">Select Method</option>
                                <option value="Cash" {{ $invoice->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Bank" {{ $invoice->payment_method == 'Bank' ? 'selected' : '' }}>Bank</option>
                                <option value="Card" {{ $invoice->payment_method == 'Card' ? 'selected' : '' }}>Card</option>
                                <option value="Mobile Banking" {{ $invoice->payment_method == 'Mobile Banking' ? 'selected' : '' }}>Mobile Banking</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3">{{ $invoice->notes }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Summary -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Total Summary</h5>
                    </div>
                    <div class="card-body total-section">
                        <div class="mb-3">
                            <label class="form-label">Subtotal</label>
                            <div class="h4 text-secondary" id="subtotalDisplay">৳{{ number_format($invoice->subtotal, 2) }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Discount</label>
                            <input type="number" step="0.01" class="form-control" name="discount" id="invoiceDiscount" value="{{ $invoice->discount }}" min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tax</label>
                            <input type="number" step="0.01" class="form-control" name="tax" id="invoiceTax" value="{{ $invoice->tax }}" min="0">
                        </div>
                        <hr>
                        <div class="mb-0">
                            <label class="form-label text-primary">Total Amount</label>
                            <div class="total-amount" id="invoiceTotal">৳{{ number_format($invoice->total, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Section -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Edit Products</h5>
            </div>
            <div class="card-body">
                @if(count($products) == 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>No products available!</strong> Please add products in <a href="{{ route('store') }}">Store & Inventory</a> first.
                    </div>
                @endif
                <div id="invoiceItems">
                    <!-- Items will be added here -->
                </div>
                <button type="button" class="btn btn-success mt-3" id="addInvoiceItem" {{ count($products) == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-plus me-2"></i>Add Product
                </button>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="row mt-4">
            <div class="col-12 text-end">
                <a href="{{ route('sales') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Sale
                </button>
            </div>
        </div>
    </form>
</div>

<script>
let itemIndex = 0;
const productsData = @json($products ?? []);
const existingItems = @json($existingItems ?? []);

// Debug: Check if products are loaded
console.log('Products loaded:', productsData);
console.log('Existing items:', existingItems);

// Validate productsData
if (!Array.isArray(productsData) || productsData.length === 0) {
    console.warn('No products found! Please add products in Store & Inventory.');
}

function addInvoiceItem(productId = null, quantity = null, unitPrice = null, priceType = 'selling') {
    const itemsContainer = document.getElementById('invoiceItems');
    const newItem = document.createElement('div');
    newItem.className = 'invoice-item';
    newItem.setAttribute('data-index', itemIndex);
    
    // Find product data if productId is provided
    let selectedProduct = null;
    if (productId) {
        selectedProduct = productsData.find(p => p.id == productId);
    }
    
    const selectedValue = productId ? productId : '';
    const quantityValue = quantity ? quantity : '';
    const unitPriceValue = unitPrice ? unitPrice : '';
    const priceTypeValue = priceType || 'selling';
    
    newItem.innerHTML = `
        <div class="row align-items-end">
            <div class="col-md-5 mb-2">
                <label class="form-label">Product <span class="text-danger">*</span></label>
                <select class="form-select product-select" name="items[${itemIndex}][product_id]" required>
                    <option value="">Select Product</option>
                    ${(productsData && Array.isArray(productsData) && productsData.length > 0) ? productsData.map(product => {
                        const productName = product.name || 'N/A';
                        const productCode = product.product_code || 'N/A';
                        const stock = product.current_stock || 0;
                        const unit = product.unit || 'pcs';
                        const isSelected = product.id == productId ? 'selected' : '';
                        return `<option value="${product.id || ''}" 
                                data-selling-price="${product.selling_price || 0}" 
                                data-wholesale-price="${product.wholesale_price || product.selling_price || 0}" 
                                data-stock="${stock}"
                                data-unit="${unit}"
                                data-category="${product.category || 'N/A'}"
                                ${isSelected}>
                            ${productName} (${productCode}) - Stock: ${stock} ${unit}
                        </option>`;
                    }).join('') : '<option value="" disabled>No products available. Please add products first.</option>'}
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                <input type="number" class="form-control quantity" name="items[${itemIndex}][quantity]" placeholder="0" min="1" value="${quantityValue}" required>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Price Type</label>
                <select class="form-select price-type" name="items[${itemIndex}][price_type]">
                    <option value="selling" ${priceTypeValue === 'selling' ? 'selected' : ''}>Retail</option>
                    <option value="wholesale" ${priceTypeValue === 'wholesale' ? 'selected' : ''}>Wholesale</option>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Unit Price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control unit-price" name="items[${itemIndex}][unit_price]" placeholder="0.00" value="${unitPriceValue}" required>
            </div>
            <div class="col-md-1 mb-2">
                <label class="form-label">Total</label>
                <input type="text" class="form-control item-total" readonly placeholder="0.00" value="${(quantityValue && unitPriceValue) ? (parseFloat(quantityValue) * parseFloat(unitPriceValue)).toFixed(2) : '0.00'}">
            </div>
        </div>
    `;
    
    itemsContainer.appendChild(newItem);
    attachItemEvents(newItem);
    itemIndex++;
}

function attachItemEvents(item) {
    const productSelect = item.querySelector('.product-select');
    const quantityInput = item.querySelector('.quantity');
    const unitPriceInput = item.querySelector('.unit-price');
    const totalInput = item.querySelector('.item-total');
    const priceTypeSelect = item.querySelector('.price-type');

    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const sellingPrice = parseFloat(selectedOption.dataset.sellingPrice) || 0;
        const wholesalePrice = parseFloat(selectedOption.dataset.wholesalePrice) || sellingPrice;
        const stock = parseInt(selectedOption.dataset.stock) || 0;
        const unit = selectedOption.dataset.unit || 'pcs';
        
        if (priceTypeSelect.value === 'wholesale' && wholesalePrice) {
            unitPriceInput.value = wholesalePrice.toFixed(2);
        } else {
            unitPriceInput.value = sellingPrice.toFixed(2);
        }
        
        quantityInput.setAttribute('max', stock);
        calculateItemTotal(item);
    });

    priceTypeSelect.addEventListener('change', function() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        if (!selectedOption.value) return;
        
        const sellingPrice = parseFloat(selectedOption.dataset.sellingPrice) || 0;
        const wholesalePrice = parseFloat(selectedOption.dataset.wholesalePrice) || sellingPrice;
        
        if (this.value === 'wholesale' && wholesalePrice) {
            unitPriceInput.value = wholesalePrice.toFixed(2);
        } else {
            unitPriceInput.value = sellingPrice.toFixed(2);
        }
        calculateItemTotal(item);
    });

    quantityInput.addEventListener('input', function() {
        const stock = parseInt(productSelect.options[productSelect.selectedIndex].dataset.stock) || 0;
        if (this.value > stock) {
            Swal.fire({
                icon: 'warning',
                title: 'Insufficient Stock!',
                text: `Maximum available: ${stock} ${productSelect.options[productSelect.selectedIndex].dataset.unit || 'pcs'}`,
                confirmButtonText: 'OK'
            });
            this.value = stock;
        }
        calculateItemTotal(item);
    });

    unitPriceInput.addEventListener('input', calculateItemTotal);

    // Add remove button functionality
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-danger btn-sm mt-2';
    removeBtn.innerHTML = '<i class="fas fa-trash me-1"></i>Remove';
    removeBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to remove this product?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Remove',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                item.remove();
                calculateInvoiceTotal();
            }
        });
    });
    item.querySelector('.row').appendChild(removeBtn);
}

function calculateItemTotal(item) {
    const quantity = parseFloat(item.querySelector('.quantity').value) || 0;
    const unitPrice = parseFloat(item.querySelector('.unit-price').value) || 0;
    const total = quantity * unitPrice;
    item.querySelector('.item-total').value = total.toFixed(2);
    calculateInvoiceTotal();
}

function calculateInvoiceTotal() {
    let subtotal = 0;
    document.querySelectorAll('.invoice-item').forEach(item => {
        const total = parseFloat(item.querySelector('.item-total').value) || 0;
        subtotal += total;
    });

    const discount = parseFloat(document.getElementById('invoiceDiscount').value) || 0;
    const tax = parseFloat(document.getElementById('invoiceTax').value) || 0;
    const total = subtotal - discount + tax;

    document.getElementById('subtotalDisplay').textContent = '৳' + subtotal.toFixed(2);
    document.getElementById('invoiceTotal').textContent = '৳' + total.toFixed(2);
}

document.getElementById('addInvoiceItem').addEventListener('click', function() {
    addInvoiceItem();
});

document.getElementById('invoiceDiscount').addEventListener('input', calculateInvoiceTotal);
document.getElementById('invoiceTax').addEventListener('input', calculateInvoiceTotal);

// Load existing items
if (existingItems && Array.isArray(existingItems) && existingItems.length > 0) {
    existingItems.forEach(item => {
        addInvoiceItem(item.id, item.quantity, item.unit_price, item.price_type);
    });
} else if (productsData && Array.isArray(productsData) && productsData.length > 0) {
    // If no existing items, add one empty item
    addInvoiceItem();
}

// Calculate initial total
setTimeout(calculateInvoiceTotal, 100);

// Form validation and submission with SweetAlert
document.getElementById('salesForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const items = document.querySelectorAll('.invoice-item');
    if (items.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Please add at least one product'
        });
        return false;
    }
    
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
            return response.json();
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
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Sales invoice updated successfully!',
                confirmButtonText: 'OK',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = data.redirect || '{{ route("sales") }}';
            });
        } else {
            throw new Error(data.message || 'Failed to update invoice');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to update sales invoice',
            confirmButtonText: 'OK'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});
</script>
@endsection

