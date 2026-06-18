@extends('layouts.app')

@section('title', 'Create Notice')
@section('page-title', 'Create Notice')

@section('content')
<style>
    .message-suggestions {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
        border-left: 4px solid #007bff;
    }
    .suggestion-item {
        padding: 8px 12px;
        margin: 5px 0;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    .suggestion-item:hover {
        background: #e7f3ff;
        border-color: #007bff;
        transform: translateX(5px);
    }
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

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Create New Notice</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('notices.store') }}" method="POST" id="noticeForm">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                           name="title" id="noticeTitle" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              name="description" id="noticeDescription" rows="5" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <!-- Auto Message Suggestions -->
                    <div class="message-suggestions" id="messageSuggestions" style="display: none;">
                        <h6 class="mb-3"><i class="fas fa-lightbulb me-2 text-warning"></i>Message Suggestions:</h6>
                        <div id="suggestionsList"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Priority <span class="text-danger">*</span></label>
                    <select class="form-select @error('priority') is-invalid @enderror" name="priority" id="noticePriority" required>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                           name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                           name="end_date" value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                    <div class="target-audience-container">
                        <select class="form-select target-audience-select @error('target_audience') is-invalid @enderror" 
                                name="target_audience[]" id="targetAudience" multiple required>
                            <option value="all">All</option>
                            <option value="employees">Employees</option>
                            <option value="managers">Managers</option>
                            <option value="admin">Admin</option>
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
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                               {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('notices.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Create Notice
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Message Suggestions
const messageSuggestions = {
    'urgent': [
        'URGENT: Immediate action required. Please review and respond as soon as possible.',
        'URGENT NOTICE: This requires your immediate attention. Please act promptly.',
        'CRITICAL: Please read and take necessary action immediately.'
    ],
    'high': [
        'Important Notice: Please review this information carefully and take appropriate action.',
        'High Priority: Your attention is required. Please review at your earliest convenience.',
        'Important Update: Please read and acknowledge this notice.'
    ],
    'medium': [
        'Notice: Please review the following information when you have a moment.',
        'Update: Please take a moment to review this notice.',
        'Information: Please be aware of the following updates.'
    ],
    'low': [
        'FYI: For your information and reference.',
        'General Notice: Please review when convenient.',
        'Information: Please note the following details.'
    ]
};

// Auto suggest messages based on priority
document.getElementById('noticePriority').addEventListener('change', function() {
    const priority = this.value;
    const descriptionField = document.getElementById('noticeDescription');
    const suggestionsDiv = document.getElementById('messageSuggestions');
    const suggestionsList = document.getElementById('suggestionsList');
    
    if (messageSuggestions[priority] && descriptionField.value.trim() === '') {
        suggestionsList.innerHTML = '';
        messageSuggestions[priority].forEach((suggestion, index) => {
            const item = document.createElement('div');
            item.className = 'suggestion-item';
            item.innerHTML = `<i class="fas fa-quote-left me-2 text-primary"></i>${suggestion}`;
            item.onclick = () => {
                descriptionField.value = suggestion;
                suggestionsDiv.style.display = 'none';
            };
            suggestionsList.appendChild(item);
        });
        suggestionsDiv.style.display = 'block';
    } else {
        suggestionsDiv.style.display = 'none';
    }
});

// Hide suggestions when user starts typing
document.getElementById('noticeDescription').addEventListener('input', function() {
    if (this.value.trim().length > 0) {
        document.getElementById('messageSuggestions').style.display = 'none';
    }
});

// Target Audience Multi-select with badges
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

targetAudienceSelect.addEventListener('change', updateSelectedBadges);
updateSelectedBadges();

// Handle 'all' selection - if 'all' is selected, deselect others
targetAudienceSelect.addEventListener('change', function() {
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
</script>
@endsection

