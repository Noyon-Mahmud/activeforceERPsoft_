@extends('layouts.app')

@section('title', 'ক্রয় ব্যবস্থাপনা')
@section('page-title', 'ক্রয় ব্যবস্থাপনা')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('store') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>স্টোর
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPurchaseModal">
                            <i class="fas fa-plus me-2"></i>নতুন ক্রয়
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>ক্রয় তালিকা</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ক্রয় নম্বর</th>
                        <th>তারিখ</th>
                        <th>সাপ্লায়ার</th>
                        <th>মোট</th>
                        <th>পেমেন্ট স্ট্যাটাস</th>
                        <th>তৈরি করেছেন</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td><strong>{{ $purchase->purchase_number }}</strong></td>
                            <td>{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                            <td>{{ $purchase->supplier_name }}</td>
                            <td>৳{{ number_format($purchase->total, 2) }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'partial' => 'info',
                                        'paid' => 'success'
                                    ];
                                    $statusNames = [
                                        'pending' => 'পেন্ডিং',
                                        'partial' => 'আংশিক',
                                        'paid' => 'পেইড'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$purchase->payment_status] ?? 'secondary' }}">
                                    {{ $statusNames[$purchase->payment_status] ?? $purchase->payment_status }}
                                </span>
                            </td>
                            <td>{{ $purchase->creator->name ?? 'N/A' }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewPurchaseModal{{ $purchase->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form action="{{ route('store.purchase.destroy', $purchase) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- View Purchase Modal -->
                        <div class="modal fade" id="viewPurchaseModal{{ $purchase->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">ক্রয় বিবরণ - {{ $purchase->purchase_number }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <strong>ক্রয় নম্বর:</strong> {{ $purchase->purchase_number }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>তারিখ:</strong> {{ $purchase->purchase_date->format('d/m/Y') }}
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <strong>সাপ্লায়ার:</strong> {{ $purchase->supplier_name }}<br>
                                                @if($purchase->supplier_phone)
                                                    <strong>ফোন:</strong> {{ $purchase->supplier_phone }}<br>
                                                @endif
                                                @if($purchase->supplier_address)
                                                    <strong>ঠিকানা:</strong> {{ $purchase->supplier_address }}
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <h6>পণ্য তালিকা:</h6>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>পণ্য</th>
                                                    <th>পরিমাণ</th>
                                                    <th>ইউনিট মূল্য</th>
                                                    <th>মোট</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchase->items as $item)
                                                    <tr>
                                                        <td>{{ $item->product->name }}</td>
                                                        <td>{{ $item->quantity }} {{ $item->product->unit }}</td>
                                                        <td>৳{{ number_format($item->unit_price, 2) }}</td>
                                                        <td>৳{{ number_format($item->total, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6 offset-md-6">
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th>সাবটোটাল:</th>
                                                        <td class="text-end">৳{{ number_format($purchase->subtotal, 2) }}</td>
                                                    </tr>
                                                    @if($purchase->discount > 0)
                                                        <tr>
                                                            <th>ছাড়:</th>
                                                            <td class="text-end">-৳{{ number_format($purchase->discount, 2) }}</td>
                                                        </tr>
                                                    @endif
                                                    @if($purchase->tax > 0)
                                                        <tr>
                                                            <th>ট্যাক্স:</th>
                                                            <td class="text-end">+৳{{ number_format($purchase->tax, 2) }}</td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <th>মোট:</th>
                                                        <td class="text-end"><strong>৳{{ number_format($purchase->total, 2) }}</strong></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>কোন ক্রয় নেই</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($purchases->hasPages())
            <div class="mt-3">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Purchase Modal -->
<div class="modal fade" id="addPurchaseModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">নতুন ক্রয়</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('store.purchase.store') }}" method="POST" id="purchaseForm">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">ক্রয় তারিখ <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchase_date" value="{{ date('Y-m-d') }}" required>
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
                            <label class="form-label">সাপ্লায়ার নাম <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="supplier_name" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ফোন</label>
                            <input type="text" class="form-control" name="supplier_phone">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ইমেইল</label>
                            <input type="email" class="form-control" name="supplier_email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ঠিকানা</label>
                        <textarea class="form-control" name="supplier_address" rows="2"></textarea>
                    </div>
                    <hr>
                    <h6>পণ্য যোগ করুন:</h6>
                    <div id="purchaseItems">
                        <div class="row mb-2 purchase-item">
                            <div class="col-md-4">
                                <select class="form-select product-select" name="items[0][product_id]" required>
                                    <option value="">পণ্য নির্বাচন করুন</option>
                                    @foreach(\App\Models\Product::where('is_active', true)->orderBy('name')->get() as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">{{ $product->name }}</option>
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
                    <button type="button" class="btn btn-sm btn-success mb-3" id="addPurchaseItem">
                        <i class="fas fa-plus me-2"></i>পণ্য যোগ করুন
                    </button>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="mb-2">
                                <label class="form-label">ছাড়</label>
                                <input type="number" step="0.01" class="form-control" name="discount" id="purchaseDiscount" value="0">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">ট্যাক্স</label>
                                <input type="number" step="0.01" class="form-control" name="tax" id="purchaseTax" value="0">
                            </div>
                            <div>
                                <strong>মোট: <span id="purchaseTotal">৳0.00</span></strong>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">নোট</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemIndex = 1;

document.getElementById('addPurchaseItem').addEventListener('click', function() {
    const itemsContainer = document.getElementById('purchaseItems');
    const newItem = document.createElement('div');
    newItem.className = 'row mb-2 purchase-item';
    newItem.innerHTML = `
        <div class="col-md-4">
            <select class="form-select product-select" name="items[${itemIndex}][product_id]" required>
                <option value="">পণ্য নির্বাচন করুন</option>
                @foreach(\App\Models\Product::where('is_active', true)->orderBy('name')->get() as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">{{ $product->name }}</option>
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
        if (price) {
            unitPriceInput.value = price;
            calculateItemTotal(item);
        }
    });

    quantityInput.addEventListener('input', calculateItemTotal);
    unitPriceInput.addEventListener('input', calculateItemTotal);

    removeBtn.addEventListener('click', function() {
        item.remove();
        calculatePurchaseTotal();
    });
}

function calculateItemTotal(item) {
    const quantity = parseFloat(item.querySelector('.quantity').value) || 0;
    const unitPrice = parseFloat(item.querySelector('.unit-price').value) || 0;
    const total = quantity * unitPrice;
    item.querySelector('.item-total').value = total.toFixed(2);
    calculatePurchaseTotal();
}

function calculatePurchaseTotal() {
    let subtotal = 0;
    document.querySelectorAll('.purchase-item').forEach(item => {
        const total = parseFloat(item.querySelector('.item-total').value) || 0;
        subtotal += total;
    });

    const discount = parseFloat(document.getElementById('purchaseDiscount').value) || 0;
    const tax = parseFloat(document.getElementById('purchaseTax').value) || 0;
    const total = subtotal - discount + tax;

    document.getElementById('purchaseTotal').textContent = '৳' + total.toFixed(2);
}

document.querySelectorAll('.purchase-item').forEach(item => attachItemEvents(item));
document.getElementById('purchaseDiscount').addEventListener('input', calculatePurchaseTotal);
document.getElementById('purchaseTax').addEventListener('input', calculatePurchaseTotal);
</script>
@endsection

