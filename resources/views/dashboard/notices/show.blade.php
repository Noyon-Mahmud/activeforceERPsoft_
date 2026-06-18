@extends('layouts.app')

@section('title', 'Notice Details')
@section('page-title', 'Notice Details')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Notice Details</h5>
        <div>
            <a href="{{ route('notices.edit', $notice) }}" class="btn btn-light btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('notices.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-3">{{ $notice->title }}</h3>
                <div class="mb-4">
                    <span class="badge bg-{{ $notice->priority_color }} me-2">
                        {{ ucfirst($notice->priority) }} Priority
                    </span>
                    @if(is_array($notice->target_audience))
                        @foreach($notice->target_audience as $audience)
                            <span class="badge bg-{{ $audience == 'all' ? 'primary' : ($audience == 'employees' ? 'success' : ($audience == 'managers' ? 'warning' : 'danger')) }} me-2">
                                {{ ucfirst($audience) }}
                            </span>
                        @endforeach
                    @else
                        <span class="badge bg-info me-2">
                            {{ ucfirst($notice->target_audience ?? 'N/A') }}
                        </span>
                    @endif
                    <span class="badge bg-{{ $notice->is_active ? 'success' : 'secondary' }}">
                        {{ $notice->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="mb-4">
                    <p class="text-muted" style="white-space: pre-wrap;">{{ $notice->description }}</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Start Date:</strong> {{ $notice->start_date->format('d M, Y') }}</p>
                        <p><strong>End Date:</strong> {{ $notice->end_date ? $notice->end_date->format('d M, Y') : 'No End Date' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created By:</strong> {{ $notice->creator->name ?? 'N/A' }}</p>
                        <p><strong>Created At:</strong> {{ $notice->created_at->format('d M, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

