@extends('layouts.app')

@section('title', 'নতুন ইনভয়েস')
@section('page-title', 'নতুন ইনভয়েস')

@section('content')
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="{{ route('store.invoices') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>ইনভয়েস তালিকা
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>নতুন ইনভয়েস তৈরি করুন</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('store.invoice.store') }}" method="POST" id="invoiceForm">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">ইনভয়েস তারিখ <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="invoice_date" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">পেমেন্ট স্ট্যাটাস <span class="text-danger">*</span></label>
                    <select class="form-select" name="payment_status" required>
                        <option value="pending">পেন্ডিং</option>
                        <option value="partial">আংশিক</option>
                        <option value="paid">পেইড</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">পেমেন্ট মেথড</label>
                    <input type="text" class="form-control" name="payment_method" placeholder="Cash, Bank, etc.">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">গ্রাহকের নাম <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="customer_name" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">ফোন</label>
                    <input type="text" class="form-control" name="customer_phone">
                </div>
                <div class="col-md-3">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" class="form-control" name="customer_email">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">ঠিকানা</label>
                <textarea class="form-control" name="customer_address" rows="2"></textarea>
            </div>
            <hr>
            <h6>পণ্য যোগ করুন:</h6>
            <div id="invoiceItems">
                <div class="row mb-2 invoice-item">
                    <div class="col-md-4">
                        <select class="form-select product-select" name="items[0][product_id]" required>
                            <option value="">পণ্য নির্বাচন করুন</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->current_stock }}">{{ $product->name }} (স্টক: {{ $product->current_stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control quantity" name="items[0][quantity]" placeholder="পরিমাণ" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" class="form-control unit-price" name="items[0][unit_price]" placeholder="ইউনিট মূল্য" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control item-total" readonly placeholder="মোট">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-success mb-3" id="addInvoiceItem">
                <i class="fas fa-plus me-2"></i>পণ্য যোগ করুন
            </button>
            <hr>
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <div class="mb-2">
                        <label class="form-label">ছাড়</label>
                        <input type="number" step="0.01" class="form-control" name="discount" id="invoiceDiscount" value="0">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">ট্যাক্স</label>
                        <input type="number" step="0.01" class="form-control" name="tax" id="invoiceTax" value="0">
                    </div>
                    <div>
                        <strong>মোট: <span id="invoiceTotal">৳0.00</span></strong>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">নোট</label>
                <textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="text-end">
                <a href="{{ route('store.invoices') }}" class="btn btn-secondary">বাতিল</a>
                <button type="submit" class="btn btn-primary">ইনভয়েস তৈরি করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
let itemIndex = 1;

document.getElementById('addInvoiceItem').addEventListener('click', function() {
    const itemsContainer = document.getElementById('invoiceItems');
    const newItem = document.createElement('div');
    newItem.className = 'row mb-2 invoice-item';
    newItem.innerHTML = `
        <div class="col-md-4">
            <select class="form-select product-select" name="items[${itemIndex}][product_id]" required>
                <option value="">পণ্য নির্বাচন করুন</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->current_stock }}">{{ $product->name }} (স্টক: {{ $product->current_stock }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control quantity" name="items[${itemIndex}][quantity]" placeholder="পরিমাণ" min="1" required>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" class="form-control unit-price" name="items[${itemIndex}][unit_price]" placeholder="ইউনিট মূল্য" required>
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control item-total" readonly placeholder="মোট">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm remove-item">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    itemsContainer.appendChild(newItem);
    itemIndex++;
    attachItemEvents(newItem);
});

function attachItemEvents(item) {
    const productSelect = item.querySelector('.product-select');
    const quantityInput = item.querySelector('.quantity');
    const unitPriceInput = item.querySelector('.unit-price');
    const totalInput = item.querySelector('.item-total');
    const removeBtn = item.querySelector('.remove-item');

    productSelect.addEventListener('change', function() {
        const price = this.options[this.selectedIndex].dataset.price;
        const stock = parseInt(this.options[this.selectedIndex].dataset.stock) || 0;
        if (price) {
            unitPriceInput.value = price;
            calculateItemTotal(item);
        }
        if (stock > 0) {
            quantityInput.setAttribute('max', stock);
        }
    });

    quantityInput.addEventListener('input', function() {
        const stock = parseInt(productSelect.options[productSelect.selectedIndex].dataset.stock) || 0;
        if (this.value > stock) {
            alert('স্টক পর্যাপ্ত নেই! সর্বোচ্চ: ' + stock);
            this.value = stock;
        }
        calculateItemTotal(item);
    });

    unitPriceInput.addEventListener('input', calculateItemTotal);

    removeBtn.addEventListener('click', function() {
        item.remove();
        calculateInvoiceTotal();
    });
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

    document.getElementById('invoiceTotal').textContent = '৳' + total.toFixed(2);
}

document.querySelectorAll('.invoice-item').forEach(item => attachItemEvents(item));
document.getElementById('invoiceDiscount').addEventListener('input', calculateInvoiceTotal);
document.getElementById('invoiceTax').addEventListener('input', calculateInvoiceTotal);
</script>
@endsection

