<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Kamus Bahasa Kei') }} - @yield('title', 'Kamus Digital Bahasa Kei')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bs-primary: #0284c7;
            --bs-primary-rgb: 2, 132, 199;
            --kei-navy: #0f172a;
            --kei-blue: #0284c7;
            --kei-blue-dark: #0369a1;
            --kei-blue-light: #e0f2fe;
            --kei-gold: #f59e0b;
            --kei-green: #10b981;
            --kei-purple: #8b5cf6;
            --kei-body-bg: #f8fafc;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--kei-body-bg);
            color: #1e293b;
            overflow-x: hidden;
        }
        
        .btn-primary {
            --bs-btn-bg: #0284c7;
            --bs-btn-border-color: #0284c7;
            --bs-btn-hover-bg: #0369a1;
            --bs-btn-hover-border-color: #0369a1;
            --bs-btn-active-bg: #075985;
            --bs-btn-active-border-color: #075985;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
            transition: all 0.25s ease;
        }
        
        .btn-primary:hover {
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
            transform: translateY(-1px);
        }
        
        .btn-outline-primary {
            --bs-btn-color: #0284c7;
            --bs-btn-border-color: #0284c7;
            --bs-btn-hover-bg: #0284c7;
            --bs-btn-hover-border-color: #0284c7;
            transition: all 0.25s ease;
        }
        
        .btn-outline-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
        }
        
        .text-primary {
            color: #0284c7 !important;
        }
        
        .bg-primary {
            background-color: #0284c7 !important;
        }
        
        /* Dark mode customizations */
        [data-bs-theme="dark"] body {
            background-color: #0b1120;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .bg-white {
            background-color: #1e293b !important;
        }
        [data-bs-theme="dark"] .card {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }
        [data-bs-theme="dark"] .navbar {
            background-color: #0f172a !important;
            border-color: #1e293b !important;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')
    
    <main>
        @yield('content')
    </main>
    
    @include('layouts.partials.footer')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Pronunciation & Theme Toggle JS -->
    <script>
        // Theme toggle logic
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcons(newTheme);
        }
        
        function updateThemeIcons(theme) {
            const icons = document.querySelectorAll('.theme-toggle-icon');
            icons.forEach(icon => {
                if (theme === 'dark') {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                } else {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            });
        }
        
        // Initialize theme on load
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
            window.addEventListener('DOMContentLoaded', () => {
                updateThemeIcons(savedTheme);
            });
        })();
        
        // Audio pronunciation using Web Speech API
        function playKeiPronunciation(word) {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(word);
                utterance.lang = 'id-ID';
                utterance.rate = 0.85;
                utterance.pitch = 1.0;
                window.speechSynthesis.speak(utterance);
            } else {
                alert('Fitur audio pelafalan tidak didukung di peramban ini.');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>