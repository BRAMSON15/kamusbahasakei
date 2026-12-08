@extends('layouts.app')

@section('title', 'Pencarian: ' . request('q'))

@push('styles')
<style>
    .kei-page-hero {
        position: relative;
        background: url('{{ asset('images/kei_hero_panorama.jpg') }}') no-repeat center center;
        background-size: cover;
        padding: 50px 0 40px 0;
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
    mark {
        background-color: #fef08a;
        color: #854d0e;
        padding: 2px 5px;
        border-radius: 4px;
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
            HASIL PENCARIAN
        </span>
        <h1 class="fw-extrabold display-6 mb-2" style="color: #0c2b54;">
            @if(request('q'))
                "{{ request('q') }}"
            @else
                Pencarian Kamus
            @endif
        </h1>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 580px;">
            @if(isset($katas))
                Ditemukan <strong class="text-primary">{{ $katas->total() }}</strong> kosakata yang relevan di Kamus Bahasa Kei
            @endif
        </p>

        <!-- Search Form -->
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <form action="{{ route('kamus.search') }}" method="GET" class="kei-search-box-sm d-flex align-items-center">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="q" class="form-control border-0 shadow-none bg-transparent" 
                           placeholder="Cari kata dalam Bahasa Kei atau Indonesia..." 
                           value="{{ request('q') }}" required>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" type="submit">
                        Cari Lagi <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="container">
    @if(isset($katas) && $katas->count() > 0)
        <!-- Search Filter -->
        <div class="row mb-4 align-items-center justify-content-between g-3">
            <div class="col-md-5">
                <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="updateSearch('kategori', this.value)">
                    <option value="">Semua Kategori</option>
                    @if(isset($kategoris))
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->slug }}" 
                                    {{ request('kategori') == $kategori->slug ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-4 text-md-end">
                <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="updateSearch('sort', this.value)">
                    <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Relevansi</option>
                    <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A-Z)</option>
                    <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Populer</option>
                    <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </div>
        </div>

        <!-- Search Results Grid -->
        <div class="row">
            @foreach($katas as $kata)
                @include('kamus.partials.card', ['kata' => $kata, 'highlight' => request('q')])
            @endforeach
            
            <!-- Pagination -->
            <div class="col-12">
                <div class="d-flex justify-content-center mt-4">
                    {{ $katas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @else
        <!-- No Results Found -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 shadow-sm text-center py-5 p-4 mb-4">
                    <div class="mb-3">
                        <i class="fas fa-search fa-3x text-primary opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Kata Tidak Ditemukan</h3>
                    <p class="text-secondary mb-4">
                        Maaf, kosakata "<strong>{{ request('q') }}</strong>" belum tercatat di database kamus.
                    </p>

                    <div class="p-4 rounded-3 text-start mb-4" style="background: rgba(2, 132, 199, 0.05); border: 1px solid rgba(2, 132, 199, 0.1);">
                        <h6 class="fw-bold text-primary mb-2"><i class="fas fa-lightbulb me-2"></i>Saran Pencarian:</h6>
                        <ul class="text-secondary small mb-0 ps-3">
                            <li>Pastikan penulisan kata kunci sudah benar.</li>
                            <li>Gunakan kata dasar seperti: <em>laut</em>, <em>rumah</em>, <em>sasi</em>, <em>kelapa</em>, <em>cinta</em>.</li>
                            <li>Jelajahi berdasarkan kategori yang tersedia.</li>
                        </ul>
                    </div>

                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ route('kamus.index') }}" class="btn btn-primary rounded-pill px-4 py-2">
                            Lihat Semua Kosakata
                        </a>
                        <a href="{{ route('kategori.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                            Jelajahi Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function updateSearch(param, value) {
    const url = new URL(window.location);
    if (value) {
        url.searchParams.set(param, value);
    } else {
        url.searchParams.delete(param);
    }
    window.location.href = url.toString();
}

// Highlight search terms
document.addEventListener('DOMContentLoaded', function() {
    const searchTerm = '{{ request("q") }}';
    if (searchTerm) {
        const elements = document.querySelectorAll('.card-body h4 a, .card-body p');
        elements.forEach(element => {
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            element.innerHTML = element.innerHTML.replace(regex, '<mark>$1</mark>');
        });
    }
});
</script>
@endpush
@endsection