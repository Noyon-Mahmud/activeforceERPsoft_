@extends('layouts.app')

@section('title', 'Bill Generator')
@section('page-title', 'Bill Generator')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Bill Preview</h5>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBillModal">
                        <i class="fas fa-plus me-2"></i>Create
                    </button>
                    <button type="button" class="btn btn-info btn-sm ms-2" onclick="showBillList()">
                        <i class="fas fa-list me-2"></i>List
                    </button>
                    <button type="button" class="btn btn-success btn-sm ms-2" onclick="printBill()">
                        <i class="fas fa-print me-2"></i>Print
                    </button>
                    <button type="button" class="btn btn-danger btn-sm ms-2" onclick="downloadPDF()">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="billPreview" class="notebook-container">
                    <div class="notebook-page">
                        <div class="notebook-header">
                            <div class="notebook-header-left">
                                <img src="{{ asset('storage/notepedimage/Eak43SxD8HMSdJXdmhZ1hCFeA88sHWNSjTpynE3T.jpg') }}" alt="ACTIVE FORCE Logo" class="notebook-header-logo">
                            </div>
                            <div class="notebook-header-right">
                                <img src="{{ asset('storage/notepedimage/header_side_logo.png') }}" alt="Quote Logo" class="notebook-quote-logo">
                            </div>
                        </div>
                        <div class="notebook-content">
                            <img src="{{ asset('storage/notepedimage/wathermarklogonootpade.png') }}" alt="Watermark" class="notebook-watermark">
                            <div class="notebook-text-area" contenteditable="true" id="billTextArea">
                                <h2 style="text-align: center; margin-bottom: 30px;">BILL</h2>
                                <div style="margin-bottom: 20px;">
                                    <p><strong>Bill No:</strong> <span id="billNumber">BILL-001</span></p>
                                    <p><strong>Date:</strong> <span id="billDate">{{ date('d F Y') }}</span></p>
                                </div>
                                <div style="margin-bottom: 20px;">
                                    <p><strong>To:</strong></p>
                                    <p id="billTo" style="margin-left: 20px;">Customer Name<br>Customer Address</p>
                                </div>
                                <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                                    <thead>
                                        <tr style="background-color: #f0f0f0;">
                                            <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Description</th>
                                            <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Quantity</th>
                                            <th style="border: 1px solid #ddd; padding: 10px; text-align: right;">Rate</th>
                                            <th style="border: 1px solid #ddd; padding: 10px; text-align: right;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="billItems">
                                        <!-- Items will be added dynamically -->
                                    </tbody>
                                </table>
                                <div style="text-align: right; margin-top: 20px;">
                                    <p><strong>Total Amount: ৳ <span id="totalAmount">0.00</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="notebook-footer">
                            <div class="notebook-footer-left">
                                <div class="notebook-company-name">{{ $settings->company_name ?? 'Active Securities & IT Solution' }}</div>
                                <div class="notebook-office-label">Corporate Office:</div>
                                <div class="notebook-address">{{ $settings->company_address ?? 'House# 5/4, Block# 1, Monipuripara, Sangsad Avenue, Tejgaon, Dhaka-1215' }}</div>
                                <div class="notebook-contact">
                                    <span class="contact-label">T:</span> <span>{{ $settings->company_phone ?? '+88 01630-971218, +88 01844-223070' }}</span> | 
                                    <span class="contact-label">E:</span> <span>{{ $settings->company_email ?? 'active.mahadi2015@gmail.com' }}</span> 
                                    <span class="contact-label">W:</span> <span>{{ $settings->company_website ?? 'www.activesisbd.com' }}</span>
                                </div>
                            </div>
                            <div class="notebook-footer-right">
                                <img src="{{ asset('storage/notepedimage/logofooter-removebg-preview.png') }}" alt="Footer Logo" class="notebook-footer-logo">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
    .notebook-container {
        background: #f5f5f5;
        padding: 20px;
        min-height: 600px;
    }
    .notebook-page {
        width: 8.27in;
        min-height: 11.69in;
        height: 11.69in;
        background: white;
        margin: 0 auto;
        padding: 0 0.75in 0.75in 0.75in;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        position: relative;
        border-left: 2px solid #e0e0e0;
        border-right: 2px solid #e0e0e0;
        display: flex;
        flex-direction: column;
    }
    .notebook-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 26px;
        padding-bottom: 5px;
        padding-top: 0.75in;
        margin-top: -40px;
        width: 100%;
    }
    .notebook-header-left {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
    }
    .notebook-header-logo {
        max-width: 220px;
        max-height: 90px;
        height: auto;
        width: auto;
        object-fit: contain;
        display: block;
    }
    .notebook-header-right {
        flex: 1;
        text-align: right;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-left: 20px;
    }
    .notebook-quote-logo {
        max-width: 280px;
        max-height: 90px;
        height: auto;
        width: auto;
        object-fit: contain;
        display: block;
    }
    .notebook-content {
        position: relative;
        flex: 1;
        margin: 20px 0 180px 0;
        min-height: 400px;
    }
    .notebook-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 400px;
        max-height: 500px;
        width: 600px;
        height: 600px;
        opacity: 0.5;
        z-index: 1;
        pointer-events: none;
        object-fit: contain;
    }
    .notebook-text-area {
        position: relative;
        z-index: 2;
        min-height: 500px;
        padding: 20px;
        font-size: 14px;
        line-height: 1.6;
        color: #000;
        outline: none;
        text-align: left;
    }
    .notebook-text-area:focus {
        outline: none;
    }
    .notebook-footer {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #e0e0e0;
        position: absolute;
        bottom: 20px;
        left: 0.75in;
        right: 0.75in;
    }
    .notebook-footer-left {
        flex: 1;
        padding-right: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .notebook-company-name {
        font-weight: bold;
        font-size: 14px;
        color: #4a4a4a;
        line-height: 1.5;
        margin-bottom: 5px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .notebook-office-label {
        font-size: 12px;
        font-weight: bold;
        color: #4a4a4a;
        line-height: 1.5;
        margin-bottom: 3px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .notebook-address {
        font-size: 11px;
        font-weight: bold;
        color: #4a4a4a;
        line-height: 1.5;
        margin-bottom: 8px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .notebook-contact {
        font-size: 11px;
        color: #6a6a6a;
        line-height: 1.5;
        font-weight: normal;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .contact-label {
        font-weight: bold;
        color: #6a6a6a;
    }
    .notebook-footer-right {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        position: relative;
    }
    .notebook-footer-logo {
        position: absolute;
        right: -29px;
        bottom: -61px;
        max-width: 250px;
        max-height: 84px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        .notebook-page, .notebook-page * {
            visibility: visible;
        }
        .notebook-page {
            position: absolute;
            left: 0;
            top: 0;
            width: 8.27in;
            min-height: 11.69in;
            height: 11.69in;
            margin: 0;
            padding: 0 0.75in 0.75in 0.75in;
            padding-top: 0;
            box-shadow: none;
        }
        .notebook-header {
            padding-top: 0.75in;
        }
        .notebook-container {
            background: white;
            padding: 0;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<!-- Create Bill Modal -->
<div class="modal fade" id="createBillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i><span id="modalTitle">Create Bill</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="resetBillForm()"></button>
            </div>
            <div class="modal-body">
                <form id="createBillForm">
                    <input type="hidden" id="billId" value="">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="billNo" class="form-label">Bill No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="billNo" value="BILL-{{ date('Ymd') }}-001" required>
                        </div>
                        <div class="col-md-6">
                            <label for="billDateInput" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="billDateInput" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="billToName" class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="billToName" required>
                    </div>
                    <div class="mb-3">
                        <label for="billToAddress" class="form-label">Customer Address</label>
                        <textarea class="form-control" id="billToAddress" rows="2"></textarea>
                    </div>
                    <hr>
                    <h6>Add Items</h6>
                    <div id="billItemsList" class="mb-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Qty</th>
                                        <th>Rate</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="modalBillItems">
                                    <!-- Items will be added here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-5">
                            <input type="text" class="form-control" id="itemDescription" placeholder="Description">
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control" id="itemQuantity" placeholder="Qty" step="0.01" min="0">
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control" id="itemRate" placeholder="Rate" step="0.01" min="0">
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary btn-sm w-100" onclick="addBillItem()">
                                <i class="fas fa-plus me-1"></i>Add Item
                            </button>
                        </div>
                    </div>
                    <div class="text-end">
                        <strong>Total: ৳ <span id="modalTotalAmount">0.00</span></strong>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="resetBillForm()">Close</button>
                <button type="button" class="btn btn-success" onclick="saveBill()">
                    <i class="fas fa-save me-1"></i>Save
                </button>
                <button type="button" class="btn btn-primary" onclick="generateBill()">Generate Bill</button>
            </div>
        </div>
    </div>
</div>

<!-- Bill List Modal -->
<div class="modal fade" id="billListModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Saved Bills</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="billListContent">
                    <p class="text-muted">Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let billItems = [];
let currentBillId = null;

function addBillItem() {
    const description = document.getElementById('itemDescription').value;
    const quantity = parseFloat(document.getElementById('itemQuantity').value) || 0;
    const rate = parseFloat(document.getElementById('itemRate').value) || 0;
    const amount = quantity * rate;

    if (!description) {
        alert('Please enter description');
        return;
    }

    billItems.push({
        description: description,
        quantity: quantity,
        rate: rate,
        amount: amount
    });

    // Clear inputs
    document.getElementById('itemDescription').value = '';
    document.getElementById('itemQuantity').value = '';
    document.getElementById('itemRate').value = '';

    updateModalBillItems();
}

function removeBillItem(index) {
    billItems.splice(index, 1);
    updateModalBillItems();
}

function updateModalBillItems() {
    const tbody = document.getElementById('modalBillItems');
    tbody.innerHTML = '';

    let total = 0;

    billItems.forEach((item, index) => {
        total += item.amount;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.description}</td>
            <td>${item.quantity}</td>
            <td>${item.rate.toFixed(2)}</td>
            <td>${item.amount.toFixed(2)}</td>
            <td>
                <button class="btn btn-sm btn-danger" onclick="removeBillItem(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });

    document.getElementById('modalTotalAmount').textContent = total.toFixed(2);
}

function updateBillItems() {
    const tbody = document.getElementById('billItems');
    if (!tbody) return;
    
    tbody.innerHTML = '';

    let total = 0;

    billItems.forEach((item, index) => {
        total += item.amount;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td style="border: 1px solid #ddd; padding: 10px;">${item.description}</td>
            <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">${item.quantity}</td>
            <td style="border: 1px solid #ddd; padding: 10px; text-align: right;">${item.rate.toFixed(2)}</td>
            <td style="border: 1px solid #ddd; padding: 10px; text-align: right;">${item.amount.toFixed(2)}</td>
        `;
        tbody.appendChild(row);
    });

    const totalAmountEl = document.getElementById('totalAmount');
    if (totalAmountEl) {
        totalAmountEl.textContent = total.toFixed(2);
    }
}

function saveBill() {
    const billNo = document.getElementById('billNo').value;
    const billDate = document.getElementById('billDateInput').value;
    const toName = document.getElementById('billToName').value;
    const toAddress = document.getElementById('billToAddress').value;

    if (!billNo || !billDate || !toName) {
        alert('Please fill all required fields');
        return;
    }

    if (billItems.length === 0) {
        alert('Please add at least one item');
        return;
    }

    const total = billItems.reduce((sum, item) => sum + item.amount, 0);

    const data = {
        bill_no: billNo,
        bill_date: billDate,
        customer_name: toName,
        customer_address: toAddress,
        items: billItems,
        total_amount: total,
        _token: '{{ csrf_token() }}'
    };

    const url = currentBillId 
        ? `/generator/bill/${currentBillId}`
        : '/generator/bill/save';
    const method = currentBillId ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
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
            alert('Bill saved successfully!');
            bootstrap.Modal.getInstance(document.getElementById('createBillModal')).hide();
            resetBillForm();
        } else {
            alert('Error: ' + (data.message || 'Failed to save bill'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving bill: ' + error.message);
    });
}

function generateBill() {
    const billNo = document.getElementById('billNo').value;
    const billDate = document.getElementById('billDateInput').value;
    const toName = document.getElementById('billToName').value;
    const toAddress = document.getElementById('billToAddress').value;

    if (!billNo || !billDate || !toName) {
        alert('Please fill all required fields');
        return;
    }

    if (billItems.length === 0) {
        alert('Please add at least one item');
        return;
    }

    // Save first, then generate
    const total = billItems.reduce((sum, item) => sum + item.amount, 0);

    const data = {
        bill_no: billNo,
        bill_date: billDate,
        customer_name: toName,
        customer_address: toAddress,
        items: billItems,
        total_amount: total,
        status: 'generated',
        _token: '{{ csrf_token() }}'
    };

    const url = currentBillId 
        ? `/generator/bill/${currentBillId}`
        : '/generator/bill/save';
    const method = currentBillId ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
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
            // Update bill view
            const billNumberEl = document.getElementById('billNumber');
            const billDateEl = document.getElementById('billDate');
            const billToEl = document.getElementById('billTo');
            
            if (billNumberEl) {
                billNumberEl.textContent = billNo;
            }
            
            if (billDateEl) {
                const dateObj = new Date(billDate);
                const formattedDate = dateObj.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
                billDateEl.textContent = formattedDate;
            }
            
            if (billToEl) {
                let customerInfo = toName;
                if (toAddress) {
                    customerInfo += '<br>' + toAddress;
                }
                billToEl.innerHTML = customerInfo;
            }

            updateBillItems();

            const modal = document.getElementById('createBillModal');
            if (modal) {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            }
            resetBillForm();
        } else {
            alert('Error: ' + (data.message || 'Failed to generate bill'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error generating bill: ' + error.message);
    });
}

function showBillList() {
    fetch('{{ route("generator.bill.list") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.bills.length > 0) {
                let html = '<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Bill No</th><th>Date</th><th>Customer</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
                
                data.bills.forEach(bill => {
                    const date = new Date(bill.bill_date);
                    const formattedDate = date.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
                    const statusBadge = bill.status === 'generated' ? 'success' : 'warning';
                    const statusText = bill.status === 'generated' ? 'Generated' : 'Draft';
                    
                    html += `<tr>
                        <td>${bill.bill_no}</td>
                        <td>${formattedDate}</td>
                        <td>${bill.customer_name}</td>
                        <td>৳${parseFloat(bill.total_amount).toFixed(2)}</td>
                        <td><span class="badge bg-${statusBadge}">${statusText}</span></td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1" onclick="editBill(${bill.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-info me-1" onclick="loadBill(${bill.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteBill(${bill.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                });
                
                html += '</tbody></table></div>';
                document.getElementById('billListContent').innerHTML = html;
            } else {
                document.getElementById('billListContent').innerHTML = '<p class="text-muted">No bills found.</p>';
            }
            
            new bootstrap.Modal(document.getElementById('billListModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('billListContent').innerHTML = '<p class="text-danger">Error loading bills</p>';
        });
}

function editBill(id) {
    fetch(`/generator/bill/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const bill = data.bill;
                currentBillId = bill.id;
                document.getElementById('billId').value = bill.id;
                document.getElementById('billNo').value = bill.bill_no;
                document.getElementById('billDateInput').value = bill.bill_date;
                document.getElementById('billToName').value = bill.customer_name;
                document.getElementById('billToAddress').value = bill.customer_address || '';
                billItems = bill.items || [];
                updateModalBillItems();
                
                document.getElementById('modalTitle').textContent = 'Edit Bill';
                
                bootstrap.Modal.getInstance(document.getElementById('billListModal')).hide();
                new bootstrap.Modal(document.getElementById('createBillModal')).show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading bill');
        });
}

function loadBill(id) {
    fetch(`/generator/bill/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const bill = data.bill;
                const billNumberEl = document.getElementById('billNumber');
                const billDateEl = document.getElementById('billDate');
                const billToEl = document.getElementById('billTo');
                
                if (billNumberEl) {
                    billNumberEl.textContent = bill.bill_no;
                }
                
                if (billDateEl) {
                    const dateObj = new Date(bill.bill_date);
                    const formattedDate = dateObj.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
                    billDateEl.textContent = formattedDate;
                }
                
                if (billToEl) {
                    let customerInfo = bill.customer_name;
                    if (bill.customer_address) {
                        customerInfo += '<br>' + bill.customer_address;
                    }
                    billToEl.innerHTML = customerInfo;
                }

                billItems = bill.items || [];
                updateBillItems();

                bootstrap.Modal.getInstance(document.getElementById('billListModal')).hide();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading bill');
        });
}

function deleteBill(id) {
    if (!confirm('Are you sure you want to delete this bill?')) {
        return;
    }

    fetch(`/generator/bill/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Bill deleted successfully!');
            showBillList();
        } else {
            alert('Error: ' + (data.message || 'Failed to delete bill'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting bill');
    });
}

function resetBillForm() {
    currentBillId = null;
    document.getElementById('billId').value = '';
    document.getElementById('billNo').value = 'BILL-{{ date('Ymd') }}-001';
    document.getElementById('billDateInput').value = '{{ date('Y-m-d') }}';
    document.getElementById('billToName').value = '';
    document.getElementById('billToAddress').value = '';
    billItems = [];
    updateModalBillItems();
    document.getElementById('modalTitle').textContent = 'Create Bill';
}

function printBill() {
    window.print();
}

function downloadPDF() {
    const element = document.getElementById('billPreview');
    const opt = {
        margin: 0,
        filename: 'bill.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>
@endsection

