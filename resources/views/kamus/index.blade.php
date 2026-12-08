@extends('layouts.app')

@section('title', 'Daftar Kosakata Bahasa Kei')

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
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.85) 0%, rgba(240, 249, 255, 0.88) 100%);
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
    .kei-search-box-sm {
        background: #ffffff;
        border-radius: 50px;
        padding: 6px 8px 6px 20px;
        box-shadow: 0 10px 30px rgba(2, 132, 199, 0.1);
        border: 1.5px solid rgba(2, 132, 199, 0.2);
    }
    [data-bs-theme="dark"] .kei-search-box-sm {
        background: #1e293b;
        border-color: #334155;
    }
</style>
@endpush

@section('content')
<!-- Page Hero Banner -->
<section class="kei-page-hero mb-5">
    <div class="kei-page-hero-overlay"></div>
    <div class="container kei-page-hero-content text-center">
        <span class="badge px-3 py-2 rounded-pill text-uppercase mb-2 fw-bold" 
              style="background: #e0f2fe; color: #0284c7; font-size: 0.8rem; letter-spacing: 0.8px;">
            PERBENDAHARAAN KATA
        </span>
        <h1 class="fw-extrabold display-5 mb-2" style="color: #0c2b54;">Kamus Bahasa Kei</h1>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 580px;">
            Jelajahi perbendaharaan kosakata, makna adat, pelafalan fonetik, dan contoh penuturan masyarakat Kepulauan Kei.
        </p>

        <!-- Search Form -->
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <form action="{{ route('kamus.search') }}" method="GET" class="kei-search-box-sm d-flex align-items-center">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="q" class="form-control border-0 shadow-none bg-transparent" 
                           placeholder="Cari kosakata Bahasa Kei atau artinya..." 
                           value="{{ request('q') }}" required>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" type="submit">
                        Cari <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Filter & Sort Bar -->
    <div class="row mb-4 align-items-center justify-content-between g-3">
        <div class="col-md-5">
            <label class="form-label small text-muted fw-bold mb-1"><i class="fas fa-folder me-1 text-primary"></i> Filter Kategori:</label>
            <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="window.location.href=this.value">
                <option value="{{ route('kamus.index') }}">Semua Kategori ({{ \App\Models\Kata::active()->count() }})</option>
                @if(isset($kategoris))
                    @foreach($kategoris as $kategori)
                        <option value="{{ route('kamus.index', ['kategori' => $kategori->slug]) }}" 
                                {{ request('kategori') == $kategori->slug ? 'selected' : '' }}>
                            {{ $kategori->nama }} ({{ $kategori->katas_count ?? $kategori->katas()->count() }})
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
        
        <div class="col-md-4 text-md-end">
            <label class="form-label small text-muted fw-bold mb-1"><i class="fas fa-sort-amount-down me-1 text-primary"></i> Urutkan:</label>
            <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="window.location.href=this.value">
                <option value="{{ route('kamus.index', array_merge(request()->all(), ['sort' => 'abjad'])) }}" 
                        {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A - Z)</option>
                <option value="{{ route('kamus.index', array_merge(request()->all(), ['sort' => 'terbaru'])) }}" 
                        {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                <option value="{{ route('kamus.index', array_merge(request()->all(), ['sort' => 'populer'])) }}" 
                        {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Sering Dilihat</option>
            </select>
        </div>
    </div>
    
    <!-- Word Grid -->
    <div class="row">
        @if(isset($katas) && $katas->count() > 0)
            @foreach($katas as $kata)
                @include('kamus.partials.card', ['kata' => $kata])
            @endforeach
            
            <!-- Pagination -->
            <div class="col-12">
                <div class="d-flex justify-content-center mt-4">
                    {{ $katas->links() }}
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm text-center py-5 p-4 my-4">
                    <div class="mb-3">
                        <i class="fas fa-search-minus fa-3x text-primary opacity-50"></i>
                    </div>
                    <h4 class="fw-bold">Tidak ada kata ditemukan</h4>
                    <p class="text-secondary mb-3">Kosakata yang Anda cari belum tersedia dalam kategori ini.</p>
                    <div>
                        <a href="{{ route('kamus.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                            Reset Filter
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection