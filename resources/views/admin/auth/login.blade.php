<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kamus Bahasa Kei</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.25) 0%, transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(251, 191, 36, 0.16) 0%, transparent 40%),
                linear-gradient(135deg, #09152b 0%, #0c2b54 52%, #0369a1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }
        
        .admin-login-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border-radius: 28px;
            box-shadow: 0 30px 60px -15px rgba(2, 6, 23, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.2);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #0c2b54 0%, #0284c7 100%);
            color: white;
            padding: 2.3rem 2rem;
            text-align: center;
            position: relative;
            box-shadow: inset 0 -1px 0 rgba(255,255,255,0.2);
        }

        .login-emblem-3d {
            display: inline-flex;
            padding: 14px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.3), 0 12px 24px rgba(0,0,0,0.2);
            margin-bottom: 14px;
        }
        
        .login-input-group {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            box-shadow: inset 0 2px 4px rgba(15, 23, 42, 0.04);
            background: #ffffff;
            transition: all 0.2s ease;
        }
        .login-input-group:focus-within {
            border-color: #0ea5e9;
            box-shadow: 0 6px 16px -4px rgba(2, 132, 199, 0.2), 0 0 0 4px rgba(2, 132, 199, 0.12);
        }
        .login-input-group .form-control,
        .login-input-group .input-group-text,
        .login-input-group .btn {
            border: none;
            box-shadow: none !important;
            background: transparent;
        }

        .btn-admin {
            background: linear-gradient(180deg, #0ea5e9 0%, #0284c7 100%);
            border: 1px solid #0284c7;
            padding: 13px;
            font-weight: 700;
            border-radius: 14px;
            color: #ffffff;
            transition: all 0.25s ease;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.3), 0 10px 22px -5px rgba(2, 132, 199, 0.55);
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.3), 0 14px 26px -5px rgba(2, 132, 199, 0.65);
            color: #ffffff;
        }
        
        .back-to-site {
            position: absolute;
            top: 24px;
            left: 24px;
            color: white;
            text-decoration: none;
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(8px);
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 0.88rem;
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
        
        .back-to-site:hover {
            color: white;
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <a href="{{ route('beranda') }}" class="back-to-site">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
    </a>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="admin-login-card">
                    <div class="admin-header">
                        <div class="login-emblem-3d">
                            <svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.95"/>
                                <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#38BDF8"/>
                                <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                                <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#FBBF24" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h4 class="mb-1 fw-bold">Admin Panel</h4>
                        <p class="mb-0 opacity-75 small">Kamus Bahasa Kei</p>
                    </div>
                    
                    <div class="p-4 p-sm-5">
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 py-2 small mb-4 shadow-sm border-0">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('admin.login') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-secondary">Email Administrator</label>
                                <div class="input-group login-input-group">
                                    <span class="input-group-text ps-3">
                                        <i class="fas fa-user-shield text-primary"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control py-2 @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email" 
                                           autofocus
                                           placeholder="admin@kamusdigital.com">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label small fw-bold text-secondary">Kata Sandi</label>
                                <div class="input-group login-input-group">
                                    <span class="input-group-text ps-3">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control py-2 @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password" 
                                           required 
                                           autocomplete="current-password"
                                           placeholder="••••••••">
                                    <button class="btn px-3" type="button" onclick="togglePassword()">
                                        <i class="fas fa-eye text-muted" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4 opacity-25">
                        
                        <div class="text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt text-primary me-1"></i>
                                Akses terbatas untuk Administrator Kamus Kei
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-white opacity-75">
                        &copy; {{ date('Y') }} Kamus Bahasa Kei. Lestarikan Bahasa Kei.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>
