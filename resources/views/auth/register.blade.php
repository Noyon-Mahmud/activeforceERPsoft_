<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $settings = \App\Models\Settings::getSettings();
    @endphp
    <title>রেজিস্টার - {{ $settings->system_name ?? 'Active Force HRM' }}</title>
    @if($settings->company_favicon)
        @php
            // Try multiple paths for server compatibility
            $faviconPaths = [
                'storage/' . $settings->company_favicon,
                'storage/app/public/' . $settings->company_favicon,
                'public/storage/' . $settings->company_favicon,
            ];
            $faviconUrl = asset('storage/' . $settings->company_favicon);
            foreach ($faviconPaths as $path) {
                if (file_exists(public_path($path)) || file_exists(base_path($path))) {
                    $faviconUrl = asset($path);
                    break;
                }
            }
            // Use Storage URL if available
            try {
                if (\Storage::disk('public')->exists($settings->company_favicon)) {
                    $faviconUrl = \Storage::disk('public')->url($settings->company_favicon);
                }
            } catch (\Exception $e) {
                // Fallback to asset URL
            }
            $faviconExt = strtolower(pathinfo($settings->company_favicon, PATHINFO_EXTENSION));
            $faviconType = $faviconExt === 'ico' ? 'image/x-icon' : ($faviconExt === 'png' ? 'image/png' : 'image/x-icon');
        @endphp
        <link rel="icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .register-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .register-right {
            padding: 60px 40px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="register-card">
                    <div class="row g-0">
                        <div class="col-md-5 register-left">
                            <h2 class="mb-4">Active Force HRM</h2>
                            <p class="lead">নতুন অ্যাকাউন্ট তৈরি করুন</p>
                            <p>আমাদের সিস্টেমে যোগ দিন</p>
                        </div>
                        <div class="col-md-7 register-right">
                            <h3 class="mb-4 text-center">রেজিস্টার করুন</h3>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">নাম</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required autofocus>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">ইমেইল</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">পাসওয়ার্ড</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-register w-100 mb-3">
                                    <i class="fas fa-user-plus me-2"></i>রেজিস্টার করুন
                                </button>
                                <div class="text-center">
                                    <p class="mb-0">ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="{{ route('login') }}" class="text-decoration-none">লগইন করুন</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

