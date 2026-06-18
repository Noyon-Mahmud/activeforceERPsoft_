@extends('layouts.app')

@section('title', 'Current Balance')
@section('page-title', 'Current Balance')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Current Balance History</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('generator.current-balance.pdf-all') }}" target="_blank" class="btn btn-success btn-sm">
                        <i class="fas fa-file-pdf me-1"></i>All PDF
                    </a>
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#currentBalanceFormWrap">
                        <i class="fas fa-plus me-1"></i>Add Entry
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Source</th>
                                <th>Amount</th>
                                <th>Reference</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entries as $index => $entry)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $entry->entry_date ? $entry->entry_date->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $entry->source ?? '-' }}</td>
                                    <td>৳{{ number_format($entry->amount, 2) }}</td>
                                    <td>{{ $entry->reference ?? '-' }}</td>
                                    <td>
                                        @if($entry->status === 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('generator.current-balance') }}?edit={{ $entry->id }}" class="btn btn-info" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('generator.current-balance.pdf', $entry->id) }}" class="btn btn-success" title="PDF" target="_blank">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <form action="{{ route('generator.current-balance.destroy', $entry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        কোনো history পাওয়া যায়নি। নিচের ফর্ম থেকে প্রথম এন্ট্রি যোগ করুন।
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div id="currentBalanceFormWrap" class="card collapse">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Add / Update Current Balance</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('generator.current-balance.update') }}">
                    @csrf
                    @if(isset($editingEntry))
                        <input type="hidden" name="entry_id" value="{{ $editingEntry->id }}">
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount</label>
                        <input type="number"
                               name="amount"
                               step="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount', $editingEntry->amount ?? '') }}">
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date</label>
                        <input type="date"
                               name="entry_date"
                               class="form-control @error('entry_date') is-invalid @enderror"
                               value="{{ old('entry_date', isset($editingEntry) && $editingEntry->entry_date ? $editingEntry->entry_date->format('Y-m-d') : date('Y-m-d')) }}">
                        @error('entry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Source (টাকা এসেছে যেখান থেকে)</label>
                        <input type="text"
                               name="source"
                               class="form-control @error('source') is-invalid @enderror"
                               value="{{ old('source', $editingEntry->source ?? '') }}"
                               placeholder="যেমন: Owner Deposit, Bank থেকে আনা, ইত্যাদি">
                        @error('source')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Reference</label>
                        <input type="text"
                               name="reference"
                               class="form-control @error('reference') is-invalid @enderror"
                               value="{{ old('reference', $editingEntry->reference ?? '') }}"
                               placeholder="Cheque no, Bank ref, note ইত্যাদি">
                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @php
                                $statusValue = old('status', $editingEntry->status ?? 'confirmed');
                            @endphp
                            <option value="pending" {{ $statusValue === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $statusValue === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            শুধুমাত্র <strong>Confirmed</strong> এন্ট্রির amount গুলো যোগ হয়ে Current Balance এ যাবে।
                            Pending এন্ট্রি শুধু লিস্টে থাকবে, হিসাবের সাথে যোগ হবে না।
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>{{ isset($editingEntry) ? 'Update Entry' : 'Add Entry' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

