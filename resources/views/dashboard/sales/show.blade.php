@extends('layouts.app')

@section('title', 'Invoice Details')
@section('page-title', 'Invoice Details - {{ $invoice->invoice_number }}')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('sales') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Sales
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('sales.print', $invoice) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print me-2"></i>Print
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Invoice Details</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>Invoice Information:</h6>
                <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>Date:</strong> {{ $invoice->invoice_date->format('d M, Y') }}</p>
                <p><strong>Created By:</strong> {{ $invoice->creator->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <h6>Customer Information:</h6>
                <p><strong>Name:</strong> {{ $invoice->customer_name }}</p>
                @if($invoice->customer_phone)
                    <p><strong>Phone:</strong> {{ $invoice->customer_phone }}</p>
                @endif
                @if($invoice->customer_email)
                    <p><strong>Email:</strong> {{ $invoice->customer_email }}</p>
                @endif
                @if($invoice->customer_address)
                    <p><strong>Address:</strong> {{ $invoice->customer_address }}</p>
                @endif
            </div>
        </div>
        <hr>
        <h6>Product List:</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product->name }}</strong>
                                @if($item->product->productCategory)
                                    <br><small class="text-muted">{{ $item->product->productCategory->name }}</small>
                                @endif
                            </td>
                            <td>{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td><strong>{{ number_format($item->total, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <table class="table">
                    <tr>
                        <th>Subtotal:</th>
                        <td class="text-end">{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>
                    @if($invoice->discount > 0)
                        <tr>
                            <th>Discount:</th>
                            <td class="text-end">-{{ number_format($invoice->discount, 2) }}</td>
                        </tr>
                    @endif
                    @if($invoice->tax > 0)
                        <tr>
                            <th>Tax:</th>
                            <td class="text-end">+{{ number_format($invoice->tax, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>Total:</th>
                        <td class="text-end"><strong>{{ number_format($invoice->total, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Payment Status:</th>
                        <td class="text-end">
                            @php
                                $statusColors = [
                                    'pending' => 'danger',
                                    'partial' => 'warning',
                                    'paid' => 'success'
                                ];
                                $statusNames = [
                                    'pending' => 'Pending',
                                    'partial' => 'Partial',
                                    'paid' => 'Paid'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$invoice->payment_status] ?? 'secondary' }}">
                                {{ $statusNames[$invoice->payment_status] ?? ucfirst($invoice->payment_status) }}
                            </span>
                        </td>
                    </tr>
                    @if($invoice->payment_method)
                        <tr>
                            <th>Payment Method:</th>
                            <td class="text-end">{{ ucfirst($invoice->payment_method) }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
        @if($invoice->notes)
            <hr>
            <div>
                <h6>Notes:</h6>
                <p>{{ $invoice->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection

