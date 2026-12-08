@extends('layouts.app')

@section('title', 'Daftar Akun - Kamus Bahasa Kei')

@push('styles')
<style>
.auth-card-modern {
    max-width: 480px;
    margin: 0 auto;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 15px 35px rgba(2, 132, 199, 0.08);
    background: var(--bs-card-bg, #ffffff);
}
.password-strength {
    height: 5px;
    border-radius: 3px;
    transition: all 0.3s ease;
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
                    <h3 class="fw-extrabold mb-1" style="color: #0c2b54;">Buat Akun Baru</h3>
                    <p class="text-secondary small mb-0">Bergabung dan dukung pelestarian Bahasa Kei</p>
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
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-user text-muted"></i>
                            </span>
                            <input type="text" 
                                   class="form-control rounded-end-pill @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autocomplete="name" 
                                   autofocus
                                   placeholder="Masukkan nama lengkap">
                        </div>
                    </div>
                    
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
                                   placeholder="nama@email.com">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-secondary">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   onkeyup="checkPasswordStrength()">
                            <button class="btn btn-outline-secondary rounded-end-pill px-3 border-start-0" type="button" onclick="togglePassword('password')">
                                <i class="fas fa-eye text-muted" id="toggleIcon1"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <div class="password-strength bg-light" id="passwordStrength"></div>
                            <small class="text-muted" id="passwordStrengthText" style="font-size: 0.75rem;">
                                Kombinasikan huruf besar, kecil, dan angka
                            </small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label small fw-bold text-secondary">Konfirmasi Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Ulangi kata sandi">
                            <button class="btn btn-outline-secondary rounded-end-pill px-3 border-start-0" type="button" onclick="togglePassword('password_confirmation')">
                                <i class="fas fa-eye text-muted" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label small text-secondary" for="terms">
                            Saya setuju dengan ketentuan pelestarian budaya & privasi
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary rounded-pill py-2 w-100 fw-bold shadow-sm">
                        Daftar Akun Baru <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </form>
                
                <hr class="my-4 opacity-50">
                
                <div class="text-center small">
                    <p class="mb-0 text-secondary">
                        Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">
                            Masuk di sini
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
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(inputId === 'password' ? 'toggleIcon1' : 'toggleIcon2');
    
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

function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthBar = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('passwordStrengthText');
    
    let strength = 0;
    let text = '';
    let color = '';
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/)) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    
    switch (strength) {
        case 0:
        case 1:
            text = 'Kata sandi sangat lemah';
            color = '#dc3545';
            break;
        case 2:
            text = 'Kata sandi lemah';
            color = '#fd7e14';
            break;
        case 3:
            text = 'Kata sandi cukup';
            color = '#ffc107';
            break;
        case 4:
            text = 'Kata sandi kuat';
            color = '#20c997';
            break;
        case 5:
            text = 'Kata sandi sangat kuat';
            color = '#10b981';
            break;
    }
    
    strengthBar.style.width = (strength * 20) + '%';
    strengthBar.style.backgroundColor = color;
    strengthText.textContent = text;
    strengthText.style.color = color;
}
</script>
@endpush
@endsection