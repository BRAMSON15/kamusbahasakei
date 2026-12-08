<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2 shadow-sm" style="transition: background-color 0.3s ease;">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center fw-bold text-decoration-none" href="{{ route('beranda') }}">
            <svg width="38" height="38" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2 flex-shrink-0">
                <!-- Sun / Cultural Glow -->
                <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.9"/>
                <!-- Open Book Pages (Kei Blue) -->
                <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#0284C7"/>
                <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                <!-- Oceanic Waves Motif -->
                <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#38BDF8" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="fs-4 fw-bold" style="color: #0f2c59; letter-spacing: -0.5px;">Kamus Bahasa Kei</span>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarKeiNav" aria-controls="navbarKeiNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarKeiNav">
            <ul class="navbar-nav mx-auto align-items-center gap-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill fw-semibold {{ request()->routeIs('beranda') || request()->routeIs('home') ? 'active-nav-link text-primary' : 'text-secondary' }}" 
                       href="{{ route('beranda') }}">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill fw-semibold {{ request()->routeIs('kamus.*') ? 'active-nav-link text-primary' : 'text-secondary' }}" 
                       href="{{ route('kamus.index') }}">
                        <i class="fas fa-book-open me-1"></i>Kamus
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill fw-semibold {{ request()->routeIs('kategori.*') ? 'active-nav-link text-primary' : 'text-secondary' }}" 
                       href="{{ route('kategori.index') }}">
                        <i class="fas fa-folder me-1"></i>Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill fw-semibold text-secondary" 
                       href="{{ route('beranda') }}#tentang">
                        <i class="fas fa-info-circle me-1"></i>Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill fw-semibold text-secondary" 
                       href="{{ route('beranda') }}#kontak">
                        <i class="fas fa-envelope me-1"></i>Kontak
                    </a>
                </li>
            </ul>
            
            <!-- Right Actions: Theme Toggle & Masuk Button -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0 justify-content-center">
                <!-- Theme Toggle Button -->
                <button type="button" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" 
                        style="width: 40px; height: 40px; border: 1px solid #e2e8f0;" 
                        onclick="toggleTheme()" 
                        title="Ganti Mode Terang / Gelap" 
                        aria-label="Toggle theme">
                    <i class="fas fa-sun theme-toggle-icon text-warning fs-5"></i>
                </button>
                
                @guest
                    <!-- Masuk Button (as in sketch) -->
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm">
                        <i class="fas fa-user me-2"></i>Masuk
                    </a>
                @else
                    <!-- Authenticated User Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-primary rounded-pill px-3 py-2 fw-semibold dropdown-toggle d-inline-flex align-items-center shadow-sm" 
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2 fs-5"></i>{{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li>
                                <div class="px-3 py-2 border-bottom">
                                    <small class="text-muted d-block">Masuk sebagai</small>
                                    <strong class="text-truncate d-block">{{ Auth::user()->email }}</strong>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('favorit.index') }}">
                                    <i class="fas fa-heart text-danger me-2"></i>Favorit Saya
                                </a>
                            </li>
                            @if(Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt text-primary me-2"></i>Admin Panel
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<style>
    .active-nav-link {
        color: #0284c7 !important;
        background-color: rgba(2, 132, 199, 0.08);
    }
    .nav-link:hover {
        color: #0284c7 !important;
    }
</style>