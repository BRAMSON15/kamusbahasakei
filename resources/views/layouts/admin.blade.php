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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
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
            --kei-body-bg: #f8fafc;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--kei-body-bg);
            color: #1e293b;
        }
        
        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .main-content {
            flex-grow: 1;
            min-width: 0;
            overflow-x: hidden;
        }
        
        .top-navbar-admin {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 28px;
        }
        
        .admin-search-input {
            background: #f1f5f9;
            border-radius: 50px;
            padding: 8px 18px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            width: 320px;
        }
        .admin-search-input:focus {
            background: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="main-wrapper">
        <!-- Sidebar matching Sketch 1 -->
        @include('layouts.partials.sidebar')
        
        <div class="main-content d-flex flex-column">
            <!-- Top Navbar matching Sketch 1 -->
            <header class="top-navbar-admin d-flex justify-content-between align-items-center shadow-sm sticky-top">
                <!-- Left: Search Box -->
                <div class="d-flex align-items-center gap-3">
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
                    <!-- Notification Bell Dropdown -->
                    @php
                        $pendingNotifs = \App\Models\Komentar::with('kata')->pending()->latest()->take(5)->get();
                        $pendingNotifCount = \App\Models\Komentar::pending()->count();
                    @endphp
                    <div class="dropdown position-relative">
                        <button type="button" class="btn btn-light rounded-circle shadow-sm p-2 d-flex align-items-center justify-content-center"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                style="width: 40px; height: 40px; border: 1px solid #e2e8f0;">
                            <i class="far fa-bell text-secondary fs-5"></i>
                        </button>
                        @if($pendingNotifCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                {{ $pendingNotifCount }}
                            </span>
                        @endif
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="width: 300px;">
                            <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                <span class="fw-bold small text-dark">Notifikasi Komentar</span>
                                <span class="badge bg-warning-subtle text-warning rounded-pill">{{ $pendingNotifCount }} menunggu</span>
                            </li>
                            @forelse($pendingNotifs as $notif)
                                <li>
                                    <a class="dropdown-item py-2 text-wrap" href="{{ route('admin.komentar.edit', $notif->id) }}">
                                        <div class="small fw-semibold text-dark">{{ $notif->nama }}</div>
                                        <div class="small text-muted">{{ Str::limit($notif->isi, 55) }}</div>
                                    </a>
                                </li>
                            @empty
                                <li class="px-3 py-3 text-center small text-muted">Tidak ada komentar menunggu moderasi</li>
                            @endforelse
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item text-center small text-primary fw-semibold py-2" href="{{ route('admin.komentar.index') }}">
                                    Kelola Semua Komentar
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Admin User Avatar & Name -->
                    <div class="dropdown">
                        <button class="btn btn-light rounded-pill px-3 py-1 shadow-sm d-flex align-items-center gap-2 border" 
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="text-start d-none d-md-block" style="line-height: 1.1;">
                                <span class="d-block fw-bold text-dark small">{{ Auth::user()->name ?? 'Administrator' }}</span>
                                <small class="text-muted" style="font-size: 0.72rem;">Admin</small>
                            </div>
                            <i class="fas fa-chevron-down text-muted small ms-1"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li><a class="dropdown-item py-2" href="{{ route('beranda') }}" target="_blank"><i class="fas fa-globe text-primary me-2"></i>Kunjungi Beranda</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Body -->
            <main class="p-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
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
    @stack('scripts')
</body>
</html>