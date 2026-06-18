@extends('layouts.app')

@section('title', 'Create Bill')
@section('page-title', 'Create New Bill')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Create New Bill</h4>
                <a href="{{ route('generator.bill') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
            <div class="card-body">
                <form id="billForm">
                    @csrf
                    
                    <!-- Section 1: Bill Information in Table Format -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Bill Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Bill No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="bill_no" id="bill_no" value="{{ $nextBillNo ?? '' }}" required>
                                    <small class="text-muted">Auto-generated. You can change it if you want a custom number.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Bill Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="bill_date" id="bill_date" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="alert alert-info">
                                <small><i class="fas fa-info-circle"></i> Fill in the table below to match the bill format.</small>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status" id="status">
                                        <option value="paid">Paid</option>
                                        <option value="due">Due</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Bill Type</label>
                                    <select class="form-select" name="bill_type" id="bill_type" onchange="toggleIncomeCategory()">
                                        <option value="">Select Type</option>
                                        <option value="income">Income</option>
                                        <option value="expense">Expense</option>
                                    </select>
                                    <small class="text-muted">Select if this bill should be added to Finance</small>
                                </div>
                                <div class="col-md-3" id="incomeCategoryDiv" style="display: none;">
                                    <label class="form-label">Income Category</label>
                                    <select class="form-select" name="source" id="source">
                                        <option value="">Select Category</option>
                                        @foreach($incomeCategories as $cat)
                                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Which group this income belongs to</small>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Background Pad <span class="text-danger">*</span></label>
                                    <select class="form-select" name="background_image" id="background_image" required>
                                        <option value="storage/pdf-image/AC Pad - Copy.jpg" selected>Active Force pad</option>
                                        <option value="storage/pdf-image/bdped.jpeg">Bangladesh Communication Pad</option>
                                    </select>
                                    <small class="text-muted">Select the background pad</small>
                                </div>
                            </div>
                            
                            <!-- Table Format for Customer and Invoice Details -->
                            <div class="header-tables-container mb-3">
                                <table class="header-table-left">
                                    <tr>
                                        <td>Buyer Name:</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm border-0" name="customer_name" id="customer_name" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Address:</td>
                                        <td>
                                            <textarea class="form-control form-control-sm border-0" name="customer_address" id="customer_address" rows="2"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Attention:</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm border-0" name="attention" id="attention">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Item Name:</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm border-0" name="item_name" id="item_name">
                                        </td>
                                    </tr>
                                </table>
                                <table class="header-table-right">
                                    <tr>
                                        <td>Date:</td>
                                        <td>
                                            <input type="date" class="form-control form-control-sm border-0" id="bill_date_right" value="{{ date('Y-m-d') }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Invoice No:</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm border-0" id="bill_no_right" value="{{ $nextBillNo ?? '' }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>PO No:</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm border-0" name="po_no" id="po_no">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Po Date:</td>
                                        <td>
                                            <input type="date" class="form-control form-control-sm border-0" name="po_date" id="po_date">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Subject:</label>
                                <input type="text" class="form-control" name="subject" id="subject">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Bill Items -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Bill Items</h5>
                        </div>
                        <div class="card-body">
                            <div id="billItems">
                                <!-- Items will be added here -->
                            </div>
                            <button type="button" class="btn btn-success mt-3" onclick="addBillItem()">
                                <i class="fas fa-plus me-2"></i>Add Item
                            </button>
                        </div>
                    </div>

                    <!-- Section 3: Total Summary & Receipt -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Total Summary & Receipt</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Subtotal</label>
                                        <div class="total-amount" id="subtotalDisplay">৳0.00</div>
                                        <input type="hidden" name="subtotal" id="subtotal" value="0">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">VAT (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="vat_percent" id="vat_percent" value="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">VAT Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="vat" id="vat" value="0" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tax (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="tax_percent" id="tax_percent" value="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tax Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="tax" id="tax" value="0" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="discount_percent" id="discount_percent" value="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Discount Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="discount_amount" id="discount_amount" value="0" onchange="calculateTotal()">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Grand Total</label>
                                        <div class="total-amount" id="totalAmount">৳0.00</div>
                                        <input type="hidden" name="total_amount" id="total_amount" value="0">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Advance Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="advance_amount" id="advance_amount" value="0" oninput="calculateTotal()">
                                        <small class="text-muted">আগে কতো টাকা দিয়েছে তা এখানে লিখুন। এটি Grand Total থেকে বিয়োগ হয়ে Due বের হবে।</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Due Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="due_amount" id="due_amount" value="0">
                                        <small class="text-muted">বাকি থাকলে এখানে লিখুন।</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Receipt / Payment Method</label>
                                        <div class="d-flex flex-column">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_cash" value="cash" checked>
                                                <label class="form-check-label" for="payment_cash">Cash</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_bank" value="bank">
                                                <label class="form-check-label" for="payment_bank">Bank</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_cheque" value="cheque">
                                                <label class="form-check-label" for="payment_cheque">Cheque</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_mobile_banking" value="mobile_banking">
                                                <label class="form-check-label" for="payment_mobile_banking">Mobile Banking</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Receipt Details (Bank / Cheque No, etc.)</label>
                                        <input type="text" class="form-control" name="payment_reference" id="payment_reference" placeholder="e.g., Bank name & transaction ID or Cheque No.">
                                    </div>
                                </div>
                            </div>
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

                    <!-- Section 6: Terms & Conditions -->
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Terms & Conditions</h5>
                            <button type="button" class="btn btn-success btn-sm" onclick="addTermCondition()">
                                <i class="fas fa-plus me-1"></i>Add Term
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="termsConditionsContainer">
                                <!-- Terms will be added here -->
                            </div>
                            <div class="alert alert-info mt-3">
                                <small><i class="fas fa-info-circle"></i> Add terms and conditions that will appear in the bill. Each term has a Title and Details.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <a href="{{ route('generator.bill') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Bill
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
.bill-item {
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
.header-tables-container {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 15px;
}
.header-table-left, .header-table-right {
    width: 48%;
    border-collapse: collapse;
    border: 1px solid #000;
}
.header-table-left td, .header-table-right td {
    padding: 8px;
    border: 1px solid #000;
}
.header-table-left td:first-child, .header-table-right td:first-child {
    font-weight: 600;
    width: 30%;
    background-color: #f5f5f5;
}
.header-table-left td input,
.header-table-left td textarea,
.header-table-right td input {
    width: 100%;
    padding: 4px;
    border: none;
    outline: none;
}
.header-table-left td input:focus,
.header-table-left td textarea:focus,
.header-table-right td input:focus {
    background-color: #fff;
    box-shadow: inset 0 0 0 1px #80bdff;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let itemIndex = 0;
let termIndex = 0;

// Terms & Conditions Functions
function addTermCondition(term = null) {
    const container = document.getElementById('termsConditionsContainer');
    const termDiv = document.createElement('div');
    termDiv.className = 'term-condition-item mb-3 p-3 border rounded';
    termDiv.setAttribute('data-index', termIndex);
    
    const title = term?.title || '';
    const details = term?.details || '';
    
    termDiv.innerHTML = `
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label">Title</label>
                <input type="text" class="form-control term-title" name="terms[${termIndex}][title]" value="${title}" placeholder="e.g., VAT & TAX">
            </div>
            <div class="col-md-7 mb-2">
                <label class="form-label">Details</label>
                <textarea class="form-control term-details" name="terms[${termIndex}][details]" rows="2" placeholder="e.g., Price is given Excluding Vat. & Tax.">${details}</textarea>
            </div>
            <div class="col-md-1 mb-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeTermCondition(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(termDiv);
    termIndex++;
}

function removeTermCondition(btn) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to remove this term?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Remove',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            btn.closest('.term-condition-item').remove();
        }
    });
}

function addBillItem(item = null) {
    const itemsContainer = document.getElementById('billItems');
    const newItem = document.createElement('div');
    newItem.className = 'bill-item';
    newItem.setAttribute('data-index', itemIndex);
    
    const description = item?.description || '';
    const quantity = item?.quantity || '';
    const rate = item?.rate || '';
    const amount = item?.amount || '';
    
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
                <label class="form-label">Rate <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control item-rate" name="items[${itemIndex}][rate]" placeholder="0.00" value="${rate}" required onchange="calculateItemAmount(this)">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Amount</label>
                <input type="text" class="form-control item-amount" readonly value="${amount}">
                <input type="hidden" class="item-amount-value" name="items[${itemIndex}][amount]" value="${amount}">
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
    const rateInput = item.querySelector('.item-rate');
    const quantityInput = item.querySelector('.item-quantity');
    
    rateInput.addEventListener('input', function() {
        calculateItemAmount(this);
    });
    
    quantityInput.addEventListener('input', function() {
        calculateItemAmount(this);
    });
}

function calculateItemAmount(input) {
    const item = input.closest('.bill-item');
    const quantityText = item.querySelector('.item-quantity').value;
    // Extract first number from quantity text (e.g., "02 Person (29 days)" -> 2)
    const quantityMatch = quantityText.match(/\d+/);
    const quantity = quantityMatch ? parseFloat(quantityMatch[0]) : 0;
    const rate = parseFloat(item.querySelector('.item-rate').value) || 0;
    const amount = quantity * rate;
    
    const amountInput = item.querySelector('.item-amount');
    const amountValueInput = item.querySelector('.item-amount-value');
    
    amountInput.value = amount.toFixed(2);
    amountValueInput.value = amount.toFixed(2);
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.item-amount-value').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });

    // Calculate discount
    const discountPercent = parseFloat(document.getElementById('discount_percent').value) || 0;
    const discountAmountInput = parseFloat(document.getElementById('discount_amount').value) || 0;
    let discountAmount = 0;
    
    if (discountPercent > 0) {
        // If discount percent is provided, calculate from subtotal
        discountAmount = subtotal * (discountPercent / 100);
        document.getElementById('discount_amount').value = discountAmount.toFixed(2);
    } else if (discountAmountInput > 0) {
        // If only discount amount is provided, use that
        discountAmount = discountAmountInput;
    }

    // Calculate amount after discount
    const amountAfterDiscount = subtotal - discountAmount;

    // Calculate VAT and Tax on amount after discount
    const vatPercent = parseFloat(document.getElementById('vat_percent').value) || 0;
    const taxPercent = parseFloat(document.getElementById('tax_percent').value) || 0;
    const vatAmount = amountAfterDiscount * (vatPercent / 100);
    const taxAmount = amountAfterDiscount * (taxPercent / 100);
    
    // Grand Total = Subtotal - Discount + VAT + Tax
    const grandTotal = amountAfterDiscount + vatAmount + taxAmount;

    document.getElementById('subtotal').value = subtotal.toFixed(2);
    document.getElementById('subtotalDisplay').textContent = '৳' + subtotal.toFixed(2);
    document.getElementById('vat').value = vatAmount.toFixed(2);
    document.getElementById('tax').value = taxAmount.toFixed(2);
    document.getElementById('total_amount').value = grandTotal.toFixed(2);
    document.getElementById('totalAmount').textContent = '৳' + grandTotal.toFixed(2);

    // Due calculate করার কোড সরিয়ে ফেলা হয়েছে যাতে ইউজার ম্যানুয়ালি দিতে পারে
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
            btn.closest('.bill-item').remove();
            calculateTotal();
        }
    });
}

// Form submission
document.getElementById('billForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate required fields
    const billNo = document.getElementById('bill_no').value.trim();
    const billDate = document.getElementById('bill_date').value;
    const customerName = document.getElementById('customer_name').value.trim();
    
    if (!billNo) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            text: 'Bill No is required'
        });
        return;
    }
    
    if (!billDate) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            text: 'Bill Date is required'
        });
        return;
    }
    
    if (!customerName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            text: 'Customer Name is required'
        });
        return;
    }
    
    const items = document.querySelectorAll('.bill-item');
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
    
    // Collect items data
    const itemsData = [];
    let hasError = false;
    document.querySelectorAll('.bill-item').forEach((item, index) => {
        const description = item.querySelector('.item-description').value.trim();
        const quantity = item.querySelector('.item-quantity').value.trim();
        const rate = parseFloat(item.querySelector('.item-rate').value) || 0;
        const amount = parseFloat(item.querySelector('.item-amount-value').value) || 0;
        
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
        
        if (rate <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: `Item ${index + 1}: Rate must be greater than 0`
            });
            hasError = true;
            return;
        }
        
        itemsData.push({
            description: description,
            quantity: quantity,
            rate: rate,
            amount: amount
        });
    });
    
    if (hasError) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        return;
    }
    
    // Ensure bill_no and bill_date are set (sync from right side if needed)
    formData.set('bill_no', billNo);
    formData.set('bill_date', billDate);
    formData.set('customer_name', customerName);
    
    // Ensure subject field is included
    const subject = document.getElementById('subject').value.trim();
    if (subject) {
        formData.set('subject', subject);
    }
    
    // Collect terms & conditions data
    const termsData = [];
    document.querySelectorAll('.term-condition-item').forEach((termItem) => {
        const title = termItem.querySelector('.term-title').value.trim();
        const details = termItem.querySelector('.term-details').value.trim();
        if (title || details) {
            termsData.push({
                title: title,
                details: details
            });
        }
    });
    
    formData.set('items', JSON.stringify(itemsData));
    formData.set('terms_conditions', JSON.stringify(termsData));
    
    fetch('{{ route("generator.bill.save") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        const contentType = response.headers.get("content-type");
        if (!response.ok) {
            let errorText = await response.text();
            try {
                const errorJson = JSON.parse(errorText);
                if (errorJson.errors) {
                    const errorMessages = Object.values(errorJson.errors).flat().join('\n');
                    throw new Error(errorMessages);
                }
                throw new Error(errorJson.message || 'Server error');
            } catch (e) {
                throw new Error(errorText || `HTTP error! status: ${response.status}`);
            }
        }
        if (contentType && contentType.includes("application/json")) {
            return response.json();
        } else {
            throw new Error('Invalid response format');
        }
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Bill saved successfully!',
                confirmButtonText: 'OK',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = '{{ route("generator.bill") }}';
            });
        } else {
            throw new Error(data.message || 'Failed to save bill');
        }
    })
    .catch(error => {
        console.error('Error saving bill:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to save bill. Please check the console for details.',
            confirmButtonText: 'OK'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

function toggleIncomeCategory() {
    const type = document.getElementById('bill_type').value;
    const div = document.getElementById('incomeCategoryDiv');
    if (type === 'income') {
        div.style.display = 'block';
    } else {
        div.style.display = 'none';
    }
}

// Add first item on load
addBillItem();

// Handle bill_type from URL
const urlParams = new URLSearchParams(window.location.search);
const billTypeParam = urlParams.get('bill_type');
const sourceParam = urlParams.get('source');

if (billTypeParam) {
    const billTypeSelect = document.getElementById('bill_type');
    if (billTypeSelect) {
        billTypeSelect.value = billTypeParam;
        toggleIncomeCategory();
        
        // Lock it if it's income from the income page
        if (billTypeParam === 'income') {
             billTypeSelect.style.pointerEvents = 'none';
             billTypeSelect.style.backgroundColor = '#f8f9fa';
             billTypeSelect.title = "Locked for Income module";
             
             // Remove Expense option to be strict
             Array.from(billTypeSelect.options).forEach(option => {
                 if (option.value === 'expense') option.remove();
             });
        }
    }
}

if (sourceParam) {
    const sourceSelect = document.getElementById('source');
    if (sourceSelect) {
        // Try to match the source parameter with an option
        for (let i = 0; i < sourceSelect.options.length; i++) {
            if (sourceSelect.options[i].value === sourceParam) {
                sourceSelect.selectedIndex = i;
                break;
            }
        }
    }
}

// Recalculate on VAT/Tax percent changes
document.getElementById('vat_percent').addEventListener('input', calculateTotal);
document.getElementById('tax_percent').addEventListener('input', calculateTotal);
document.getElementById('discount_percent').addEventListener('input', calculateTotal);
document.getElementById('discount_amount').addEventListener('input', calculateTotal);
document.getElementById('advance_amount').addEventListener('input', function () {
    // Advance বদলালে নতুন করে due হিসাব suggest করবো
    const total = parseFloat(document.getElementById('total_amount').value) || 0;
    const advance = parseFloat(this.value) || 0;
    const dueInput = document.getElementById('due_amount');

    const suggestedDue = total - advance;
    if (!isNaN(suggestedDue)) {
        dueInput.value = suggestedDue.toFixed(2);
    }
});

// Sync date fields
document.getElementById('bill_date').addEventListener('change', function() {
    document.getElementById('bill_date_right').value = this.value;
});
document.getElementById('bill_date_right').addEventListener('change', function() {
    document.getElementById('bill_date').value = this.value;
});

// Sync bill_no fields
document.getElementById('bill_no').addEventListener('input', function() {
    document.getElementById('bill_no_right').value = this.value;
});
document.getElementById('bill_no_right').addEventListener('input', function() {
    document.getElementById('bill_no').value = this.value;
});
</script>
@endsection

