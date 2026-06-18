<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $settings = \App\Models\Settings::getSettings();
    @endphp
    <title>@yield('title', $settings->system_name ?? 'Active Force HRM')</title>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        .sidebar.collapsed {
            width: 80px !important;
        }
        .sidebar.collapsed .logo {
            padding: 15px 5px;
            min-height: 80px;
        }
        .sidebar.collapsed .logo img {
            max-width: 50px;
            max-height: 50px;
        }
        .sidebar.collapsed .nav-link span {
            display: none;
        }
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 15px 10px;
            margin: 5px 5px;
        }
        .sidebar.collapsed .nav-link i {
            margin: 0;
        }
        .main-content-wrapper {
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
        }
        @media (min-width: 992px) {
            .sidebar.collapsed ~ .main-content-wrapper {
                width: calc(100% - 80px) !important;
                margin-left: 0 !important;
            }
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #3498db;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        .sidebar .nav-link:hover::before,
        .sidebar .nav-link.active::before {
            transform: scaleY(1);
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(52, 152, 219, 0.2);
            color: white;
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            background-color: #3498db;
            font-weight: 600;
        }
        /* Submenu Styles */
        .nav-item-with-submenu {
            position: relative;
        }
        .nav-link.has-submenu {
            cursor: pointer;
        }
        .nav-link.has-submenu::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: auto;
            transition: transform 0.3s ease;
        }
        .nav-link.has-submenu.expanded::after {
            transform: rotate(180deg);
        }
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background-color: rgba(0, 0, 0, 0.2);
            margin: 0 10px;
            border-radius: 8px;
        }
        .submenu.expanded {
            max-height: 500px;
        }
        .submenu .nav-link {
            padding: 12px 20px 12px 50px;
            margin: 2px 5px;
            font-size: 0.9rem;
        }
        .submenu .nav-link i {
            font-size: 0.85rem;
        }
        .sidebar.collapsed .submenu {
            display: none;
        }
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            right: -18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: 3px solid white;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .sidebar-toggle:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: scale(1.15) rotate(90deg);
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        }
        .sidebar.collapsed .sidebar-toggle {
            right: -18px;
        }
        .sidebar .logo {
            padding: 20px 15px;
            text-align: center;
            color: #ecf0f1;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100px;
            background: transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .sidebar .logo:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        .sidebar .logo img {
            width: 100%;
            max-width: 200px;
            height: auto;
            max-height: 80px;
            object-fit: contain;
            display: block;
            /* filter: brightness(0) invert(1); */
            transition: all 0.3s ease;
        }
        .sidebar .logo:hover img {
            transform: scale(1.05);
        }
        .sidebar .logo-text {
            display: none;
        }
        /* Responsive for mobile devices */
        @media (max-width: 768px) {
            .sidebar .logo {
                padding: 15px 10px;
                min-height: 80px;
            }
            .sidebar .logo img {
                max-width: 100px;
                max-height: 60px;
            }
        }
        @media (max-width: 576px) {
            .sidebar .logo {
                padding: 10px 5px;
                min-height: 60px;
            }
            .sidebar .logo img {
                max-width: 80px;
                max-height: 50px;
            }
        }
        .main-content {
            padding: 20px;
            background-color: #f8f9fa;
            min-height: calc(100vh - 60px);
        }
        .navbar-custom {
            border: 2px solid #005BAA;
            border-radius: 5px;
            background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important;
            box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
            transition: transform 0.2s, box-shadow 0.2s;
            padding: 15px 20px;
            color: white;
            margin-bottom: 20px;
        }
        .navbar-custom:hover {
            box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
        }
        .navbar-custom .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.5rem;
        }
        .navbar-custom .navbar-text {
            color: white !important;
        }
        .navbar-custom .btn-outline-danger {
            border-color: white;
            color: white;
        }
        .navbar-custom .btn-outline-danger:hover {
            background-color: white;
            color: #dc3545;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        .card-header {
            border-bottom: 2px solid #f0f0f0;
            background: white;
            font-weight: 600;
            padding: 15px 20px;
        }
        .card-header.bg-primary {
            border: 2px solid #005BAA;
            border-radius: 5px 5px 0 0;
            background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%) !important;
            box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-header.bg-primary:hover {
            box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
        }
        .card-body {
            padding: 20px;
        }
        .sidebar .nav-link i {
            min-width: 20px;
            text-align: center;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            transition: opacity 0.3s;
        }
        .sidebar-overlay.show {
            display: block;
        }
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1002;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            width: 50px;
            height: 50px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            cursor: pointer;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }
        .mobile-menu-toggle:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .mobile-menu-toggle:active {
            transform: scale(0.95);
        }
        @media (max-width: 991px) {
            .sidebar {
                position: fixed;
                left: -280px;
                z-index: 1000;
                width: 280px !important;
                height: 100vh;
                transition: left 0.3s ease;
                box-shadow: 2px 0 15px rgba(0,0,0,0.3);
            }
            .sidebar.show {
                left: 0;
            }
            .sidebar.collapsed {
                left: -280px;
            }
            .sidebar-toggle {
                display: none;
            }
            .mobile-menu-toggle {
                display: flex;
            }
            .main-content-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .navbar-custom {
                padding-left: 60px;
            }
        }
        @media (max-width: 576px) {
            .sidebar {
                width: 260px !important;
            }
            .main-content {
                padding: 15px;
            }
            .navbar-custom {
                padding: 10px 15px 10px 60px;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            .navbar-custom .d-flex {
                flex-direction: column;
                align-items: flex-end !important;
                gap: 8px !important;
            }
            .navbar-custom .badge {
                font-size: 0.75rem !important;
                padding: 5px 10px !important;
            }
            .navbar-custom .btn-sm {
                padding: 5px 10px;
                font-size: 0.85rem;
            }
        }
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        .message-icon-link:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0" id="sidebar">
                <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar"></button>
                    <i class="fas fa-bars" id="toggleIcon"></i>
                </button>
                @php
                    $settings = \App\Models\Settings::getSettings();
                @endphp
                <a href="{{ route('dashboard') }}" class="logo" style="text-decoration: none;">
                    @if($settings->company_logo)
                        <img src="{{ asset('storage/app/public/' . $settings->company_logo) }}" alt="{{ $settings->company_name ?? 'Logo' }}" class="img-fluid">
                    @else
                        <div class="logo-text">
                            {{ $settings->company_name ?? $settings->system_name ?? 'Active Force HRM' }}
                        </div>
                    @endif
                </a>
                <nav class="nav flex-column mt-3">
                    @php
                        $user = auth()->user();
                    @endphp
                    
                    @if($user->hasPermission('view_dashboard'))
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <span class="ms-2">Dashboard</span>
                    </a>
                    @endif
                    <!-- <a class="nav-link {{ request()->routeIs('reports') ? 'active' : '' }}" href="{{ route('reports') }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="ms-2">Reports</span>
                    </a> -->
                    @if($user->hasPermission('view_hr_staff'))
                    <div class="nav-item-with-submenu">
                        <a class="nav-link has-submenu {{ request()->routeIs('hr*') ? 'active expanded' : '' }}" id="hrMenu">
                            <i class="fas fa-users"></i>
                            <span class="ms-2">HR & Staff</span>
                        </a>
                        <div class="submenu {{ request()->routeIs('hr*') ? 'expanded' : '' }}" id="hrSubmenu">
                            <a class="nav-link {{ request()->routeIs('hr') && !request()->routeIs('hr.department') && !request()->routeIs('hr.designation') ? 'active' : '' }}" href="{{ route('hr') }}">
                                <i class="fas fa-user-friends"></i>
                                <span class="ms-2">Employee</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('hr.department') ? 'active' : '' }}" href="{{ route('hr.department') }}">
                                <i class="fas fa-building"></i>
                                <span class="ms-2">Department</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('hr.designation') ? 'active' : '' }}" href="{{ route('hr.designation') }}">
                                <i class="fas fa-briefcase"></i>
                                <span class="ms-2">Designation</span>
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($user->hasPermission('view_attendance'))
                    <div class="nav-item-with-submenu">
                        <a class="nav-link has-submenu {{ request()->routeIs('attendance.*') ? 'active expanded' : '' }}" id="attendanceMenu">
                            <i class="fas fa-calendar-check"></i>
                            <span class="ms-2">Attendance</span>
                        </a>
                        <div class="submenu {{ request()->routeIs('attendance.*') ? 'expanded' : '' }}" id="attendanceSubmenu">
                            <a class="nav-link {{ request()->routeIs('attendance.mark') ? 'active' : '' }}" href="{{ route('attendance.mark') }}">
                                <i class="fas fa-check-circle"></i>
                                <span class="ms-2">Mark Attendance</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('attendance.view') ? 'active' : '' }}" href="{{ route('attendance.view') }}">
                                <i class="fas fa-eye"></i>
                                <span class="ms-2">View Attendance</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('attendance.leave-types') ? 'active' : '' }}" href="{{ route('attendance.leave-types') }}">
                                <i class="fas fa-users"></i>
                                <span class="ms-2">Leave Types</span>
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($user->hasPermission('view_payment_management'))
                    <a class="nav-link {{ request()->routeIs('payment*') ? 'active' : '' }}" href="{{ route('payment') }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <span class="ms-2">Payment Management</span>
                    </a>
                    @endif
                    
                    @if($user->hasPermission('view_store_inventory'))
                    <a class="nav-link {{ request()->routeIs('store') ? 'active' : '' }}" href="{{ route('store') }}">
                        <i class="fas fa-warehouse"></i>
                        <span class="ms-2">Store & Inventory</span>
                    </a>
                    @endif
                    
                    @if($user->hasPermission('view_sales'))
                    <a class="nav-link {{ request()->routeIs('sales*') ? 'active' : '' }}" href="{{ route('sales') }}">
                        <i class="fas fa-cash-register"></i>
                        <span class="ms-2">Sales</span>
                    </a>
                    @endif
                    
                    @if($user->hasPermission('view_notice'))
                    <a class="nav-link {{ request()->routeIs('notices*') ? 'active' : '' }}" href="{{ route('notices.index') }}">
                        <i class="fas fa-bullhorn"></i>
                        <span class="ms-2">Notice</span>
                    </a>
                    @endif
                    
                    @if($user->hasPermission('view_generator'))
                    <div class="nav-item-with-submenu">
                        <a class="nav-link has-submenu {{ request()->routeIs('generator.*') ? 'active expanded' : '' }}" id="generatorMenu">
                            <i class="fas fa-magic"></i>
                            <span class="ms-2">Generator</span>
                        </a>
                        <div class="submenu {{ request()->routeIs('generator.*') ? 'expanded' : '' }}" id="generatorSubmenu">
                            <a class="nav-link {{ request()->routeIs('generator.visiting-card') ? 'active' : '' }}" href="{{ route('generator.visiting-card') }}">
                                <i class="fas fa-id-card"></i>
                                <span class="ms-2">Visiting Card</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('generator.id-card') ? 'active' : '' }}" href="{{ route('generator.id-card') }}">
                                <i class="fas fa-address-card"></i>
                                <span class="ms-2">ID Card</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('generator.notebook') ? 'active' : '' }}" href="{{ route('generator.notebook') }}">
                                <i class="fas fa-book"></i>
                                <span class="ms-2">Notebook</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('generator.bill') ? 'active' : '' }}" href="{{ route('generator.bill') }}">
                                <i class="fas fa-file-invoice"></i>
                                <span class="ms-2">Bill</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('generator.current-balance') ? 'active' : '' }}" href="{{ route('generator.current-balance') }}">
                                <i class="fas fa-wallet"></i>
                                <span class="ms-2">Current Balance</span>
                            </a>
                            {{-- Invoice menu item removed --}}
                            {{-- <a class="nav-link {{ request()->routeIs('generator.invoice') ? 'active' : '' }}" href="{{ route('generator.invoice') }}">
                                <i class="fas fa-receipt"></i>
                                <span class="ms-2">Invoice</span>
                            </a> --}}
                        </div>
                    </div>
                    @endif
                    
                    @if($user->hasPermission('view_accounts_finance'))
                    <div class="nav-item-with-submenu">
                        <a class="nav-link has-submenu {{ request()->routeIs('income.*') || request()->routeIs('expense.*') || request()->routeIs('accounts.list') ? 'active expanded' : '' }}" id="accountsMenu">
                            <i class="fas fa-calculator"></i>
                            <span class="ms-2">Accounts & Finance</span>
                        </a>
                        <div class="submenu {{ request()->routeIs('income.*') || request()->routeIs('expense.*') || request()->routeIs('accounts.list') ? 'expanded' : '' }}" id="accountsSubmenu">
                            <a class="nav-link {{ request()->routeIs('accounts.list') ? 'active' : '' }}" href="{{ route('accounts.list') }}">
                                <i class="fas fa-list"></i>
                                <span class="ms-2">List</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('income*') ? 'active' : '' }}" href="{{ route('income') }}">
                                <i class="fas fa-dollar-sign"></i>
                                <span class="ms-2">Income</span>
                            </a>
                            <a class="nav-link {{ request()->routeIs('expense*') ? 'active' : '' }}" href="{{ route('expense') }}">
                                <i class="fas fa-money-bill-wave"></i>
                                <span class="ms-2">Expense</span>
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($user->hasPermission('view_role_permission'))
                    <a class="nav-link {{ request()->routeIs('role') ? 'active' : '' }}" href="{{ route('role') }}">
                        <i class="fas fa-user-shield"></i>
                        <span class="ms-2">Role & Permission</span>
                    </a>
                    @endif
                    
                    @if($user->hasPermission('view_settings'))
                    <a class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}" href="{{ route('settings') }}">
                        <i class="fas fa-cog"></i>
                        <span class="ms-2">Settings</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Sidebar Overlay for Mobile -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Main Content -->
            <div class="col-md-10 p-0 main-content-wrapper">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-custom">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">@yield('page-title', 'Dashboard')</span>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-{{ Auth::user()->roleModel && Auth::user()->roleModel->slug === 'super_admin' ? 'danger' : (Auth::user()->roleModel && Auth::user()->roleModel->slug === 'demo' ? 'purple' : (Auth::user()->roleModel && Auth::user()->roleModel->slug === 'employee' ? 'info' : (Auth::user()->roleModel && Auth::user()->roleModel->slug === 'hr' ? 'warning' : 'secondary'))) }} px-3 py-2" style="font-size: 0.85rem; {{ Auth::user()->roleModel && Auth::user()->roleModel->slug === 'demo' ? 'background-color: #6f42c1 !important;' : '' }}">
                                <i class="fas fa-user-shield me-1"></i>
                                @if(Auth::user()->roleModel)
                                    {{ Auth::user()->roleModel->name }}
                                @elseif(Auth::user()->role === 'super_admin')
                                    Super Admin
                                @elseif(Auth::user()->role === 'employee')
                                    Employee
                                @else
                                    User
                                @endif
                            </span>
                            <!-- Message Notification Icon -->
                            <a href="{{ route('messages') }}" class="position-relative text-white text-decoration-none me-3 message-icon-link" style="font-size: 1.3rem; transition: transform 0.2s;" title="Messages" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fas fa-envelope"></i>
                                <span id="messageCountBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; min-width: 18px; padding: 2px 6px; display: none; animation: pulse 2s infinite;">
                                    0
                                </span>
                            </a>
                            <span class="navbar-text me-2 d-none d-md-inline">
                                <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="main-content">
                    @yield('content')
                </div>
                
                <!-- Footer -->
                <footer class="text-center py-3 mt-4" style="background-color: #f8f9fa; border-top: 1px solid #dee2e6; margin-top: auto;">
                    <div class="container-fluid">
                        <p class="mb-0 text-muted">
                            Develop By <a href="http://mahirit.net/" target="_blank" rel="noopener noreferrer" style="color: #dc3545; text-decoration: none; font-weight: 600;">Mahir IT</a> &copy; {{ date('Y') }}
                        </p>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    <script>
        // Sidebar Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const toggleIcon = document.getElementById('toggleIcon');
            const mobileToggle = document.getElementById('mobileMenuToggle');
            const overlay = document.getElementById('sidebarOverlay');
            const mainContentWrapper = document.querySelector('.main-content-wrapper');
            const isMobile = window.innerWidth <= 991;
            
            // Desktop: Check localStorage for saved state
            if (!isMobile) {
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    if (toggleIcon) {
                        toggleIcon.classList.remove('fa-bars');
                        toggleIcon.classList.add('fa-chevron-right');
                    }
                }
            }
            
            // Desktop: Toggle sidebar
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('collapsed');
                    
                    // Update main content width
                    if (mainContentWrapper) {
                        if (sidebar.classList.contains('collapsed')) {
                            mainContentWrapper.style.width = 'calc(100% - 80px)';
                            mainContentWrapper.style.marginLeft = '0';
                        } else {
                            mainContentWrapper.style.width = '';
                            mainContentWrapper.style.marginLeft = '';
                        }
                    }
                    
                    // Update icon
                    if (sidebar.classList.contains('collapsed')) {
                        toggleIcon.classList.remove('fa-bars');
                        toggleIcon.classList.add('fa-chevron-right');
                        localStorage.setItem('sidebarCollapsed', 'true');
                    } else {
                        toggleIcon.classList.remove('fa-chevron-right');
                        toggleIcon.classList.add('fa-bars');
                        localStorage.setItem('sidebarCollapsed', 'false');
                    }
                });
            }
            
            // Set initial main content width if sidebar is collapsed
            if (!isMobile && sidebar.classList.contains('collapsed') && mainContentWrapper) {
                mainContentWrapper.style.width = 'calc(100% - 80px)';
                mainContentWrapper.style.marginLeft = '0';
            }
            
            // Mobile: Toggle sidebar
            function toggleMobileSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            }
            
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleMobileSidebar();
                });
            }
            
            // Close sidebar when clicking overlay
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                });
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (isMobile && sidebar.classList.contains('show')) {
                    if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
                        document.body.style.overflow = '';
                    }
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const newIsMobile = window.innerWidth <= 991;
                if (newIsMobile !== isMobile) {
                    if (newIsMobile) {
                        sidebar.classList.remove('collapsed');
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
                    } else {
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
                        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                        if (isCollapsed) {
                            sidebar.classList.add('collapsed');
                        }
                    }
                }
            });
            
            // Prevent body scroll when sidebar is open on mobile
            if (isMobile && sidebar.classList.contains('show')) {
                document.body.style.overflow = 'hidden';
            }
            
            // Submenu toggle functionality
            const generatorMenu = document.getElementById('generatorMenu');
            const generatorSubmenu = document.getElementById('generatorSubmenu');
            
            if (generatorMenu && generatorSubmenu) {
                generatorMenu.addEventListener('click', function(e) {
                    // Don't prevent default if clicking on a submenu link
                    if (e.target.closest('.submenu')) {
                        return;
                    }
                    e.preventDefault();
                    if (!isMobile && !sidebar.classList.contains('collapsed')) {
                        generatorMenu.classList.toggle('expanded');
                        generatorSubmenu.classList.toggle('expanded');
                    }
                });
                
                // Keep submenu expanded if on a generator page
                if (window.location.pathname.includes('/generator/')) {
                    generatorMenu.classList.add('expanded');
                    generatorSubmenu.classList.add('expanded');
                }
            }
            
            // HR menu toggle functionality
            const hrMenu = document.getElementById('hrMenu');
            const hrSubmenu = document.getElementById('hrSubmenu');
            
            if (hrMenu && hrSubmenu) {
                hrMenu.addEventListener('click', function(e) {
                    // Don't prevent default if clicking on a submenu link
                    if (e.target.closest('.submenu')) {
                        return;
                    }
                    e.preventDefault();
                    if (!isMobile && !sidebar.classList.contains('collapsed')) {
                        hrMenu.classList.toggle('expanded');
                        hrSubmenu.classList.toggle('expanded');
                    }
                });
                
                // Keep submenu expanded if on an HR page
                if (window.location.pathname.includes('/hr')) {
                    hrMenu.classList.add('expanded');
                    hrSubmenu.classList.add('expanded');
                }
            }
            
            // Attendance menu toggle functionality
            const attendanceMenu = document.getElementById('attendanceMenu');
            const attendanceSubmenu = document.getElementById('attendanceSubmenu');
            
            if (attendanceMenu && attendanceSubmenu) {
                attendanceMenu.addEventListener('click', function(e) {
                    if (e.target.closest('.submenu')) {
                        return;
                    }
                    e.preventDefault();
                    if (!isMobile && !sidebar.classList.contains('collapsed')) {
                        attendanceMenu.classList.toggle('expanded');
                        attendanceSubmenu.classList.toggle('expanded');
                    }
                });
                
                // Keep submenu expanded if on an attendance page
                if (window.location.pathname.includes('/attendance')) {
                    attendanceMenu.classList.add('expanded');
                    attendanceSubmenu.classList.add('expanded');
                }
            }
            
            // Accounts menu toggle functionality
            const accountsMenu = document.getElementById('accountsMenu');
            const accountsSubmenu = document.getElementById('accountsSubmenu');
            
            if (accountsMenu && accountsSubmenu) {
                accountsMenu.addEventListener('click', function(e) {
                    if (e.target.closest('.submenu')) {
                        return;
                    }
                    e.preventDefault();
                    if (!isMobile && !sidebar.classList.contains('collapsed')) {
                        accountsMenu.classList.toggle('expanded');
                        accountsSubmenu.classList.toggle('expanded');
                    }
                });
                
                // Keep submenu expanded if on an income or expense page
                if (window.location.pathname.includes('/income') || window.location.pathname.includes('/expense')) {
                    accountsMenu.classList.add('expanded');
                    accountsSubmenu.classList.add('expanded');
                }
            }
        });

        // Load message count
        function loadMessageCount() {
            fetch('{{ route("messages.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('messageCountBadge');
                    if (badge) {
                        if (data.count > 0) {
                            badge.textContent = data.count > 99 ? '99+' : data.count;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                })
                .catch(error => console.error('Error loading message count:', error));
        }

        // Load message count on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadMessageCount();
            
            // Refresh message count every 30 seconds
            setInterval(loadMessageCount, 30000);
        });
    </script>
</body>
</html>

