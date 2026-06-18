@extends('layouts.app')

@section('title', 'Create Invoice')
@section('page-title', 'Create New Invoice')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Create New Invoice</h4>
                <a href="{{ route('generator.invoice') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
            <div class="card-body">
                <form id="invoiceForm">
                    @csrf
                    
                    <!-- Section 1: Invoice & Bill To Information -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Invoice Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="invoice_no" id="invoice_no" value="{{ $nextInvoiceNo ?? '' }}" required>
                                        <small class="text-muted">Auto-generated. You can change it if you want a custom number.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="invoice_date" id="invoice_date" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status" id="status">
                                            <option value="draft">Draft</option>
                                            <option value="generated">Generated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Bill To</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="bill_to_name" id="bill_to_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="bill_to_address" id="bill_to_address" rows="4"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Attention</label>
                                        <input type="text" class="form-control" name="attention" id="attention">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">PO No</label>
                                            <input type="text" class="form-control" name="po_no" id="po_no">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">PO Date</label>
                                            <input type="date" class="form-control" name="po_date" id="po_date">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Item Name</label>
                                        <input type="text" class="form-control" name="item_name" id="item_name">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Ship To & Total Summary -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Ship To (Optional)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="ship_to_name" id="ship_to_name">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="ship_to_address" id="ship_to_address" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Total Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Subtotal</label>
                                        <div class="h5" id="subtotalDisplay">৳0.00</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tax %</label>
                                        <input type="number" step="0.01" class="form-control" name="tax_percent" id="tax_percent" value="0" min="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tax Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="tax" id="tax" value="0" min="0" readonly>
                                    </div>
                                    <hr>
                                    <div class="mb-0">
                                        <label class="form-label">Total Amount</label>
                                        <div class="total-amount" id="totalAmount">৳0.00</div>
                                        <input type="hidden" name="total_amount" id="total_amount" value="0">
                                        <input type="hidden" name="subtotal" id="subtotal" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Invoice Items -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Invoice Items</h5>
                        </div>
                        <div class="card-body">
                            <div id="invoiceItems">
                                <!-- Items will be added here -->
                            </div>
                            <button type="button" class="btn btn-success mt-3" onclick="addInvoiceItem()">
                                <i class="fas fa-plus me-2"></i>Add Item
                            </button>
                        </div>
                    </div>

                    <!-- Section 4: Signature & Additional Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Signature - Thanks & Regards</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="thanks_regards_name" id="thanks_regards_name" value="Md. Abdul Aziz">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="thanks_regards_title" id="thanks_regards_title" value="Accounts & Admin">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Signature - Authorized By</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="authorized_by_name" id="authorized_by_name" value="Md. Mahadi Hasan">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="authorized_by_title" id="authorized_by_title" value="Chief Executive Officer">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Attachment -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Attachment</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Attachment Details</label>
                                <textarea class="form-control" name="attachment" id="attachment" rows="2" placeholder="e.g., 1. Attendance sheet"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <a href="{{ route('generator.invoice') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Invoice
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
    border-radius: 0;
    margin-bottom: 15px;
    background: #fff;
}
.card {
    border-radius: 0;
    border: 1px solid #dee2e6;
}
.card-header {
    border-radius: 0;
    background: #fff;
    border-bottom: 1px solid #dee2e6;
}
.btn {
    border-radius: 0;
}
.btn:hover {
    opacity: 1;
}
.form-control, .form-select {
    border-radius: 0;
}
.form-control:focus, .form-select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let itemIndex = 0;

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
                <button type="button" class="btn btn-danger" onclick="removeItem(this)">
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
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    fetch('{{ route("generator.invoice.save") }}', {
        method: 'POST',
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
                text: data.message || 'Invoice saved successfully!',
                confirmButtonText: 'OK',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = '{{ route("generator.invoice") }}';
            });
        } else {
            throw new Error(data.message || 'Failed to save invoice');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to save invoice',
            confirmButtonText: 'OK'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// Add first item on load
addInvoiceItem();
</script>
@endsection

