@extends('layouts.app')

@section('title', 'Edit Invoice')
@section('page-title', 'Edit Invoice')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Invoice - {{ $invoiceGenerator->invoice_no }}</h4>
                <a href="{{ route('generator.invoice') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
            <div class="card-body">
                <form id="invoiceForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Section 1: Invoice & Bill To Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Invoice Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="invoice_no" id="invoice_no" value="{{ $invoiceGenerator->invoice_no }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Invoice Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-lg" name="invoice_date" id="invoice_date" value="{{ $invoiceGenerator->invoice_date->format('Y-m-d') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <select class="form-select form-select-lg" name="status" id="status">
                                            <option value="draft" {{ $invoiceGenerator->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="generated" {{ $invoiceGenerator->status == 'generated' ? 'selected' : '' }}>Generated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Bill To</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="bill_to_name" id="bill_to_name" value="{{ $invoiceGenerator->bill_to_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Address</label>
                                        <textarea class="form-control" name="bill_to_address" id="bill_to_address" rows="4">{{ $invoiceGenerator->bill_to_address }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Attention</label>
                                        <input type="text" class="form-control form-control-lg" name="attention" id="attention" value="{{ $invoiceGenerator->attention }}">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">PO No</label>
                                            <input type="text" class="form-control form-control-lg" name="po_no" id="po_no" value="{{ $invoiceGenerator->po_no }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">PO Date</label>
                                            <input type="date" class="form-control form-control-lg" name="po_date" id="po_date" value="{{ $invoiceGenerator->po_date ? $invoiceGenerator->po_date->format('Y-m-d') : '' }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Item Name</label>
                                        <input type="text" class="form-control form-control-lg" name="item_name" id="item_name" value="{{ $invoiceGenerator->item_name }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Ship To & Total Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-secondary">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Ship To (Optional)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Name</label>
                                        <input type="text" class="form-control form-control-lg" name="ship_to_name" id="ship_to_name" value="{{ $invoiceGenerator->ship_to_name }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Address</label>
                                        <textarea class="form-control" name="ship_to_address" id="ship_to_address" rows="4">{{ $invoiceGenerator->ship_to_address }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Total Summary</h5>
                                </div>
                                <div class="card-body total-section">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Subtotal</label>
                                        <div class="h4 text-secondary" id="subtotalDisplay">৳{{ number_format($invoiceGenerator->subtotal, 2) }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tax %</label>
                                        <input type="number" step="0.01" class="form-control form-control-lg" name="tax_percent" id="tax_percent" value="{{ $invoiceGenerator->tax_percent }}" min="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tax Amount</label>
                                        <input type="number" step="0.01" class="form-control form-control-lg" name="tax" id="tax" value="{{ $invoiceGenerator->tax }}" min="0" readonly>
                                    </div>
                                    <hr>
                                    <div class="mb-0">
                                        <label class="form-label fw-bold">Total Amount</label>
                                        <div class="total-amount" id="totalAmount">৳{{ number_format($invoiceGenerator->total_amount, 2) }}</div>
                                        <input type="hidden" name="total_amount" id="total_amount" value="{{ $invoiceGenerator->total_amount }}">
                                        <input type="hidden" name="subtotal" id="subtotal" value="{{ $invoiceGenerator->subtotal }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Invoice Items -->
                    <div class="card border-warning mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Invoice Items</h5>
                        </div>
                        <div class="card-body">
                            <div id="invoiceItems">
                                <!-- Items will be added here -->
                            </div>
                            <button type="button" class="btn btn-success btn-lg mt-3" onclick="addInvoiceItem()">
                                <i class="fas fa-plus me-2"></i>Add Item
                            </button>
                        </div>
                    </div>

                    <!-- Section 4: Signature & Additional Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-signature me-2"></i>Signature - Thanks & Regards</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Name</label>
                                        <input type="text" class="form-control form-control-lg" name="thanks_regards_name" id="thanks_regards_name" value="{{ $invoiceGenerator->thanks_regards_name ?? 'Md. Abdul Aziz' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Title</label>
                                        <input type="text" class="form-control form-control-lg" name="thanks_regards_title" id="thanks_regards_title" value="{{ $invoiceGenerator->thanks_regards_title ?? 'Accounts & Admin' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Signature - Authorized By</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Name</label>
                                        <input type="text" class="form-control form-control-lg" name="authorized_by_name" id="authorized_by_name" value="{{ $invoiceGenerator->authorized_by_name ?? 'Md. Mahadi Hasan' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Title</label>
                                        <input type="text" class="form-control form-control-lg" name="authorized_by_title" id="authorized_by_title" value="{{ $invoiceGenerator->authorized_by_title ?? 'Chief Executive Officer' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Attachment -->
                    <div class="card border-secondary mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-paperclip me-2"></i>Attachment</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Attachment Details</label>
                                <textarea class="form-control" name="attachment" id="attachment" rows="2" placeholder="e.g., 1. Attendance sheet">{{ $invoiceGenerator->attachment ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-12 text-end">
                            <a href="{{ route('generator.invoice') }}" class="btn btn-secondary btn-lg me-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Update Invoice
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.total-amount {
    font-size: 24px;
    font-weight: 700;
    color: #28a745;
}
.invoice-item {
    padding: 15px;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    margin-bottom: 15px;
    background: #f8f9fa;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let itemIndex = 0;
const invoiceId = {{ $invoiceGenerator->id }};
const existingItems = @json($invoiceGenerator->items ?? []);

function addInvoiceItem(item = null) {
    const itemsContainer = document.getElementById('invoiceItems');
    const newItem = document.createElement('div');
    newItem.className = 'invoice-item';
    newItem.setAttribute('data-index', itemIndex);
    
    const description = item?.description || '';
    const quantity = item?.quantity || '';
    const unit = item?.unit || '';
    const unitPrice = item?.unit_price || '';
    const total = item?.total || '';
    
    newItem.innerHTML = `
        <div class="row align-items-end">
            <div class="col-md-5 mb-2">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control item-description" name="items[${itemIndex}][description]" rows="2" required>${description}</textarea>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                <input type="text" class="form-control item-quantity" name="items[${itemIndex}][quantity]" placeholder="e.g., 02 Person (29 days)" value="${quantity}" required>
                <small class="text-muted" style="font-size: 11px;">Number or text format</small>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Unit Price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control item-unit-price" name="items[${itemIndex}][unit_price]" placeholder="0.00" value="${unitPrice}" required onchange="calculateItemTotal(this)">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Total</label>
                <input type="text" class="form-control item-total" readonly value="${total}">
                <input type="hidden" class="item-total-value" value="${total}">
            </div>
            <div class="col-md-1 mb-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    itemsContainer.appendChild(newItem);
    attachItemEvents(newItem);
    itemIndex++;
    calculateTotal();
}

function attachItemEvents(item) {
    const unitPriceInput = item.querySelector('.item-unit-price');
    unitPriceInput.addEventListener('input', function() {
        calculateItemTotal(this);
    });
}

function calculateItemTotal(input) {
    const item = input.closest('.invoice-item');
    const unitPrice = parseFloat(input.value) || 0;
    const totalInput = item.querySelector('.item-total');
    const totalValueInput = item.querySelector('.item-total-value');
    
    totalInput.value = unitPrice.toFixed(2);
    totalValueInput.value = unitPrice.toFixed(2);
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.item-total-value').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const taxPercent = parseFloat(document.getElementById('tax_percent').value) || 0;
    const tax = (subtotal * taxPercent) / 100;
    const total = subtotal + tax;
    
    document.getElementById('subtotal').value = subtotal.toFixed(2);
    document.getElementById('subtotalDisplay').textContent = '৳' + subtotal.toFixed(2);
    document.getElementById('tax').value = tax.toFixed(2);
    document.getElementById('total_amount').value = total.toFixed(2);
    document.getElementById('totalAmount').textContent = '৳' + total.toFixed(2);
}

function removeItem(btn) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to remove this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Remove',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            btn.closest('.invoice-item').remove();
            calculateTotal();
        }
    });
}

// Form submission
document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const items = document.querySelectorAll('.invoice-item');
    if (items.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Please add at least one item'
        });
        return;
    }
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    
    // Collect items data
    const itemsData = [];
    let hasError = false;
    document.querySelectorAll('.invoice-item').forEach((item, index) => {
        const description = item.querySelector('.item-description').value.trim();
        const quantity = item.querySelector('.item-quantity').value.trim();
        const unitPrice = parseFloat(item.querySelector('.item-unit-price').value) || 0;
        const total = parseFloat(item.querySelector('.item-total-value').value) || 0;
        
        if (!description) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: `Item ${index + 1}: Description is required`
            });
            hasError = true;
            return;
        }
        
        if (!quantity) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: `Item ${index + 1}: Quantity is required`
            });
            hasError = true;
            return;
        }
        
        if (unitPrice <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: `Item ${index + 1}: Unit Price must be greater than 0`
            });
            hasError = true;
            return;
        }
        
        itemsData.push({
            description: description,
            quantity: quantity,
            unit_price: unitPrice,
            total: total
        });
    });
    
    if (hasError) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        return;
    }
    
    formData.set('items', JSON.stringify(itemsData));
    
    fetch(`/generator/invoice/${invoiceId}`, {
        method: 'PUT',
        body: formData,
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
                text: data.message || 'Invoice updated successfully!',
                confirmButtonText: 'OK',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = '{{ route("generator.invoice") }}';
            });
        } else {
            throw new Error(data.message || 'Failed to update invoice');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to update invoice',
            confirmButtonText: 'OK'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// Load existing items
if (existingItems && Array.isArray(existingItems) && existingItems.length > 0) {
    existingItems.forEach(item => {
        addInvoiceItem(item);
    });
} else {
    addInvoiceItem();
}
</script>
@endsection

