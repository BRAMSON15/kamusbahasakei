@extends('layouts.app')

@section('title', 'Masuk - Kamus Bahasa Kei')

@push('styles')
<style>
.auth-card-modern {
    max-width: 440px;
    margin: 0 auto;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 15px 35px rgba(2, 132, 199, 0.08);
    background: var(--bs-card-bg, #ffffff);
}
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card auth-card-modern p-4 p-sm-5">
                <!-- Brand & Header -->
                <div class="text-center mb-4">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2">
                        <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.9"/>
                        <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#0284C7"/>
                        <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                        <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#38BDF8" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    <h3 class="fw-extrabold mb-1" style="color: #0c2b54;">Selamat Datang</h3>
                    <p class="text-secondary small mb-0">Masuk untuk mengelola kata favorit dan berkontribusi</p>
                </div>
                
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 py-2 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-envelope text-muted"></i>
                            </span>
                            <input type="email" 
                                   class="form-control rounded-end-pill @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email" 
                                   autofocus
                                   placeholder="nama@email.com">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small fw-bold text-secondary mb-0">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password"
                                   placeholder="••••••••">
                            <button class="btn btn-outline-secondary rounded-end-pill px-3 border-start-0" type="button" onclick="togglePassword()">
                                <i class="fas fa-eye text-muted" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-secondary" for="remember">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary rounded-pill py-2 w-100 fw-bold shadow-sm">
                        Masuk Sekarang <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </form>
                
                <hr class="my-4 opacity-50">
                
                <div class="text-center small">
                    <p class="mb-0 text-secondary">
                        Belum memiliki akun? 
                        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('beranda') }}" class="small text-muted text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>
@endpush
@endsection