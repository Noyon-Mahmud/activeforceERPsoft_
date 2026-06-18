@extends('layouts.app')

@section('title', 'Messages')

@section('page-title', 'Messages')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2"></i>Messages
                    </h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#composeMessageModal">
                        <i class="fas fa-plus me-2"></i>Compose Message
                    </button>
                </div>
                <div class="card-body">
                    <!-- Filter Tabs -->
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ $filter === 'inbox' ? 'active' : '' }}" 
                               href="{{ route('messages', ['filter' => 'inbox']) }}">
                                <i class="fas fa-inbox me-2"></i>Inbox
                                @if($unreadCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $filter === 'sent' ? 'active' : '' }}" 
                               href="{{ route('messages', ['filter' => 'sent']) }}">
                                <i class="fas fa-paper-plane me-2"></i>Sent
                            </a>
                        </li>
                    </ul>

                    <!-- Messages List -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th width="80">Status</th>
                                    <th>From/To</th>
                                    <th>Subject</th>
                                    <th width="150">Date</th>
                                    <th width="100">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($messages as $message)
                                    <tr class="{{ !$message->is_read && $filter === 'inbox' ? 'table-info' : '' }}">
                                        <td>
                                            <input type="checkbox" class="message-checkbox" value="{{ $message->id }}">
                                        </td>
                                        <td>
                                            @if($filter === 'inbox' && !$message->is_read)
                                                <span class="badge bg-danger" title="Unread">
                                                    <i class="fas fa-circle"></i>
                                                </span>
                                            @elseif($filter === 'inbox')
                                                <span class="badge bg-secondary" title="Read">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($filter === 'inbox')
                                                <strong>{{ $message->sender->name ?? 'N/A' }}</strong>
                                                @if($message->senderDepartment)
                                                    <br><small class="text-muted">
                                                        <i class="fas fa-building me-1"></i>{{ $message->senderDepartment->name }}
                                                    </small>
                                                @endif
                                                @if($message->senderRole)
                                                    <br><small class="text-muted">
                                                        <i class="fas fa-user-shield me-1"></i>{{ $message->senderRole->name }}
                                                    </small>
                                                @endif
                                            @else
                                                <strong>{{ $message->receiver->name ?? 'N/A' }}</strong>
                                                @if($message->receiverDepartment)
                                                    <br><small class="text-muted">
                                                        <i class="fas fa-building me-1"></i>{{ $message->receiverDepartment->name }}
                                                    </small>
                                                @endif
                                                @if($message->receiverRole)
                                                    <br><small class="text-muted">
                                                        <i class="fas fa-user-shield me-1"></i>{{ $message->receiverRole->name }}
                                                    </small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('messages.show', $message) }}" class="text-decoration-none">
                                                <strong>{{ $message->subject }}</strong>
                                            </a>
                                            @if($message->parent_id)
                                                <br><small class="text-muted">Re: {{ $message->parent->subject }}</small>
                                            @endif
                                            <br><small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($message->body), 100) }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $message->created_at->format('M d, Y h:i A') }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('messages.show', $message) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($filter === 'inbox' && !$message->is_read)
                                                <button type="button" class="btn btn-sm btn-success mark-as-read-btn" 
                                                        data-message-id="{{ $message->id }}" title="Mark as Read">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-danger delete-message-btn" 
                                                    data-message-id="{{ $message->id }}" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No messages found.</p>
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
</div>

<!-- Compose Message Modal -->
<div class="modal fade" id="composeMessageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-pencil-alt me-2"></i>Compose Message
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('messages.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Send To <span class="text-danger">*</span></label>
                        <select class="form-select" id="receiverType" name="receiver_type" required>
                            <option value="">Select Type</option>
                            <option value="user">Individual User</option>
                            <option value="department">Department</option>
                            <option value="role">Role</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="userReceiverGroup" style="display: none;">
                        <label class="form-label">Select User <span class="text-danger">*</span></label>
                        <select class="form-select" id="userReceiver" name="receiver_id">
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3" id="departmentReceiverGroup" style="display: none;">
                        <label class="form-label">Select Department <span class="text-danger">*</span></label>
                        <select class="form-select" id="departmentReceiver" name="receiver_id">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3" id="roleReceiverGroup" style="display: none;">
                        <label class="form-label">Select Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="roleReceiver" name="receiver_id">
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="subject" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="body" rows="8" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Receiver type toggle
    const receiverType = document.getElementById('receiverType');
    const userGroup = document.getElementById('userReceiverGroup');
    const deptGroup = document.getElementById('departmentReceiverGroup');
    const roleGroup = document.getElementById('roleReceiverGroup');
    
    receiverType.addEventListener('change', function() {
        userGroup.style.display = 'none';
        deptGroup.style.display = 'none';
        roleGroup.style.display = 'none';
        
        document.getElementById('userReceiver').removeAttribute('required');
        document.getElementById('departmentReceiver').removeAttribute('required');
        document.getElementById('roleReceiver').removeAttribute('required');
        
        if (this.value === 'user') {
            userGroup.style.display = 'block';
            document.getElementById('userReceiver').setAttribute('required', 'required');
        } else if (this.value === 'department') {
            deptGroup.style.display = 'block';
            document.getElementById('departmentReceiver').setAttribute('required', 'required');
        } else if (this.value === 'role') {
            roleGroup.style.display = 'block';
            document.getElementById('roleReceiver').setAttribute('required', 'required');
        }
    });
    
    // Mark as read
    document.querySelectorAll('.mark-as-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            fetch(`/messages/${messageId}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });
    
    // Delete message
    document.querySelectorAll('.delete-message-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to delete this message?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/messages/${messageId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Message deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        }
                    });
                }
            });
        });
    });
});
</script>
@endsection
