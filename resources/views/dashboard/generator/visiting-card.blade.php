@extends('layouts.app')

@section('title', 'Visiting Card Generator')
@section('page-title', 'Visiting Card Generator')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Visiting Card List</h5>
                <a href="{{ route('generator.visiting-card.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i>Create Visiting Card
                </a>
            </div>
            <div class="card-body">
                <!-- Search Form -->
                <form method="GET" action="{{ route('generator.visiting-card') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       name="search" 
                                       placeholder="Search by name, designation, phone, or email..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search me-1"></i>Search
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('generator.visiting-card') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>Clear
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>

                @if(request('search'))
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Found {{ $cards->total() }} result(s) for "<strong>{{ request('search') }}</strong>"
                    </div>
                @endif

                @if($cards->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cards as $card)
                                    <tr>
                                        <td>{{ $card->name }}</td>
                                        <td>{{ $card->designation }}</td>
                                        <td>{{ $card->phone ?? '-' }}</td>
                                        <td>{{ $card->email ?? '-' }}</td>
                                        <td>{{ $card->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('generator.visiting-card.create') }}?edit={{ $card->id }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="{{ route('generator.visiting-card.print', $card->id) }}" class="btn btn-sm btn-info" target="_blank">
                                                <i class="fas fa-print"></i> Print/PDF
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="deleteCard({{ $card->id }})">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $cards->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        @if(request('search'))
                            <p class="text-muted">No visiting cards found matching "<strong>{{ request('search') }}</strong>".</p>
                            <a href="{{ route('generator.visiting-card') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i>Back to All Cards
                            </a>
                        @else
                            <p class="text-muted">No visiting cards found.</p>
                            <a href="{{ route('generator.visiting-card.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Create Your First Visiting Card
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function deleteCard(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to delete this visiting card?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Use url helper for better cPanel compatibility
                const url = '{{ url("/generator/visiting-card") }}/' + id;
                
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
                            text: 'Visiting card deleted successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: (data && data.message) ? data.message : 'Error deleting visiting card'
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
