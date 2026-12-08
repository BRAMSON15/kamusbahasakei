<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kamus Bahasa Kei</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f1d36 0%, #0c2b54 50%, #0369a1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .admin-login-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .admin-header {
            background: linear-gradient(135deg, #0c2b54 0%, #0284c7 100%);
            color: white;
            padding: 2.2rem 2rem;
            text-align: center;
        }
        
        .btn-admin {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            border: none;
            padding: 12px;
            font-weight: 700;
            border-radius: 50px;
            color: #ffffff;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4);
            color: #ffffff;
        }
        
        .back-to-site {
            position: absolute;
            top: 24px;
            left: 24px;
            color: white;
            text-decoration: none;
            opacity: 0.85;
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.88rem;
        }
        
        .back-to-site:hover {
            opacity: 1;
            color: white;
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(-2px);
        }
    </style>
</head>
<body>
    <a href="{{ route('beranda') }}" class="back-to-site">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
    </a>
    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="admin-login-card">
                    <div class="admin-header">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2">
                            <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.9"/>
                            <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#38BDF8"/>
                            <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                            <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#FBBF24" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                        <h4 class="mb-1 fw-bold">Admin Panel</h4>
                        <p class="mb-0 opacity-75 small">Kamus Bahasa Kei</p>
                    </div>
                    
                    <div class="p-4 p-sm-5">
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 py-2 small mb-4">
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
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                        <i class="fas fa-user-shield text-muted"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control rounded-end-pill @error('email') is-invalid @enderror" 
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
                                    Ingat saya
                                </label>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-admin py-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4 opacity-50">
                        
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

    <!-- Bootstrap JS -->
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