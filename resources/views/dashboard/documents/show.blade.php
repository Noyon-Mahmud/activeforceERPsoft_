@extends('layouts.app')

@section('title', 'View Document - ' . $document->title)
@section('page-title', 'View Document')

@section('content')
<!-- Sweet Alert 2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .document-detail-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .document-detail-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    .file-preview {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .file-icon-large {
        font-size: 6rem;
        margin-bottom: 20px;
    }
    .file-icon-large.pdf { color: #e74c3c; }
    .file-icon-large.word { color: #3498db; }
    .file-icon-large.excel { color: #27ae60; }
    .file-icon-large.image { color: #f39c12; }
    .info-item {
        padding: 15px;
        border-bottom: 1px solid #e9ecef;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #667eea;
        margin-bottom: 5px;
    }
    .info-value {
        color: #333;
    }
</style>

<div class="row">
    <div class="col-md-8">
        <!-- Document Preview -->
        <div class="card document-detail-card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Document Preview</h5>
            </div>
            <div class="card-body">
                <div class="file-preview">
                    <i class="fas {{ $document->file_icon }} file-icon-large {{ strtolower($document->file_type ?? '') }}"></i>
                    <h4 class="mt-3">{{ $document->title }}</h4>
                    <p class="text-muted mb-4">{{ $document->file_name }}</p>
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-download me-2"></i>Download Document
                        </a>
                        @if(in_array(strtolower($document->file_type ?? ''), ['pdf']))
                            <a href="{{ route('hr.document.view', $document) }}" target="_blank" class="btn btn-info btn-lg">
                                <i class="fas fa-external-link-alt me-2"></i>View in Browser
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Document Information -->
        <div class="card document-detail-card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Document Information</h5>
            </div>
            <div class="card-body p-0">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-heading me-2"></i>Title</div>
                    <div class="info-value">{{ $document->title }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-folder me-2"></i>Category</div>
                    <div class="info-value">
                        <span class="badge bg-info">{{ $document->category }}</span>
                    </div>
                </div>
                @if($document->description)
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-align-left me-2"></i>Description</div>
                    <div class="info-value">{{ $document->description }}</div>
                </div>
                @endif
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-file me-2"></i>File Name</div>
                    <div class="info-value"><small>{{ $document->file_name }}</small></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-file-code me-2"></i>File Type</div>
                    <div class="info-value">
                        <span class="badge bg-secondary">{{ strtoupper($document->file_type ?? 'N/A') }}</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-weight me-2"></i>File Size</div>
                    <div class="info-value">{{ $document->formatted_file_size }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-user me-2"></i>Uploaded By</div>
                    <div class="info-value">{{ $document->uploader->name ?? 'N/A' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-calendar me-2"></i>Upload Date</div>
                    <div class="info-value">{{ $document->upload_date->format('F d, Y h:i A') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-toggle-on me-2"></i>Status</div>
                    <div class="info-value">
                        @if($document->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card document-detail-card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('documents.download', $document) }}" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Download
                    </a>
                    <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Document
                    </a>
                    <button type="button" class="btn btn-danger w-100" onclick="deleteDocument({{ $document->id }}, '{{ route('documents.destroy', $document) }}')">
                        <i class="fas fa-trash me-2"></i>Delete Document
                    </button>
                    <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Delete Document with Sweet Alert
function deleteDocument(documentId, deleteUrl) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = deleteUrl;
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add method spoofing
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endsection

