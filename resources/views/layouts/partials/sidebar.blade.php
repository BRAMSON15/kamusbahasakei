<div class="d-flex flex-column justify-content-between text-white p-3 sidebar-kei" 
     style="width: 265px; min-height: 100vh; background: linear-gradient(180deg, #09152b 0%, #0f2242 52%, #0c2b54 100%); border-right: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 8px 0 30px rgba(9, 21, 43, 0.25);">
    
    <div>
        <!-- Brand Header (Elevated Glass Card) -->
        <div class="d-flex align-items-center gap-3 p-3 rounded-4 mb-4" 
             style="background: linear-gradient(135deg, rgba(255,255,255,0.09) 0%, rgba(255,255,255,0.03) 100%); border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: inset 0 1px 0 rgba(255,255,255,0.12), 0 8px 20px rgba(0,0,0,0.2);">
            <div class="p-2 rounded-3 flex-shrink-0" style="background: rgba(56, 189, 248, 0.15); box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">
                <svg width="30" height="30" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.95"/>
                    <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#38BDF8"/>
                    <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                    <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#FBBF24" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-white" style="letter-spacing: -0.3px; line-height: 1.2;">Kamus Bahasa Kei</h6>
                <small style="font-size: 0.72rem; color: #7dd3fc;">Admin Panel</small>
            </div>
        </div>
        
        <!-- Navigation Menu Items -->
        <nav class="nav flex-column gap-2">
            <!-- Dashboard Link -->
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center gap-3 fw-semibold {{ request()->routeIs('admin.dashboard') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.dashboard') }}">
                <i class="fas fa-home" style="width: 20px;"></i>
                <span>Dashboard</span>
            </a>
            
            <!-- Kelola Kamus (Dropdown) -->
            <div class="nav-item">
                <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center justify-content-between fw-semibold {{ request()->routeIs('admin.kata.*') ? 'active-admin-parent' : 'sidebar-nav-item' }}" 
                   data-bs-toggle="collapse" href="#kelolaKamusMenu" role="button" aria-expanded="{{ request()->routeIs('admin.kata.*') ? 'true' : 'false' }}">
                    <span class="d-flex align-items-center gap-3">
                        <i class="fas fa-book" style="width: 20px;"></i>
                        <span>Kelola Kamus</span>
                    </span>
                    <i class="fas fa-chevron-down small opacity-75"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.kata.*') ? 'show' : '' }}" id="kelolaKamusMenu">
                    <nav class="nav flex-column ms-4 ps-3 my-2 border-start border-info border-opacity-25 gap-1">
                        <a class="nav-link py-1 px-2 rounded-2 small sidebar-sub-item {{ request()->routeIs('admin.kata.index') ? 'active-sub-item' : '' }}" 
                           href="{{ route('admin.kata.index') }}">
                            <i class="fas fa-list-ul me-2 opacity-75"></i>Daftar Kata
                        </a>
                        <a class="nav-link py-1 px-2 rounded-2 small sidebar-sub-item {{ request()->routeIs('admin.kata.create') ? 'active-sub-item' : '' }}" 
                           href="{{ route('admin.kata.create') }}">
                            <i class="fas fa-plus-circle me-2 opacity-75"></i>Tambah Kata
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Kategori -->
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center gap-3 fw-semibold {{ request()->routeIs('admin.kategori.*') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.kategori.index') }}">
                <i class="fas fa-th-large" style="width: 20px;"></i>
                <span>Kategori</span>
            </a>
            
            <!-- Pengguna -->
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center gap-3 fw-semibold {{ request()->routeIs('admin.pengguna.*') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.pengguna.index') }}">
                <i class="fas fa-user-friends" style="width: 20px;"></i>
                <span>Pengguna</span>
            </a>
            
            <!-- Komentar -->
            @php
                $pendingKomentarCount = \App\Models\Komentar::pending()->count();
            @endphp
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center justify-content-between fw-semibold {{ request()->routeIs('admin.komentar.*') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.komentar.index') }}">
                <span class="d-flex align-items-center gap-3">
                    <i class="fas fa-comment-dots" style="width: 20px;"></i>
                    <span>Komentar</span>
                </span>
                @if($pendingKomentarCount > 0)
                    <span class="badge rounded-pill bg-warning text-dark shadow-sm" style="font-size: 0.7rem;">{{ $pendingKomentarCount }}</span>
                @endif
            </a>
            
            <!-- Statistik -->
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center gap-3 fw-semibold {{ request()->routeIs('admin.statistik.*') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.statistik.index') }}">
                <i class="fas fa-chart-bar" style="width: 20px;"></i>
                <span>Statistik</span>
            </a>
            
            <!-- Pengaturan -->
            <a class="nav-link py-2 px-3 rounded-3 d-flex align-items-center gap-3 fw-semibold {{ request()->routeIs('admin.pengaturan.*') ? 'active-admin-item' : 'sidebar-nav-item' }}" 
               href="{{ route('admin.pengaturan.index') }}">
                <i class="fas fa-cog" style="width: 20px;"></i>
                <span>Pengaturan</span>
            </a>
        </nav>
    </div>
    
    <!-- Bottom Culture Illustration -->
    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 text-center px-1">
        <div class="p-3 rounded-4" style="background: linear-gradient(135deg, rgba(2, 132, 199, 0.22) 0%, rgba(14, 165, 233, 0.08) 100%); border: 1px solid rgba(56, 189, 248, 0.25); box-shadow: inset 0 1px 0 rgba(255,255,255,0.12), 0 8px 18px rgba(0,0,0,0.15);">
            <i class="fas fa-sailboat text-info fs-3 mb-2"></i>
            <p class="small mb-0 fst-italic fw-semibold" style="color: #bae6fd; font-size: 0.78rem; line-height: 1.4;">
                "Lestarikan Bahasa Kei untuk Generasi Mendatang"
            </p>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 px-1">
            <a href="{{ route('beranda') }}" class="btn btn-sm rounded-pill px-3 py-1 text-white" style="font-size: 0.75rem; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18);">
                <i class="fas fa-globe me-1"></i> Lihat Web
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none small fw-semibold" title="Keluar">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </div>

</div>

<style>
    .sidebar-nav-item {
        color: #94a3b8 !important;
        transition: all 0.2s ease;
    }
    .sidebar-nav-item:hover {
        color: #f8fafc !important;
        background: rgba(255, 255, 255, 0.07);
        transform: translateX(3px);
    }
    .active-admin-item {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%) !important;
        color: #ffffff !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 8px 18px -4px rgba(2, 132, 199, 0.6);
    }
    .active-admin-parent {
        background: rgba(14, 165, 233, 0.16) !important;
        color: #e0f2fe !important;
        border: 1px solid rgba(56, 189, 248, 0.25);
    }
    .sidebar-sub-item {
        color: #94a3b8 !important;
        transition: all 0.2s ease;
    }
    .sidebar-sub-item:hover {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.06);
    }
    .active-sub-item {
        color: #38bdf8 !important;
        background: rgba(56, 189, 248, 0.12);
        font-weight: 700;
    }
</style>
