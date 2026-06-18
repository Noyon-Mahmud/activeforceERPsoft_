@extends('layouts.app')

@section('title', 'Notebook Generator')
@section('page-title', 'Notebook Generator')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-book me-2"></i>Notebook List</h5>
                <a href="{{ route('generator.notebook.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Create Notebook
                </a>
            </div>
            <div class="card-body">
                @if($notebooks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($notebooks as $notebook)
                                    <tr>
                                        <td>{{ $notebook->title }}</td>
                                        <td>{{ $notebook->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('generator.notebook.create') }}?edit={{ $notebook->id }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button class="btn btn-sm btn-danger" onclick="deleteNotebook({{ $notebook->id }}, '{{ $notebook->title }}')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $notebooks->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No notebooks found.</p>
                        <a href="{{ route('generator.notebook.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create Your First Notebook
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function deleteNotebook(id, title) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to delete "${title}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Use url helper for better cPanel compatibility
            const url = '{{ url("/generator/notebook") }}/' + id;
            
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    return response.text().then(text => {
                        try {
                            const jsonData = JSON.parse(text);
                            throw new Error(jsonData.message || `HTTP ${response.status}`);
                        } catch (e) {
                            throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
                        }
                    });
                }
                
                // Try to parse as JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    return response.text().then(() => {
                        return { success: true, message: 'Deleted successfully' };
                    });
                }
            })
            .then(data => {
                if (data && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Notebook deleted successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: (data && data.message) ? data.message : 'Error deleting notebook'
                    });
                }
            })
            .catch(error => {
                console.error('Delete Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred: ' + (error.message || 'Unknown error')
                });
            });
        }
    });
}
</script>
@endsection

