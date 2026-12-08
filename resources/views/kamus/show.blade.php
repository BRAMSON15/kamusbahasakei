@extends('layouts.app')

@section('title', ($kata->kata ?? 'Detail Kata') . ' - Kamus Bahasa Kei')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Breadcrumb & Back -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-decoration-none text-primary"><i class="fas fa-home me-1"></i>Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kamus.index') }}" class="text-decoration-none text-primary">Kamus</a></li>
                    @if(isset($kata->kategori))
                        <li class="breadcrumb-item"><a href="{{ route('kategori.show', $kata->kategori->slug) }}" class="text-decoration-none text-primary">{{ $kata->kategori->nama }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $kata->kata }}</li>
                </ol>
            </nav>
            
            <!-- Main Word Card -->
            <div class="card border-0 rounded-4 shadow-sm mb-4" style="border: 1px solid #e2e8f0 !important; overflow: hidden;">
                <!-- Header Banner -->
                <div class="p-4 p-md-5 text-white position-relative" style="background: linear-gradient(135deg, #0284c7 0%, #0c2b54 100%);">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            @if(isset($kata->kategori))
                                <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold" 
                                      style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.3);">
                                    <i class="{{ $kata->kategori->icon ?? 'fas fa-tag' }} me-1"></i> {{ $kata->kategori->nama }}
                                </span>
                            @endif
                            <h1 class="display-4 fw-extrabold mb-1">{{ $kata->kata }}</h1>
                            @if(!empty($kata->pelafalan))
                                <div class="fs-5 opacity-90 fst-italic">
                                    Pelafalan: <strong>/{{ $kata->pelafalan }}/</strong>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Actions: Audio Pronunciation & Favorite -->
                        <div class="d-flex gap-2 align-items-center">
                            <button type="button" 
                                    class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-primary shadow-sm d-inline-flex align-items-center gap-2" 
                                    onclick="playKeiPronunciation('{{ $kata->kata }}')" 
                                    title="Dengar suara pelafalan">
                                <i class="fas fa-volume-up fs-5"></i> Dengar Pelafalan
                            </button>
                            
                            @auth
                                <form action="{{ route('favorit.toggle', $kata->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                        <i class="fas fa-heart {{ isset($isFavorite) && $isFavorite ? 'text-danger' : 'text-muted' }} fs-5"></i>
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Word Body Details -->
                <div class="card-body p-4 p-md-5">
                    <!-- Meaning / Arti -->
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="text-uppercase text-primary fw-bold small" style="letter-spacing: 0.8px;">
                            <i class="fas fa-book-open me-2"></i> Arti & Definisi
                        </h6>
                        <p class="fs-5 text-dark mb-0" style="line-height: 1.7; font-weight: 500;">
                            {{ $kata->arti ?? 'Arti kata belum tersedia.' }}
                        </p>
                    </div>

                    <!-- Contoh Penggunaan -->
                    @if(!empty($kata->contoh))
                        <div class="mb-4 pb-3 border-bottom">
                            <h6 class="text-uppercase text-primary fw-bold small" style="letter-spacing: 0.8px;">
                                <i class="fas fa-quote-left me-2"></i> Contoh Penggunaan Kalimat
                            </h6>
                            <div class="p-3 rounded-3" style="background: rgba(2, 132, 199, 0.05); border-left: 4px solid #0284c7;">
                                <p class="mb-0 fs-6 fst-italic text-secondary" style="line-height: 1.7;">
                                    "{{ $kata->contoh }}"
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Etimologi & Nilai Adat -->
                    @if(!empty($kata->etimologi))
                        <div class="mb-4 pb-3 border-bottom">
                            <h6 class="text-uppercase text-primary fw-bold small" style="letter-spacing: 0.8px;">
                                <i class="fas fa-history me-2"></i> Asal Usul & Konteks Budaya Kei
                            </h6>
                            <p class="text-secondary mb-0" style="line-height: 1.7;">
                                {{ $kata->etimologi }}
                            </p>
                        </div>
                    @endif

                    <!-- Sinonim & Antonim -->
                    <div class="row g-4 mb-4">
                        @if(!empty($kata->sinonim))
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-primary fw-bold small mb-2" style="letter-spacing: 0.8px;">
                                    <i class="fas fa-equals me-2"></i> Kata Searti (Sinonim)
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach(explode(',', $kata->sinonim) as $sinonim)
                                        <span class="badge rounded-pill px-3 py-2" style="background: #e0f2fe; color: #0369a1;">
                                            {{ trim($sinonim) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(!empty($kata->antonim))
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-primary fw-bold small mb-2" style="letter-spacing: 0.8px;">
                                    <i class="fas fa-not-equal me-2"></i> Lawan Kata (Antonim)
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach(explode(',', $kata->antonim) as $antonim)
                                        <span class="badge rounded-pill px-3 py-2" style="background: #fef3c7; color: #92400e;">
                                            {{ trim($antonim) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Meta Information & Share -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small pt-3 border-top gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span><i class="fas fa-eye me-1 text-primary"></i> Dilihat {{ number_format($kata->views ?? 0) }} kali</span>
                            @if(isset($kata->updated_at))
                                <span><i class="fas fa-clock me-1 text-primary"></i> Diperbarui {{ $kata->updated_at->diffForHumans() }}</span>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('kamus.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kata Terkait -->
            @if(isset($kataTerkait) && $kataTerkait->count() > 0)
                <div class="mt-5">
                    <h4 class="fw-bold mb-3" style="color: #0c2b54;">Kata Terkait di Kategori Ini</h4>
                    <div class="row g-3">
                        @foreach($kataTerkait as $terkait)
                            <div class="col-md-4">
                                <a href="{{ route('kamus.show', $terkait->slug) }}" class="card border-0 rounded-3 shadow-sm p-3 text-decoration-none text-dark h-100 hover-elevate">
                                    <h6 class="fw-bold text-primary mb-1">{{ $terkait->kata }}</h6>
                                    <small class="text-secondary">{{ Str::limit($terkait->arti, 60) }}</small>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Komentar & Masukan -->
            @if($enableComments ?? true)
                <div class="card border-0 rounded-4 shadow-sm mt-5" style="border: 1px solid #e2e8f0 !important;">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-3" style="color: #0c2b54;">
                            <i class="fas fa-comment-dots text-primary me-2"></i>Komentar & Masukan ({{ isset($komentars) ? $komentars->count() : 0 }})
                        </h4>

                        @if(session('success'))
                            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('kamus.komentar.store', $kata->slug) }}" method="POST" class="mb-4 pb-4 border-bottom">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label small fw-semibold">Nama <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                           value="{{ old('nama', Auth::user()->name ?? '') }}" required placeholder="Nama Anda">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-semibold">Email (Opsional)</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="email@contoh.com">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="isi" class="form-label small fw-semibold">Komentar / Usulan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="3" required placeholder="Tulis komentar, contoh kalimat, atau masukan pelafalan...">{{ old('isi') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Komentar
                            </button>
                        </form>

                        @forelse($komentars ?? [] as $komentar)
                            <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark">{{ $komentar->nama }}</strong>
                                    <small class="text-muted">{{ $komentar->created_at?->diffForHumans() ?? '' }}</small>
                                </div>
                                <p class="mb-0 text-secondary small">{{ $komentar->isi }}</p>
                                @if($komentar->balasan_admin)
                                    <div class="mt-2 p-2 rounded-2" style="background: #e0f2fe; border-left: 3px solid #0284c7;">
                                        <small class="fw-bold text-primary d-block">Balasan Admin:</small>
                                        <small class="text-dark">{{ $komentar->balasan_admin }}</small>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada komentar untuk kata ini. Jadilah yang pertama memberikan masukan!</p>
                        @endforelse
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<style>
    .hover-elevate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e2e8f0 !important;
    }
    .hover-elevate:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(2, 132, 199, 0.1) !important;
        border-color: #0284c7 !important;
    }
</style>
@endsection