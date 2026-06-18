@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Company Profile Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-building me-2"></i>Company Profile</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                           id="company_name" name="company_name" value="{{ old('company_name', $settings->company_name) }}">
                    @error('company_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('company_email') is-invalid @enderror" 
                           id="company_email" name="company_email" value="{{ old('company_email', $settings->company_email) }}">
                    @error('company_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_phone" class="form-label">Phone</label>
                    <input type="text" class="form-control @error('company_phone') is-invalid @enderror" 
                           id="company_phone" name="company_phone" value="{{ old('company_phone', $settings->company_phone) }}">
                    @error('company_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_website" class="form-label">Website</label>
                    <input type="url" class="form-control @error('company_website') is-invalid @enderror" 
                           id="company_website" name="company_website" value="{{ old('company_website', $settings->company_website) }}">
                    @error('company_website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label for="company_address" class="form-label">Address</label>
                    <textarea class="form-control @error('company_address') is-invalid @enderror" 
                              id="company_address" name="company_address" rows="3">{{ old('company_address', $settings->company_address) }}</textarea>
                    @error('company_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_logo" class="form-label">Logo</label>
                    <input type="file" class="form-control @error('company_logo') is-invalid @enderror" 
                           id="company_logo" name="company_logo" accept="image/*">
                    @error('company_logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($settings->company_logo)
                        <div class="mt-2">
                            <img src="{{ asset('storage/app/public/' . $settings->company_logo) }}" alt="Logo" style="max-height: 100px;">
                        </div>
                    @endif
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_favicon" class="form-label">Favicon</label>
                    <input type="file" class="form-control @error('company_favicon') is-invalid @enderror" 
                           id="company_favicon" name="company_favicon" accept="image/x-icon,image/png,image/jpg">
                    @error('company_favicon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($settings->company_favicon)
                        <div class="mt-2">
                            <img src="{{ asset('storage/app/public/' . $settings->company_favicon) }}" alt="Favicon" style="max-height: 32px; width: 32px;">
                        </div>
                    @endif
                    <small class="text-muted">Size: 32x32px or 16x16px (PNG/ICO)</small>
                </div>
            </div>
        </div>
    </div>

    <!-- System Settings Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-cog me-2"></i>System Settings</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="system_name" class="form-label">System Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('system_name') is-invalid @enderror" 
                           id="system_name" name="system_name" value="{{ old('system_name', $settings->system_name) }}" required>
                    @error('system_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="timezone" class="form-label">Timezone <span class="text-danger">*</span></label>
                    <select class="form-select @error('timezone') is-invalid @enderror" id="timezone" name="timezone" required>
                        <option value="Asia/Dhaka" {{ old('timezone', $settings->timezone) == 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (BDT)</option>
                        <option value="UTC" {{ old('timezone', $settings->timezone) == 'UTC' ? 'selected' : '' }}>UTC</option>
                    </select>
                    @error('timezone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_format" class="form-label">তারিখ ফরম্যাট <span class="text-danger">*</span></label>
                    <select class="form-select @error('date_format') is-invalid @enderror" id="date_format" name="date_format" required>
                        <option value="d/m/Y" {{ old('date_format', $settings->date_format) == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                        <option value="Y-m-d" {{ old('date_format', $settings->date_format) == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                        <option value="m/d/Y" {{ old('date_format', $settings->date_format) == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                    </select>
                    @error('date_format')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="time_format" class="form-label">সময় ফরম্যাট <span class="text-danger">*</span></label>
                    <select class="form-select @error('time_format') is-invalid @enderror" id="time_format" name="time_format" required>
                        <option value="H:i" {{ old('time_format', $settings->time_format) == 'H:i' ? 'selected' : '' }}>24 Hour (HH:MM)</option>
                        <option value="h:i A" {{ old('time_format', $settings->time_format) == 'h:i A' ? 'selected' : '' }}>12 Hour (HH:MM AM/PM)</option>
                    </select>
                    @error('time_format')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="currency" class="form-label">Currency <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('currency') is-invalid @enderror" 
                           id="currency" name="currency" value="{{ old('currency', $settings->currency) }}" required>
                    @error('currency')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="currency_symbol" class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('currency_symbol') is-invalid @enderror" 
                           id="currency_symbol" name="currency_symbol" value="{{ old('currency_symbol', $settings->currency_symbol) }}" required>
                    @error('currency_symbol')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="language" class="form-label">Language <span class="text-danger">*</span></label>
                            <select class="form-select @error('language') is-invalid @enderror" id="language" name="language" required>
                                <option value="bn" {{ old('language', $settings->language) == 'bn' ? 'selected' : '' }}>Bengali</option>
                                <option value="en" {{ old('language', $settings->language) == 'en' ? 'selected' : '' }}>English</option>
                            </select>
                    @error('language')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Email Configuration Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>ইমেইল কনফিগারেশন</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="mail_driver" class="form-label">মেইল ড্রাইভার</label>
                    <select class="form-select @error('mail_driver') is-invalid @enderror" id="mail_driver" name="mail_driver">
                        <option value="smtp" {{ old('mail_driver', $settings->mail_driver) == 'smtp' ? 'selected' : '' }}>SMTP</option>
                        <option value="mail" {{ old('mail_driver', $settings->mail_driver) == 'mail' ? 'selected' : '' }}>Mail</option>
                    </select>
                    @error('mail_driver')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_host" class="form-label">মেইল হোস্ট</label>
                    <input type="text" class="form-control @error('mail_host') is-invalid @enderror" 
                           id="mail_host" name="mail_host" value="{{ old('mail_host', $settings->mail_host) }}">
                    @error('mail_host')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_port" class="form-label">পোর্ট</label>
                    <input type="text" class="form-control @error('mail_port') is-invalid @enderror" 
                           id="mail_port" name="mail_port" value="{{ old('mail_port', $settings->mail_port) }}">
                    @error('mail_port')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_encryption" class="form-label">এনক্রিপশন</label>
                    <select class="form-select @error('mail_encryption') is-invalid @enderror" id="mail_encryption" name="mail_encryption">
                        <option value="">None</option>
                        <option value="tls" {{ old('mail_encryption', $settings->mail_encryption) == 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ old('mail_encryption', $settings->mail_encryption) == 'ssl' ? 'selected' : '' }}>SSL</option>
                    </select>
                    @error('mail_encryption')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_username" class="form-label">ইউজারনেম</label>
                    <input type="text" class="form-control @error('mail_username') is-invalid @enderror" 
                           id="mail_username" name="mail_username" value="{{ old('mail_username', $settings->mail_username) }}">
                    @error('mail_username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_password" class="form-label">পাসওয়ার্ড</label>
                    <input type="password" class="form-control @error('mail_password') is-invalid @enderror" 
                           id="mail_password" name="mail_password" value="{{ old('mail_password', $settings->mail_password) }}">
                    @error('mail_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_from_address" class="form-label">থেকে (ইমেইল)</label>
                    <input type="email" class="form-control @error('mail_from_address') is-invalid @enderror" 
                           id="mail_from_address" name="mail_from_address" value="{{ old('mail_from_address', $settings->mail_from_address) }}">
                    @error('mail_from_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="mail_from_name" class="form-label">থেকে (নাম)</label>
                    <input type="text" class="form-control @error('mail_from_name') is-invalid @enderror" 
                           id="mail_from_name" name="mail_from_name" value="{{ old('mail_from_name', $settings->mail_from_name) }}">
                    @error('mail_from_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- General Settings Section -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i>General Settings</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="session_timeout" class="form-label">Session Timeout (Minutes) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('session_timeout') is-invalid @enderror" 
                           id="session_timeout" name="session_timeout" value="{{ old('session_timeout', $settings->session_timeout) }}" required min="1">
                    @error('session_timeout')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="maintenance_mode" class="form-label">Maintenance Mode</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                               value="1" {{ old('maintenance_mode', $settings->maintenance_mode) ? 'checked' : '' }}>
                        <label class="form-check-label" for="maintenance_mode">
                            Enable Maintenance Mode
                        </label>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="footer_text" class="form-label">Footer Text</label>
                    <textarea class="form-control @error('footer_text') is-invalid @enderror" 
                              id="footer_text" name="footer_text" rows="2">{{ old('footer_text', $settings->footer_text) }}</textarea>
                    @error('footer_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="card">
        <div class="card-body">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save me-2"></i>Save Settings
            </button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-times me-2"></i>Cancel
            </a>
        </div>
    </div>
</form>
@endsection
