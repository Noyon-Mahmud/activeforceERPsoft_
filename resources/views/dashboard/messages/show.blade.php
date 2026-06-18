@extends('layouts.app')

@section('title', 'View Message')

@section('page-title', 'View Message')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope-open me-2"></i>Message Details
                    </h5>
                    <div>
                        <a href="{{ route('messages') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Back to Messages
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Original Message -->
                    <div class="border rounded p-4 mb-4 {{ !$message->is_read ? 'bg-light' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5>{{ $message->subject }}</h5>
                                <div class="text-muted small">
                                    <strong>From:</strong> {{ $message->sender->name ?? 'N/A' }}
                                    @if($message->senderDepartment)
                                        <span class="ms-2">
                                            <i class="fas fa-building me-1"></i>{{ $message->senderDepartment->name }}
                                        </span>
                                    @endif
                                    @if($message->senderRole)
                                        <span class="ms-2">
                                            <i class="fas fa-user-shield me-1"></i>{{ $message->senderRole->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    <strong>To:</strong> 
                                    @if($message->receiver_id)
                                        {{ $message->receiver->name ?? 'N/A' }}
                                    @endif
                                    @if($message->receiverDepartment)
                                        <span class="ms-2">
                                            <i class="fas fa-building me-1"></i>{{ $message->receiverDepartment->name }}
                                        </span>
                                    @endif
                                    @if($message->receiverRole)
                                        <span class="ms-2">
                                            <i class="fas fa-user-shield me-1"></i>{{ $message->receiverRole->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-clock me-1"></i>{{ $message->created_at->format('M d, Y h:i A') }}
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="message-body">
                            {!! nl2br(e($message->body)) !!}
                        </div>
                    </div>

                    <!-- Replies -->
                    @if($message->replies->count() > 0)
                        <h6 class="mb-3">
                            <i class="fas fa-reply me-2"></i>Replies ({{ $message->replies->count() }})
                        </h6>
                        @foreach($message->replies as $reply)
                            <div class="border rounded p-3 mb-3 ms-5" style="background-color: #f8f9fa;">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong>{{ $reply->sender->name ?? 'N/A' }}</strong>
                                        <small class="text-muted ms-2">
                                            <i class="fas fa-clock me-1"></i>{{ $reply->created_at->format('M d, Y h:i A') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="message-body">
                                    {!! nl2br(e($reply->body)) !!}
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Reply Form -->
                    @if($message->sender_id != Auth::id() || $message->replies->count() > 0)
                        <div class="mt-4">
                            <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#replyForm">
                                <i class="fas fa-reply me-2"></i>Reply
                            </button>
                            
                            <div class="collapse mt-3" id="replyForm">
                                <div class="card card-body">
                                    <form action="{{ route('messages.reply', $message) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Your Reply <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="body" rows="5" required placeholder="Type your reply here..."></textarea>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-secondary me-2" data-bs-toggle="collapse" data-bs-target="#replyForm">Cancel</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-paper-plane me-2"></i>Send Reply
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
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
@endsection
