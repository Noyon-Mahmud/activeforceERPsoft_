@extends('layouts.app')

@section('title', 'Notices')
@section('page-title', 'Notices')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>All Notices</h5>
        <a href="{{ route('notices.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i>Create Notice
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($notices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Target</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notices as $notice)
                            <tr>
                                <td><strong>{{ $notice->title }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $notice->priority_color }}">
                                        {{ ucfirst($notice->priority) }}
                                    </span>
                                </td>
                                <td>{{ $notice->start_date->format('d M, Y') }}</td>
                                <td>{{ $notice->end_date ? $notice->end_date->format('d M, Y') : 'No End' }}</td>
                                <td>
                                    @if(is_array($notice->target_audience))
                                        @foreach($notice->target_audience as $audience)
                                            <span class="badge bg-{{ $audience == 'all' ? 'primary' : ($audience == 'employees' ? 'success' : ($audience == 'managers' ? 'warning' : 'danger')) }} me-1">
                                                {{ ucfirst($audience) }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-info">{{ ucfirst($notice->target_audience ?? 'N/A') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $notice->is_active ? 'success' : 'secondary' }}">
                                        {{ $notice->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $notice->creator->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('notices.show', $notice) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('notices.edit', $notice) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteNotice({{ $notice->id }}, '{{ $notice->title }}')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $notices->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                <p class="text-muted">No notices found</p>
                <a href="{{ route('notices.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create First Notice
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function deleteNotice(noticeId, noticeTitle) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete notice "${noticeTitle}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/notices/${noticeId}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endsection

