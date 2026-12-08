@extends('layouts.app')

@section('title', 'Beranda - Kamus Digital Bahasa Kei')

@push('styles')
<style>
    /* Hero Section Styling */
    .kei-hero-wrapper {
        position: relative;
        background: url('{{ asset('images/kei_hero_panorama.jpg') }}') no-repeat center center;
        background-size: cover;
        overflow: hidden;
        padding: 50px 0 70px 0;
        border-bottom: 1px solid rgba(2, 132, 199, 0.15);
    }

    .kei-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.78) 0%, rgba(240, 249, 255, 0.72) 40%, rgba(255, 255, 255, 0.92) 100%);
        backdrop-filter: blur(1px);
        z-index: 1;
    }

    [data-bs-theme="dark"] .kei-hero-overlay {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.82) 40%, rgba(11, 17, 32, 0.96) 100%);
    }

    .kei-hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
        color: #0c2b54;
    }

    [data-bs-theme="dark"] .hero-title {
        color: #f1f5f9;
    }

    .hero-title .highlight-blue {
        color: #0284c7;
        background: linear-gradient(120deg, #0284c7 0%, #0369a1 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: #475569;
        line-height: 1.6;
        max-width: 580px;
        margin: 0 auto;
    }

    [data-bs-theme="dark"] .hero-subtitle {
        color: #94a3b8;
    }

    /* Kei Hero Images */
    .hero-couple-img {
        width: 100%;
        max-width: 290px;
        border-radius: 24px;
        box-shadow: 0 16px 36px rgba(12, 43, 84, 0.12);
        border: 4px solid #ffffff;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        object-fit: cover;
    }

    .hero-couple-img:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 45px rgba(2, 132, 199, 0.22);
    }

    .hero-sign-img {
        width: 100%;
        max-width: 270px;
        border-radius: 22px;
        box-shadow: 0 16px 36px rgba(12, 43, 84, 0.12);
        border: 4px solid #ffffff;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        object-fit: cover;
    }

    .hero-sign-img:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 45px rgba(2, 132, 199, 0.22);
    }

    [data-bs-theme="dark"] .hero-couple-img,
    [data-bs-theme="dark"] .hero-sign-img {
        border-color: #1e293b;
    }

    /* Hero Search Box */
    .kei-search-box {
        background: #ffffff;
        border-radius: 60px;
        padding: 7px 8px 7px 22px;
        box-shadow: 0 12px 35px rgba(2, 132, 199, 0.12);
        border: 1.5px solid rgba(2, 132, 199, 0.18);
        transition: all 0.3s ease;
        max-width: 620px;
        margin: 0 auto;
    }

    .kei-search-box:focus-within {
        border-color: #0284c7;
        box-shadow: 0 15px 40px rgba(2, 132, 199, 0.25);
        transform: translateY(-2px);
    }

    [data-bs-theme="dark"] .kei-search-box {
        background: #1e293b;
        border-color: #334155;
    }

    .kei-search-input {
        border: none;
        outline: none;
        font-size: 1.02rem;
        color: #1e293b;
        background: transparent;
        width: 100%;
    }

    .kei-search-input::placeholder {
        color: #94a3b8;
    }

    [data-bs-theme="dark"] .kei-search-input {
        color: #f1f5f9;
    }

    .btn-search-kei {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        border: none;
        border-radius: 50px;
        padding: 12px 28px;
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
        flex-shrink: 0;
    }

    .btn-search-kei:hover {
        background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        transform: scale(1.02);
        color: #ffffff;
    }

    /* Example Search Tags */
    .example-badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #0369a1;
        background: #e0f2fe;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .example-badge:hover {
        background: #0284c7;
        color: #ffffff;
        transform: translateY(-1px);
    }

    [data-bs-theme="dark"] .example-badge {
        background: #1e293b;
        color: #38bdf8;
        border: 1px solid #334155;
    }

    [data-bs-theme="dark"] .example-badge:hover {
        background: #0284c7;
        color: #ffffff;
    }

    /* 4 Circular Feature Cards */
    .features-container-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid #f1f5f9;
        padding: 28px 20px;
        margin-top: -35px;
        position: relative;
        z-index: 10;
    }

    [data-bs-theme="dark"] .features-container-card {
        background: #1e293b;
        border-color: #334155;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 10px 14px;
        border-radius: 16px;
        transition: transform 0.25s ease;
    }

    .feature-item:hover {
        transform: translateY(-3px);
    }

    .feature-circle-icon {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .circle-blue {
        background-color: #e0f2fe;
        color: #0284c7;
    }

    .circle-green {
        background-color: #d1fae5;
        color: #10b981;
    }

    .circle-yellow {
        background-color: #fef3c7;
        color: #f59e0b;
    }

    .circle-purple {
        background-color: #ede9fe;
        color: #8b5cf6;
    }

    .feature-text h6 {
        font-weight: 700;
        margin-bottom: 3px;
        color: #0f172a;
        font-size: 1.02rem;
    }

    [data-bs-theme="dark"] .feature-text h6 {
        color: #f8fafc;
    }

    .feature-text p {
        font-size: 0.84rem;
        color: #64748b;
        margin-bottom: 0;
        line-height: 1.4;
    }

    [data-bs-theme="dark"] .feature-text p {
        color: #94a3b8;
    }

    /* About Section */
    .about-kei-card {
        background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
        border-radius: 28px;
        border: 1px solid #e0f2fe;
        box-shadow: 0 12px 35px rgba(2, 132, 199, 0.06);
        padding: 36px;
    }

    [data-bs-theme="dark"] .about-kei-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-color: #334155;
    }

    .about-image-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .about-img {
        width: 100%;
        height: 270px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .about-image-wrapper:hover .about-img {
        transform: scale(1.04);
    }

    .carousel-indicators-custom {
        position: absolute;
        bottom: 14px;
        left: 18px;
        display: flex;
        gap: 6px;
        z-index: 5;
    }

    .custom-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.6);
        transition: all 0.3s ease;
    }

    .custom-dot.active {
        width: 22px;
        border-radius: 10px;
        background-color: #0284c7;
    }

    .stat-badge-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 16px;
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: transform 0.25s ease;
    }

    .stat-badge-item:hover {
        transform: translateX(4px);
    }

    [data-bs-theme="dark"] .stat-badge-item {
        background: #1e293b;
        border-color: #334155;
    }

    .stat-circle-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* Word Card Styling */
    .word-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        height: 100%;
    }

    .word-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.12);
        border-color: #bae6fd;
    }

    [data-bs-theme="dark"] .word-card {
        background: #1e293b;
        border-color: #334155;
    }

    /* Category Card */
    .category-chip {
        background: #ffffff;
        border-radius: 16px;
        padding: 16px 20px;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.25s ease;
    }

    .category-chip:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(2, 132, 199, 0.12);
        border-color: #0284c7;
    }

    [data-bs-theme="dark"] .category-chip {
        background: #1e293b;
        border-color: #334155;
    }
</style>
@endpush

@section('content')

<!-- ==========================================
     1. HERO SECTION (SESUAI SKETSA)
     ========================================== -->
<section class="kei-hero-wrapper">
    <div class="kei-hero-overlay"></div>
    
    <div class="container kei-hero-content">
        <div class="row align-items-center justify-content-between g-4">
            
            <!-- Left Side: Illustrated Kei Couple (Sesuai Sketsa) -->
            <div class="col-lg-3 col-md-4 text-center text-lg-start d-none d-md-block">
                <div class="position-relative d-inline-block">
                    <img src="{{ asset('images/kei_hero_couple.jpg') }}" 
                         alt="Pemuda Pemudi Kepulauan Kei" 
                         class="hero-couple-img img-fluid">
                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 px-3 py-1 rounded-pill shadow-sm"
                         style="background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(4px); font-size: 0.76rem; font-weight: 700; color: #0369a1; white-space: nowrap;">
                        <i class="fas fa-heart text-danger me-1"></i> Generasi Muda Kei
                    </div>
                </div>
            </div>

            <!-- Center Side: Title, Subtitle, Search Box & Examples -->
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Main Heading -->
                <h1 class="hero-title mb-3">
                    Kamus<br>
                    <span class="highlight-blue">Bahasa Kei</span>
                </h1>

                <!-- Subtitle Description -->
                <p class="hero-subtitle mb-4">
                    Temukan arti kata, pelajari makna, dan lestarikan bahasa Kei melalui kamus digital yang mudah digunakan.
                </p>

                <!-- Modern Search Box (Rounded Pill) -->
                <form action="{{ route('kamus.search') }}" method="GET" class="kei-search-box d-flex align-items-center mb-3">
                    <i class="fas fa-search text-muted fs-5 me-2 ms-1"></i>
                    <input type="text" 
                           name="q" 
                           id="heroSearchInput"
                           class="kei-search-input" 
                           placeholder="Masukkan kata dalam Bahasa Kei atau Indonesia..." 
                           value="{{ request('q') }}"
                           required 
                           autocomplete="off">
                    <button type="submit" class="btn-search-kei">
                        Cari <i class="fas fa-chevron-right ms-1"></i>
                    </button>
                </form>

                <!-- Search Examples Pills (Sesuai Sketsa) -->
                <div class="d-flex align-items-center justify-content-center flex-wrap gap-2">
                    <span class="text-secondary small fw-bold">Contoh:</span>
                    <a href="{{ route('kamus.search', ['q' => 'laut']) }}" class="example-badge">laut</a>
                    <a href="{{ route('kamus.search', ['q' => 'rumah']) }}" class="example-badge">rumah</a>
                    <a href="{{ route('kamus.search', ['q' => 'keluarga']) }}" class="example-badge">keluarga</a>
                    <a href="{{ route('kamus.search', ['q' => 'cinta']) }}" class="example-badge">cinta</a>
                    <a href="{{ route('kamus.search', ['q' => 'pohon']) }}" class="example-badge">pohon</a>
                </div>
            </div>

            <!-- Right Side: Rustic Wooden Sign Board (Sesuai Sketsa) -->
            <div class="col-lg-3 text-center text-lg-end d-none d-lg-block">
                <div class="position-relative d-inline-block">
                    <img src="{{ asset('images/kei_wooden_sign.jpg') }}" 
                         alt="Bahasa Kei Warisan Budaya Kita" 
                         class="hero-sign-img img-fluid">
                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 px-3 py-1 rounded-pill shadow-sm"
                         style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(4px); font-size: 0.76rem; font-weight: 700; color: #f8fafc; white-space: nowrap;">
                        <i class="fas fa-water text-info me-1"></i> Kepulauan Kei
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ==========================================
     2. 4 CIRCULAR FEATURE CARDS (SESUAI SKETSA)
     ========================================== -->
<div class="container">
    <div class="features-container-card">
        <div class="row g-3">
            
            <!-- Feature 1: Kamus Lengkap -->
            <div class="col-lg-3 col-sm-6">
                <div class="feature-item">
                    <div class="feature-circle-icon circle-blue">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="feature-text">
                        <h6>Kamus Lengkap</h6>
                        <p>Temukan arti kata Bahasa Kei dengan mudah dan cepat.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 2: Kategori Kata -->
            <div class="col-lg-3 col-sm-6">
                <div class="feature-item">
                    <div class="feature-circle-icon circle-green">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="feature-text">
                        <h6>Kategori Kata</h6>
                        <p>Jelajahi kata berdasarkan tema dan penggunaannya.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3: Audio Pelafalan -->
            <div class="col-lg-3 col-sm-6">
                <div class="feature-item" style="cursor: pointer;" onclick="playKeiPronunciation('Kamus Bahasa Kei')" title="Klik untuk dengar contoh suara">
                    <div class="feature-circle-icon circle-yellow">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="feature-text">
                        <h6>Audio Pelafalan</h6>
                        <p>Dengar cara pengucapan kata dalam Bahasa Kei.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 4: Lestarikan Budaya -->
            <div class="col-lg-3 col-sm-6">
                <div class="feature-item">
                    <div class="feature-circle-icon circle-purple">
                        <i class="fas fa-feather-alt"></i>
                    </div>
                    <div class="feature-text">
                        <h6>Lestarikan Budaya</h6>
                        <p>Bersama jaga dan lestarikan bahasa Kei untuk generasi mendatang.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- ==========================================
     3. ABOUT SECTION (SESUAI SKETSA)
     ========================================== -->
<section class="py-5" id="tentang">
    <div class="container">
        <div class="about-kei-card">
            <div class="row align-items-center g-4">
                
                <!-- Left: Postcard Beach Image with Elegant Overlay Text -->
                <div class="col-lg-4 col-md-5">
                    <div class="about-image-wrapper">
                        <img src="{{ asset('images/kei_tentang_beach.jpg') }}" 
                             alt="Keindahan Alam dan Budaya Kepulauan Kei" 
                             class="about-img">
                        <!-- Carousel Dots as in Sketch -->
                        <div class="carousel-indicators-custom">
                            <span class="custom-dot active"></span>
                            <span class="custom-dot"></span>
                            <span class="custom-dot"></span>
                        </div>
                    </div>
                </div>

                <!-- Center: About Details & Text -->
                <div class="col-lg-5 col-md-7">
                    <div class="badge px-3 py-2 rounded-pill text-uppercase mb-2 fw-bold" 
                         style="background: #e0f2fe; color: #0284c7; font-size: 0.78rem; letter-spacing: 0.8px;">
                        TENTANG KAMUS BAHASA KEI
                    </div>
                    <h2 class="fw-bold mb-3" style="color: #0f172a; font-size: 1.95rem; line-height: 1.25;">
                        Melestarikan Bahasa Kei untuk Masa Depan
                    </h2>
                    <p class="text-secondary mb-4" style="line-height: 1.7; font-size: 0.98rem;">
                        Kamus Bahasa Kei hadir sebagai upaya digital untuk mendokumentasikan, melestarikan, dan memperkenalkan kosakata Bahasa Kei kepada masyarakat luas. Dengan kamus ini, diharapkan generasi muda dapat lebih mengenal, memahami, dan mencintai bahasa daerahnya.
                    </p>
                    <a href="{{ route('kamus.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center">
                        Pelajari Lebih Lanjut <i class="fas fa-chevron-right ms-2 fs-6"></i>
                    </a>
                </div>

                <!-- Right: 3 Stat Badges (Sesuai Sketsa) -->
                <div class="col-lg-3 col-md-12">
                    <div class="d-flex flex-column gap-3">
                        
                        <!-- Stat 1: Kata & Istilah -->
                        <div class="stat-badge-item">
                            <div class="stat-circle-icon circle-blue">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>
                                <h4 class="fw-extrabold mb-0" style="color: #0284c7;">
                                    {{ $totalKata > 0 ? number_format($totalKata, 0, ',', '.') . '+' : '1.200+' }}
                                </h4>
                                <small class="text-secondary fw-semibold">Kata & Istilah</small>
                            </div>
                        </div>

                        <!-- Stat 2: Kategori -->
                        <div class="stat-badge-item">
                            <div class="stat-circle-icon circle-green">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h4 class="fw-extrabold mb-0" style="color: #10b981;">
                                    {{ $totalKategori > 0 ? $totalKategori . '+' : '500+' }}
                                </h4>
                                <small class="text-secondary fw-semibold">Kategori</small>
                            </div>
                        </div>

                        <!-- Stat 3: Budaya Kei -->
                        <div class="stat-badge-item">
                            <div class="stat-circle-icon circle-yellow">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div>
                                <h4 class="fw-extrabold mb-0" style="color: #f59e0b;">100%</h4>
                                <small class="text-secondary fw-semibold">Budaya Kei</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     4. KATA POPULER HARI INI (INTERAKTIF & AUDIO)
     ========================================== -->
<section class="py-5" style="background: rgba(2, 132, 199, 0.02);">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">KOSAKATA PILIHAN</span>
                <h2 class="fw-bold mb-1" style="color: #0f172a;">Kata Populer Hari Ini</h2>
                <p class="text-secondary mb-0">Kosakata Bahasa Kei yang paling sering dicari dan dipelajari masyarakat</p>
            </div>
            <a href="{{ route('kamus.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3 mt-md-0 fw-semibold">
                Lihat Semua Kata <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($kataPopuler as $kata)
                <div class="col-lg-4 col-md-6">
                    <div class="word-card p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Header Card: Category Badge & Views -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge rounded-pill px-3 py-1 fw-semibold" 
                                      style="background: {{ $kata->kategori->warna ?? '#0284c7' }}15; color: {{ $kata->kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kata->kategori->warna ?? '#0284c7' }}30;">
                                    <i class="{{ $kata->kategori->icon ?? 'fas fa-tag' }} me-1"></i> {{ $kata->kategori->nama ?? 'Umum' }}
                                </span>
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-eye me-1 text-primary"></i> {{ number_format($kata->views) }}
                                </small>
                            </div>

                            <!-- Word Title & Pronunciation -->
                            <div class="d-flex align-items-start justify-content-between mb-2">
                                <div>
                                    <h4 class="fw-bold mb-1" style="color: #0f172a;">
                                        <a href="{{ route('kamus.show', $kata->slug) }}" class="text-decoration-none text-dark hover-primary">
                                            {{ $kata->kata }}
                                        </a>
                                    </h4>
                                    @if($kata->pelafalan)
                                        <small class="text-primary fw-semibold fst-italic">[{{ $kata->pelafalan }}]</small>
                                    @endif
                                </div>
                                <!-- Audio Button -->
                                <button type="button" 
                                        class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" 
                                        style="width: 40px; height: 40px; border: 1px solid #e0f2fe;" 
                                        onclick="playKeiPronunciation('{{ $kata->kata }}')" 
                                        title="Dengar pelafalan">
                                    <i class="fas fa-volume-up"></i>
                                </button>
                            </div>

                            <!-- Meaning -->
                            <p class="text-secondary small mb-3" style="line-height: 1.6;">
                                {{ Str::limit($kata->arti, 110) }}
                            </p>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            @if($kata->contoh)
                                <small class="text-muted fst-italic text-truncate me-2" style="max-width: 200px;">
                                    "{{ Str::limit($kata->contoh, 35) }}"
                                </small>
                            @else
                                <span class="badge bg-light text-secondary rounded-pill">Bahasa Kei</span>
                            @endif
                            <a href="{{ route('kamus.show', $kata->slug) }}" class="text-primary fw-bold small text-decoration-none">
                                Detail <i class="fas fa-chevron-right ms-1" style="font-size: 0.75rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada data kata populer.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>


<!-- ==========================================
     5. JELAJAHI BERDASARKAN KATEGORI (SESUAI SKETSA)
     ========================================== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">KLASIFIKASI KATA</span>
            <h2 class="fw-bold mb-2" style="color: #0f172a;">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-secondary" style="max-width: 550px; margin: 0 auto;">
                Temukan perbendaharaan kata Kei yang dikelompokkan menurut ranah kehidupan, adat, dan alam
            </p>
        </div>

        <div class="row g-3 justify-content-center">
            @foreach($kategoris as $kategori)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('kategori.show', $kategori->slug) }}" class="category-chip">
                        <div class="stat-circle-icon" style="background: {{ $kategori->warna ?? '#0284c7' }}18; color: {{ $kategori->warna ?? '#0284c7' }};">
                            <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="fw-bold mb-1 text-truncate" style="color: #0f172a;">{{ $kategori->nama }}</h6>
                            <small class="text-secondary">{{ $kategori->katas_count ?? $kategori->katas()->count() }} Kosakata</small>
                        </div>
                        <i class="fas fa-chevron-right text-muted small"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ==========================================
     6. KEARIFAN LOKAL KEI (AIN NI AIN & SASI)
     ========================================== -->
<section class="py-5" id="filosofi" style="background: linear-gradient(135deg, #0f172a 0%, #0c2b54 100%); color: #ffffff;">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge px-3 py-2 rounded-pill text-uppercase mb-3 fw-bold" 
                      style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-gem me-1"></i> Falsafah Luhur Kei
                </span>
                <h2 class="fw-bold display-6 mb-3">
                    "Ain ni Ain"<br>
                    <span style="color: #38bdf8;">Persaudaraan yang Menembus Zaman</span>
                </h2>
                <p class="text-light opacity-75 mb-4" style="line-height: 1.8; font-size: 1.02rem;">
                    Di Kepulauan Kei, bahasa bukan hanya sarana komunikasi, melainkan ikatan suci yang merekatkan persaudaraan sejati. Melalui falsafah <em>Ain ni Ain</em> dan hukum adat <em>Larvul Ngabal</em> serta tradisi <em>Sasi</em>, leluhur mengajarkan kita untuk menjaga alam, menghormati sesama, dan mewariskan bahasa ibu kepada anak cucu.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('kamus.search', ['q' => 'sasi']) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="fas fa-search me-2"></i> Pelajari Tradisi Sasi
                    </a>
                    <a href="{{ route('kamus.search', ['q' => 'cinta']) }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                        Makna Fangnanan
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12);">
                            <div class="fs-2 text-warning mb-2"><i class="fas fa-scale-balanced"></i></div>
                            <h5 class="fw-bold mb-2">Larvul Ngabal</h5>
                            <p class="text-secondary small mb-0" style="color: #cbd5e1 !important; line-height: 1.6;">
                                Hukum adat Kei yang mengatur kehormatan, keadilan sosial, dan perlindungan terhadap sesama.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12);">
                            <div class="fs-2 text-info mb-2"><i class="fas fa-shield-halved"></i></div>
                            <h5 class="fw-bold mb-2">Tradisi Hawear / Sasi</h5>
                            <p class="text-secondary small mb-0" style="color: #cbd5e1 !important; line-height: 1.6;">
                                Larangan adat untuk mengambil hasil laut dan darat demi menjaga kesinambungan ekosistem alam Kei.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12);">
                            <div class="fs-2 text-success mb-2"><i class="fas fa-hands-holding-child"></i></div>
                            <h5 class="fw-bold mb-2">Ain ni Ain</h5>
                            <p class="text-secondary small mb-0" style="color: #cbd5e1 !important; line-height: 1.6;">
                                Kita memiliki satu sama lain. Sebuah panggilan moral untuk saling menyayangi tanpa sekat perbedaan.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12);">
                            <div class="fs-2 text-primary mb-2"><i class="fas fa-laptop-code"></i></div>
                            <h5 class="fw-bold mb-2">Digitalisasi Budaya</h5>
                            <p class="text-secondary small mb-0" style="color: #cbd5e1 !important; line-height: 1.6;">
                                Menghubungkan tradisi lampau dengan generasi digital masa kini agar Bahasa Kei terus hidup.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection