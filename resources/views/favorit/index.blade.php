@extends('layouts.app')

@section('title', 'Kata Favorit Saya')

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
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="kei-page-hero mb-5">
    <div class="kei-page-hero-overlay"></div>
    <div class="container kei-page-hero-content text-center">
        <span class="badge px-3 py-2 rounded-pill text-uppercase mb-2 fw-bold" 
              style="background: #fee2e2; color: #dc2626; font-size: 0.8rem; letter-spacing: 0.8px;">
            <i class="fas fa-heart text-danger me-1"></i> KOLEKSI PRIBADI
        </span>
        <h1 class="fw-extrabold display-5 mb-2" style="color: #0c2b54;">Kata Favorit Saya</h1>
        <p class="text-secondary mb-0 mx-auto" style="max-width: 580px;">
            Kumpulan kosakata Bahasa Kei yang Anda simpan untuk dipelajari dan dihafalkan kembali sewaktu-waktu.
        </p>
    </div>
</section>

<div class="container pb-5">
    @guest
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card border-0 rounded-4 shadow-sm text-center p-5">
                    <div class="mb-3">
                        <i class="fas fa-user-lock fa-3x text-primary opacity-75"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Masuk ke Akun Anda</h4>
                    <p class="text-secondary mb-4 small">
                        Silakan masuk untuk menyimpan dan mengakses daftar kosakata favorit Anda di semua perangkat.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                            Daftar Akun
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Search & Filter Bar -->
        <div class="row mb-4 align-items-center justify-content-between g-3">
            <div class="col-md-6">
                <form action="{{ route('favorit.index') }}" method="GET">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border: 1px solid #e2e8f0;">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 shadow-none px-2" 
                               placeholder="Cari dalam daftar favorit..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
            
            @if(isset($favorits) && $favorits->count() > 0)
                <div class="col-md-4 text-md-end">
                    <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="updateFilter('sort', this.value)">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru Disimpan</option>
                        <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A - Z)</option>
                        <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Populer</option>
                    </select>
                </div>
            @endif
        </div>
        
        <!-- Favorites List -->
        <div class="row">
            @if(isset($favorits) && $favorits->count() > 0)
                @foreach($favorits as $favorit)
                    @if(isset($favorit->kata))
                        @include('kamus.partials.card', ['kata' => $favorit->kata])
                    @endif
                @endforeach
                
                <!-- Pagination -->
                <div class="col-12">
                    <div class="d-flex justify-content-center mt-4">
                        {{ $favorits->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="col-12">
                    <div class="card border-0 rounded-4 shadow-sm text-center py-5 p-4 my-3">
                        <div class="mb-3">
                            <i class="fas fa-heart-crack fa-3x text-muted opacity-50"></i>
                        </div>
                        <h4 class="fw-bold">Belum Ada Kata Favorit</h4>
                        @if(request('search'))
                            <p class="text-secondary mb-3">Tidak ada kata favorit yang cocok dengan "{{ request('search') }}"</p>
                            <div>
                                <a href="{{ route('favorit.index') }}" class="btn btn-primary rounded-pill px-4 py-2">
                                    Tampilkan Semua Favorit
                                </a>
                            </div>
                        @else
                            <p class="text-secondary mb-4">
                                Klik ikon hati pada kosakata yang menarik bagi Anda untuk menambahkannya ke sini.
                            </p>
                            <div>
                                <a href="{{ route('kamus.index') }}" class="btn btn-primary rounded-pill px-4 py-2">
                                    <i class="fas fa-search me-2"></i>Jelajahi Kosakata Sekarang
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endguest
</div>

@push('scripts')
<script>
function updateFilter(param, value) {
    const url = new URL(window.location);
    if (value) {
        url.searchParams.set(param, value);
    } else {
        url.searchParams.delete(param);
    }
    window.location.href = url.toString();
}
</script>
@endpush
@endsection