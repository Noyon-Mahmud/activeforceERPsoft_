@extends('layouts.app')

@section('title', 'Edit Notice')
@section('page-title', 'Edit Notice')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Notice</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('notices.update', $notice) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                           name="title" value="{{ old('title', $notice->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              name="description" rows="5" required>{{ old('description', $notice->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Priority <span class="text-danger">*</span></label>
                    <select class="form-select @error('priority') is-invalid @enderror" name="priority" required>
                        <option value="low" {{ old('priority', $notice->priority) == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $notice->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $notice->priority) == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('priority', $notice->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                           name="start_date" value="{{ old('start_date', $notice->start_date->format('Y-m-d')) }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                           name="end_date" value="{{ old('end_date', $notice->end_date ? $notice->end_date->format('Y-m-d') : '') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                    <div class="target-audience-container">
                        <select class="form-select target-audience-select @error('target_audience') is-invalid @enderror" 
                                name="target_audience[]" id="targetAudience" multiple required>
                            <option value="all" {{ in_array('all', old('target_audience', $notice->target_audience ?? [])) ? 'selected' : '' }}>All</option>
                            <option value="employees" {{ in_array('employees', old('target_audience', $notice->target_audience ?? [])) ? 'selected' : '' }}>Employees</option>
                            <option value="managers" {{ in_array('managers', old('target_audience', $notice->target_audience ?? [])) ? 'selected' : '' }}>Managers</option>
                            <option value="admin" {{ in_array('admin', old('target_audience', $notice->target_audience ?? [])) ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('target_audience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="selected-audience-badges" id="selectedAudienceBadges"></div>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle me-1"></i>Hold Ctrl (Windows) or Cmd (Mac) to select multiple options
                        </small>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                               {{ old('is_active', $notice->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('notices.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Update Notice
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .target-audience-container {
        position: relative;
    }
    .target-audience-select {
        min-height: 120px;
    }
    .selected-audience-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }
    .audience-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .audience-badge .remove-btn {
        cursor: pointer;
        font-weight: bold;
        opacity: 0.7;
    }
    .audience-badge .remove-btn:hover {
        opacity: 1;
    }
</style>

<script>
const targetAudienceSelect = document.getElementById('targetAudience');
const selectedBadges = document.getElementById('selectedAudienceBadges');

function updateSelectedBadges() {
    const selected = Array.from(targetAudienceSelect.selectedOptions).map(opt => opt.value);
    selectedBadges.innerHTML = '';
    
    selected.forEach(value => {
        const badge = document.createElement('span');
        badge.className = `audience-badge bg-${getBadgeColor(value)} text-white`;
        badge.innerHTML = `
            <i class="fas fa-${getIcon(value)}"></i>
            <span>${getLabel(value)}</span>
            <span class="remove-btn" onclick="removeAudience('${value}')">×</span>
        `;
        selectedBadges.appendChild(badge);
    });
}

function getBadgeColor(value) {
    const colors = {
        'all': 'primary',
        'employees': 'success',
        'managers': 'warning',
        'admin': 'danger'
    };
    return colors[value] || 'secondary';
}

function getIcon(value) {
    const icons = {
        'all': 'users',
        'employees': 'user-friends',
        'managers': 'user-tie',
        'admin': 'user-shield'
    };
    return icons[value] || 'user';
}

function getLabel(value) {
    return value.charAt(0).toUpperCase() + value.slice(1);
}

function removeAudience(value) {
    const option = Array.from(targetAudienceSelect.options).find(opt => opt.value === value);
    if (option) {
        option.selected = false;
        updateSelectedBadges();
    }
}

targetAudienceSelect.addEventListener('change', function() {
    updateSelectedBadges();
    const selected = Array.from(this.selectedOptions).map(opt => opt.value);
    if (selected.includes('all') && selected.length > 1) {
        Array.from(this.options).forEach(opt => {
            if (opt.value !== 'all') {
                opt.selected = false;
            }
        });
        updateSelectedBadges();
    }
});

updateSelectedBadges();
</script>
@endsection

