@extends('layouts.app')

@section('title', 'ইনভয়েস বিবরণ')
@section('page-title', 'ইনভয়েস বিবরণ - {{ $invoice->invoice_number }}')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('store.invoices') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>ইনভয়েস তালিকা
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('store.invoice.print', $invoice) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print me-2"></i>প্রিন্ট করুন
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>ইনভয়েস বিবরণ</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>ইনভয়েস তথ্য:</h6>
                <p><strong>ইনভয়েস নম্বর:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>তারিখ:</strong> {{ $invoice->invoice_date->format('d/m/Y') }}</p>
                <p><strong>তৈরি করেছেন:</strong> {{ $invoice->creator->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <h6>গ্রাহক তথ্য:</h6>
                <p><strong>নাম:</strong> {{ $invoice->customer_name }}</p>
                @if($invoice->customer_phone)
                    <p><strong>ফোন:</strong> {{ $invoice->customer_phone }}</p>
                @endif
                @if($invoice->customer_email)
                    <p><strong>ইমেইল:</strong> {{ $invoice->customer_email }}</p>
                @endif
                @if($invoice->customer_address)
                    <p><strong>ঠিকানা:</strong> {{ $invoice->customer_address }}</p>
                @endif
            </div>
        </div>
        <hr>
        <h6>পণ্য তালিকা:</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>পণ্য</th>
                        <th>পরিমাণ</th>
                        <th>ইউনিট মূল্য</th>
                        <th>মোট</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }} {{ $item->product->unit }}</td>
                            <td>৳{{ number_format($item->unit_price, 2) }}</td>
                            <td>৳{{ number_format($item->total, 2) }}</td>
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
                        <th>সাবটোটাল:</th>
                        <td class="text-end">৳{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>
                    @if($invoice->discount > 0)
                        <tr>
                            <th>ছাড়:</th>
                            <td class="text-end">-৳{{ number_format($invoice->discount, 2) }}</td>
                        </tr>
                    @endif
                    @if($invoice->tax > 0)
                        <tr>
                            <th>ট্যাক্স:</th>
                            <td class="text-end">+৳{{ number_format($invoice->tax, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>মোট:</th>
                        <td class="text-end"><strong>৳{{ number_format($invoice->total, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>পেমেন্ট স্ট্যাটাস:</th>
                        <td class="text-end">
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
                            <span class="badge bg-{{ $statusColors[$invoice->payment_status] ?? 'secondary' }}">
                                {{ $statusNames[$invoice->payment_status] ?? $invoice->payment_status }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        @if($invoice->notes)
            <hr>
            <div>
                <h6>নোট:</h6>
                <p>{{ $invoice->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection

