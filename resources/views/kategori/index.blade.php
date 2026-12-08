@extends('layouts.app')

@section('title', 'Kategori Kosakata Bahasa Kei')

@push('styles')
<style>
    .kei-page-hero {
        position: relative;
        background: url('{{ asset('images/kei_hero_panorama.jpg') }}') no-repeat center center;
        background-size: cover;
        padding: 55px 0 45px 0;
        border-bottom: 1px solid rgba(2, 132, 199, 0.15);
    }
    .kei-page-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.86) 0%, rgba(240, 249, 255, 0.88) 100%);
        backdrop-filter: blur(1px);
        z-index: 1;
    }
    [data-bs-theme="dark"] .kei-page-hero-overlay {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.9) 0%, rgba(11, 17, 32, 0.95) 100%);
    }
    .kei-page-hero-content {
        position: relative;
        z-index: 2;
    }
    .kategori-card-modern {
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        background: var(--bs-card-bg, #ffffff);
    }
    .kategori-card-modern:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 32px rgba(2, 132, 199, 0.12) !important;
        border-color: #0284c7;
    }
    .cat-circle-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 16px auto;
        transition: transform 0.3s ease;
    }
    .kategori-card-modern:hover .cat-circle-icon {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="kei-page-hero mb-5">
    <div class="kei-page-hero-overlay"></div>
    <div class="container kei-page-hero-content text-center">
        <span class="badge px-3 py-2 rounded-pill text-uppercase mb-2 fw-bold" 
              style="background: #e0f2fe; color: #0284c7; font-size: 0.8rem; letter-spacing: 0.8px;">
            KLASIFIKASI TEMATIK
        </span>
        <h1 class="fw-extrabold display-5 mb-2" style="color: #0c2b54;">Kategori Bahasa Kei</h1>
        <p class="text-secondary mb-0 mx-auto" style="max-width: 580px;">
            Pelajari kosakata bahasa Kei secara terstruktur berdasarkan ranah tradisi, alam pesisir, kuliner, dan kehidupan sosial kemasyarakatan.
        </p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        @if(isset($kategoris) && $kategoris->count() > 0)
            @foreach($kategoris as $kategori)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm kategori-card-modern p-4 text-center">
                        <div class="card-body p-0 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Circle Icon -->
                                <div class="cat-circle-icon" style="background: {{ $kategori->warna ?? '#0284c7' }}18; color: {{ $kategori->warna ?? '#0284c7' }};">
                                    <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
                                </div>
                                
                                <h4 class="fw-bold mb-2" style="color: #0f172a;">{{ $kategori->nama }}</h4>
                                
                                @if(isset($kategori->deskripsi))
                                    <p class="text-secondary small mb-3" style="line-height: 1.6;">
                                        {{ Str::limit($kategori->deskripsi, 100) }}
                                    </p>
                                @endif
                            </div>
                            
                            <div class="pt-3 border-top mt-2">
                                <div class="mb-3">
                                    <span class="badge rounded-pill px-3 py-1 fw-semibold" 
                                          style="background: {{ $kategori->warna ?? '#0284c7' }}15; color: {{ $kategori->warna ?? '#0284c7' }};">
                                        <i class="fas fa-book me-1"></i> {{ $kategori->katas_count ?? $kategori->katas()->count() }} Kosakata
                                    </span>
                                </div>
                                
                                <a href="{{ route('kategori.show', $kategori->slug) }}" 
                                   class="btn btn-outline-primary rounded-pill px-4 py-2 w-100 fw-semibold">
                                    Jelajahi Kategori <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h4>Belum ada kategori</h4>
                <p class="text-muted">Kategori kata belum ditambahkan.</p>
            </div>
        @endif
    </div>
</div>
@endsection