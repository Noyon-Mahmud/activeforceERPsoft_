@extends('layouts.app')

@section('title', 'ইনভয়েস ব্যবস্থাপনা')
@section('page-title', 'ইনভয়েস ব্যবস্থাপনা')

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
                        <a href="{{ route('store.invoice.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>নতুন ইনভয়েস
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>ইনভয়েস তালিকা</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ইনভয়েস নম্বর</th>
                        <th>তারিখ</th>
                        <th>গ্রাহক</th>
                        <th>মোট</th>
                        <th>পেমেন্ট স্ট্যাটাস</th>
                        <th>তৈরি করেছেন</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>{{ $invoice->customer_name }}</td>
                            <td>৳{{ number_format($invoice->total, 2) }}</td>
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
                                <span class="badge bg-{{ $statusColors[$invoice->payment_status] ?? 'secondary' }}">
                                    {{ $statusNames[$invoice->payment_status] ?? $invoice->payment_status }}
                                </span>
                            </td>
                            <td>{{ $invoice->creator->name ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('store.invoice.show', $invoice) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('store.invoice.print', $invoice) }}" class="btn btn-sm btn-success" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <form action="{{ route('store.invoice.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>কোন ইনভয়েস নেই</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="mt-3">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

