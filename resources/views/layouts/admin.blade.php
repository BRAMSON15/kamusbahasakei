<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Admin - Kamus Bahasa Kei - @yield('title', 'Dashboard')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --bs-primary: #0284c7;
            --bs-primary-rgb: 2, 132, 199;
            --kei-navy: #0c2b54;
            --kei-ocean: #0284c7;
            --kei-sky: #38bdf8;
            --kei-body-bg: #eef3f9;
            --kei-shadow-sm: 0 4px 12px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
            --kei-shadow-md: 0 12px 28px -6px rgba(12, 43, 84, 0.09), 0 4px 12px -2px rgba(12, 43, 84, 0.05);
            --kei-shadow-lg: 0 20px 42px -10px rgba(12, 43, 84, 0.14), 0 8px 18px -4px rgba(12, 43, 84, 0.06);
        }
        
        html, body {
            height: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--kei-body-bg);
            color: #1e293b;
        }
        
        .main-wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar-kei {
            width: 265px;
            height: 100vh;
            flex-shrink: 0;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.35) transparent;
        }
        .sidebar-kei::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-kei::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.35);
            border-radius: 999px;
        }
        
        .main-content {
            flex-grow: 1;
            min-width: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
            background:
                radial-gradient(circle at 92% 6%, rgba(56, 189, 248, 0.13) 0%, transparent 38%),
                radial-gradient(circle at 8% 88%, rgba(2, 132, 199, 0.08) 0%, transparent 36%),
                linear-gradient(180deg, #f3f7fc 0%, #eaf0f7 100%);
        }

        /* Glassmorphic Elevated Top Navbar */
        .top-navbar-admin {
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 6px 24px -6px rgba(12, 43, 84, 0.07);
            padding: 12px 28px;
            z-index: 1020;
        }
        
        .admin-search-input {
            background: linear-gradient(180deg, #f1f5f9 0%, #f8fafc 100%);
            border-radius: 50px;
            padding: 9px 18px;
            border: 1px solid #e2e8f0;
            box-shadow: inset 0 2px 4px rgba(15, 23, 42, 0.04);
            font-size: 0.9rem;
            width: 320px;
            transition: all 0.25s ease;
        }
        .admin-search-input:focus {
            background: #ffffff;
            border-color: #38bdf8;
            box-shadow: 0 6px 18px -4px rgba(2, 132, 199, 0.18), 0 0 0 4px rgba(2, 132, 199, 0.12);
        }

        .nav-icon-btn-3d {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 10px -2px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: all 0.2s ease;
        }
        .nav-icon-btn-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(2, 132, 199, 0.18);
        }

        .profile-pill-3d {
            background: linear-gradient(180deg, #ffffff 0%, #f4f7fb 100%);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: all 0.2s ease;
        }
        .profile-pill-3d:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -4px rgba(2, 132, 199, 0.16);
        }

        /* Non-flat Elevated Cards */
        .kei-card {
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
            border-radius: 20px !important;
            border: 1px solid rgba(226, 232, 240, 0.95) !important;
            box-shadow: var(--kei-shadow-md), inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .kei-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: var(--kei-shadow-lg), inset 0 1px 0 rgba(255, 255, 255, 1) !important;
        }
        .kei-card-header {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
        }

        /* Non-flat Stat Cards */
        .kei-stat-card {
            background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: var(--kei-shadow-md), inset 0 1px 0 rgba(255, 255, 255, 1);
            padding: 20px 22px;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .kei-stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, rgba(2, 132, 199, 0.28), transparent);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .kei-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--kei-shadow-lg);
        }
        .kei-stat-card:hover::after {
            opacity: 1;
        }

        /* 3D Glossy Icon Containers */
        .kei-icon-3d {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.45), 0 8px 16px -4px rgba(15, 23, 42, 0.22);
        }
        .kei-icon-blue {
            background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(2, 132, 199, 0.42);
        }
        .kei-icon-green {
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(16, 185, 129, 0.42);
        }
        .kei-icon-purple {
            background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(139, 92, 246, 0.42);
        }
        .kei-icon-amber {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(245, 158, 11, 0.42);
        }
        .kei-icon-red {
            background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(239, 68, 68, 0.42);
        }
        .kei-icon-cyan {
            background: linear-gradient(135deg, #22d3ee 0%, #0891b2 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 8px 16px -4px rgba(6, 182, 212, 0.42);
        }

        /* Non-flat Tactile Buttons */
        .btn-kei-primary {
            background: linear-gradient(180deg, #0ea5e9 0%, #0284c7 100%);
            border: 1px solid #0284c7;
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 6px 16px -4px rgba(2, 132, 199, 0.5);
            transition: all 0.2s ease;
        }
        .btn-kei-primary:hover, .btn-kei-primary:focus {
            background: linear-gradient(180deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 10px 22px -4px rgba(2, 132, 199, 0.55);
        }
        .btn-kei-primary:active {
            transform: translateY(0);
        }

        .btn-kei-success {
            background: linear-gradient(180deg, #10b981 0%, #059669 100%);
            border: 1px solid #059669;
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), 0 6px 16px -4px rgba(16, 185, 129, 0.45);
            transition: all 0.2s ease;
        }
        .btn-kei-success:hover {
            background: linear-gradient(180deg, #059669 0%, #047857 100%);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-kei-warning {
            background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 100%);
            border: 1px solid #f59e0b;
            color: #0f172a;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 6px 14px -4px rgba(245, 158, 11, 0.45);
            transition: all 0.2s ease;
        }
        .btn-kei-warning:hover {
            transform: translateY(-2px);
            color: #0f172a;
        }

        .btn-kei-danger {
            background: linear-gradient(180deg, #f87171 0%, #dc2626 100%);
            border: 1px solid #dc2626;
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25), 0 6px 14px -4px rgba(220, 38, 38, 0.45);
            transition: all 0.2s ease;
        }
        .btn-kei-danger:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-kei-soft {
            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
            border: 1px solid #dbe3ee;
            color: #334155;
            font-weight: 600;
            box-shadow: 0 3px 8px -2px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: all 0.2s ease;
        }
        .btn-kei-soft:hover {
            background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
            color: #0c2b54;
            transform: translateY(-1px);
        }

        /* Page Header Banner (Non-flat depth) */
        .kei-page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);
            border-radius: 20px;
            border: 1px solid #dbeafe;
            box-shadow: var(--kei-shadow-sm), inset 0 1px 0 rgba(255, 255, 255, 1);
            padding: 20px 24px;
            margin-bottom: 1.5rem;
        }

        /* Recessed Modern Form Controls */
        .kei-form .form-control,
        .kei-form .form-select,
        .kei-filter-bar .form-control,
        .kei-filter-bar .form-select {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background-color: #fbfdff;
            box-shadow: inset 0 2px 4px rgba(15, 23, 42, 0.03);
            padding: 0.6rem 0.9rem;
            transition: all 0.2s ease;
        }
        .kei-form .form-control:focus,
        .kei-form .form-select:focus,
        .kei-filter-bar .form-control:focus,
        .kei-filter-bar .form-select:focus {
            background-color: #ffffff;
            border-color: #0ea5e9;
            box-shadow: 0 4px 12px -2px rgba(2, 132, 199, 0.14), 0 0 0 4px rgba(2, 132, 199, 0.11);
        }
        .kei-form .input-group .form-control {
            border-radius: 0 12px 12px 0;
        }
        .kei-form .input-group .input-group-text {
            border-radius: 12px 0 0 12px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
            border: 1px solid #cbd5e1;
        }

        /* Modern Table Aesthetics */
        .kei-table thead th {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #475569;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 16px;
        }
        .kei-table tbody tr {
            transition: all 0.18s ease;
        }
        .kei-table tbody tr:hover {
            background-color: #f4f9ff !important;
        }
        .kei-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Action Pills inside Tables */
        .kei-action-group {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }
        .kei-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
            transition: all 0.18s ease;
            padding: 0;
        }
        .kei-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px -2px rgba(15, 23, 42, 0.14);
        }

        /* Elevated Alerts */
        .kei-alert {
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: var(--kei-shadow-sm);
        }

        /* Responsive Sidebar Drawer on Mobile */
        @media (max-width: 991.98px) {
            .sidebar-kei {
                position: fixed;
                left: -280px;
                top: 0;
                bottom: 0;
                z-index: 1045;
                transition: left 0.28s ease;
            }
            .sidebar-kei.show-mobile {
                left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                backdrop-filter: blur(3px);
                z-index: 1040;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="main-wrapper">
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar()"></div>

        <!-- Sidebar -->
        @include('layouts.partials.sidebar')
        
        <div class="main-content d-flex flex-column">
            <!-- Glassmorphic Top Navbar -->
            <header class="top-navbar-admin d-flex justify-content-between align-items-center sticky-top">
                <!-- Left: Mobile Menu + Search Box -->
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn nav-icon-btn-3d d-lg-none d-flex align-items-center justify-content-center"
                            onclick="toggleAdminSidebar()" aria-label="Toggle Menu">
                        <i class="fas fa-bars text-dark"></i>
                    </button>

                    <form action="{{ route('admin.kata.index') }}" method="GET" class="d-none d-sm-block">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                            <input type="text" name="search" class="form-control admin-search-input ps-5" 
                                   value="{{ request('search') }}"
                                   placeholder="Cari kata, arti, atau kategori...">
                        </div>
                    </form>
                </div>
                
                <!-- Right: Notification & Admin Profile -->
                <div class="d-flex align-items-center gap-3">
                    @php
                        $pendingNotifs = \App\Models\Komentar::with('kata')->pending()->latest()->take(5)->get();
                        $pendingNotifCount = \App\Models\Komentar::pending()->count();
                    @endphp
                    <div class="dropdown position-relative">
                        <button type="button" class="btn nav-icon-btn-3d p-2 d-flex align-items-center justify-content-center"
                                data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi Komentar">
                            <i class="far fa-bell text-secondary fs-5"></i>
                        </button>
                        @if($pendingNotifCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" style="font-size: 0.65rem;">
                                {{ $pendingNotifCount }}
                            </span>
                        @endif
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2" style="width: 310px;">
                            <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                <span class="fw-bold small text-dark">Notifikasi Komentar</span>
                                <span class="badge bg-warning-subtle text-warning rounded-pill">{{ $pendingNotifCount }} menunggu</span>
                            </li>
                            @forelse($pendingNotifs as $notif)
                                <li>
                                    <a class="dropdown-item py-2 px-3 rounded-3 text-wrap" href="{{ route('admin.komentar.edit', $notif->id) }}">
                                        <div class="small fw-semibold text-dark">{{ $notif->nama }}</div>
                                        <div class="small text-muted">{{ Str::limit($notif->isi, 55) }}</div>
                                    </a>
                                </li>
                            @empty
                                <li class="px-3 py-3 text-center small text-muted">Tidak ada komentar menunggu moderasi</li>
                            @endforelse
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item text-center small text-primary fw-semibold py-2 rounded-3" href="{{ route('admin.komentar.index') }}">
                                    Kelola Semua Komentar
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Admin User Avatar & Name -->
                    <div class="dropdown">
                        <button class="btn profile-pill-3d rounded-pill px-3 py-1 d-flex align-items-center gap-2" 
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle kei-icon-blue d-flex align-items-center justify-content-center fw-bold text-white" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="text-start d-none d-md-block" style="line-height: 1.15;">
                                <span class="d-block fw-bold text-dark small">{{ Auth::user()->name ?? 'Administrator' }}</span>
                                <small class="text-muted" style="font-size: 0.72rem;">Administrator</small>
                            </div>
                            <i class="fas fa-chevron-down text-muted small ms-1"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2">
                            <li><a class="dropdown-item py-2 rounded-3" href="{{ route('admin.pengaturan.index') }}"><i class="fas fa-cog text-primary me-2"></i>Pengaturan</a></li>
                            <li><a class="dropdown-item py-2 rounded-3" href="{{ route('beranda') }}" target="_blank"><i class="fas fa-globe text-info me-2"></i>Kunjungi Beranda</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 rounded-3 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Body -->
            <main class="p-3 p-md-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success kei-alert alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger kei-alert alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.querySelector('.sidebar-kei');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('show-mobile');
                backdrop.classList.toggle('show');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
