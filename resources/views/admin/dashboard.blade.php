@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-banner-card {
        background: linear-gradient(110deg, #dff1ff 0%, #eff8ff 54%, rgba(255, 255, 255, 0.72) 100%),
                    url('{{ asset('images/kei_wooden_sign.jpg') }}') no-repeat right center;
        background-size: cover;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(186, 230, 253, 0.9);
        box-shadow: 0 18px 36px -12px rgba(2, 132, 199, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.95);
        position: relative;
    }

    .tagline-pill-3d {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 249, 255, 0.9) 100%);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 10px 24px -6px rgba(12, 43, 84, 0.16), inset 0 1px 0 #ffffff;
    }

    .quick-action-btn {
        background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.06), inset 0 1px 0 #ffffff;
        padding: 16px 10px;
        text-align: center;
        text-decoration: none;
        transition: all 0.22s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    .quick-action-btn:hover {
        transform: translateY(-4px);
        border-color: #bae6fd;
        box-shadow: 0 14px 26px -8px rgba(2, 132, 199, 0.2), inset 0 1px 0 #ffffff;
    }
    .action-icon-circle {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        color: #ffffff;
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.45), 0 8px 16px -4px rgba(15, 23, 42, 0.22);
    }

    .activity-item-3d {
        border-radius: 14px;
        padding: 8px 10px;
        transition: all 0.18s ease;
        border: 1px solid transparent;
    }
    .activity-item-3d:hover {
        background: #f4f9ff;
        border-color: #dbeafe;
        transform: translateX(3px);
    }
</style>
@endpush

@section('content')

<!-- 1. WELCOME BANNER -->
<div class="admin-banner-card p-4 p-md-5 mb-4">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge rounded-pill bg-white text-primary px-3 py-2 shadow-sm mb-3 fw-bold" style="font-size: 0.74rem; letter-spacing: 0.4px;">
                <i class="fas fa-sparkles me-1 text-warning"></i> PANEL KENDALI KAMUS DIGITAL
            </span>
            <h2 class="fw-extrabold mb-2" style="color: #0c2b54; font-size: 2rem; letter-spacing: -0.5px;">
                Selamat Datang, {{ Auth::user()->name ?? 'Administrator' }}!
            </h2>
            <p class="mb-0 text-secondary" style="font-size: 1.02rem; max-width: 520px; line-height: 1.6;">
                Kelola kosakata, kategori tematik, pengguna, dan moderasi komentar Kamus Bahasa Kei dengan cepat dan terstruktur.
            </p>
        </div>
        <div class="col-lg-5 text-end d-none d-lg-block">
            <div class="d-inline-block px-4 py-2 rounded-pill tagline-pill-3d">
                <span class="fst-italic fw-bold text-primary" style="font-size: 1.02rem;">
                    "{{ $siteTagline ?? 'Bahasa Kei Warisan Budaya Kita' }}"
                </span>
            </div>
        </div>
    </div>
</div>

<!-- 2. 4 STAT CARDS (NON-FLAT) -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.kata.index') }}" class="text-decoration-none">
            <div class="kei-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="kei-icon-3d kei-icon-blue">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-2 py-1" style="font-size: 0.72rem;">Kosakata</span>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKata, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Total Kata</span>
                <div class="small fw-semibold" style="color: #059669;">
                    <i class="fas fa-check-circle me-1"></i> {{ number_format($kataAktif ?? $totalKata, 0, ',', '.') }} kata aktif
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.kategori.index') }}" class="text-decoration-none">
            <div class="kei-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="kei-icon-3d kei-icon-green">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1" style="font-size: 0.72rem;">Tematik</span>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKategori, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Kategori</span>
                <div class="small fw-semibold" style="color: #059669;">
                    <i class="fas fa-layer-group me-1"></i> Ranah tematik aktif
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.pengguna.index') }}" class="text-decoration-none">
            <div class="kei-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="kei-icon-3d kei-icon-purple">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <span class="badge rounded-pill px-2 py-1" style="background: #ede9fe; color: #7c3aed; font-size: 0.72rem;">Akun</span>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalPengguna, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Pengguna</span>
                <div class="small fw-semibold" style="color: #7c3aed;">
                    <i class="fas fa-users me-1"></i> Akun terdaftar
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.komentar.index') }}" class="text-decoration-none">
            <div class="kei-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="kei-icon-3d kei-icon-amber">
                        <i class="fas fa-comment-dots"></i>
                    </div>
                    <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1" style="font-size: 0.72rem;">Interaksi</span>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKomentar, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Komentar</span>
                <div class="small fw-semibold" style="color: {{ ($komentarPending ?? 0) > 0 ? '#d97706' : '#059669' }};">
                    <i class="fas fa-clock me-1"></i> {{ $komentarPending ?? 0 }} menunggu moderasi
                </div>
            </div>
        </a>
    </div>
</div>

<!-- 3. CHARTS, POPULAR WORDS, & ACTIONS -->
<div class="row g-4 mb-4">
    <!-- Donut Chart -->
    <div class="col-xl-5 col-lg-6">
        <div class="kei-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Statistik Kata Berdasarkan Kategori</h6>
                <a href="{{ route('admin.statistik.index') }}" class="btn btn-sm btn-kei-soft rounded-pill px-3">
                    Detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="row align-items-center my-auto">
                <div class="col-sm-6 position-relative text-center">
                    <canvas id="categoryDonutChart" height="210"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events: none;">
                        <h5 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($totalKata, 0, ',', '.') }}</h5>
                        <small class="text-muted" style="font-size: 0.72rem;">Total Kata</small>
                    </div>
                </div>
                
                <div class="col-sm-6 mt-3 mt-sm-0">
                    <div class="d-flex flex-column gap-2 small">
                        @forelse($kategoriStats as $statKat)
                            @php
                                $pct = $totalKata > 0 ? round(($statKat->katas_count / $totalKata) * 100) : 0;
                            @endphp
                            <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded-3" style="background: #f8fafc;">
                                <span class="text-truncate me-2">
                                    <i class="fas fa-circle me-2" style="color: {{ $statKat->warna ?? '#0284c7' }}; font-size: 0.65rem;"></i>{{ $statKat->nama }}
                                </span>
                                <strong class="flex-shrink-0 text-dark">{{ $statKat->katas_count }} <span class="text-muted fw-normal">({{ $pct }}%)</span></strong>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada kategori</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table: Kata Populer -->
    <div class="col-xl-4 col-lg-6">
        <div class="kei-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Kata Populer</h6>
                <a href="{{ route('admin.kata.index', ['sort' => 'populer']) }}" class="btn btn-sm btn-kei-soft rounded-pill px-3">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="text-secondary small">
                        <tr>
                            <th class="border-0 ps-0">No</th>
                            <th class="border-0">Kata</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0 text-end pe-0">Dilihat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kataPopuler as $index => $kata)
                            <tr>
                                <td class="ps-0 fw-semibold text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('admin.kata.show', $kata->id) }}" class="text-decoration-none">
                                        <strong class="text-dark">{{ $kata->kata }}</strong>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 small fw-semibold shadow-sm" 
                                          style="background: {{ $kata->kategori->warna ?? '#0284c7' }}18; color: {{ $kata->kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kata->kategori->warna ?? '#0284c7' }}30;">
                                        {{ $kata->kategori->nama ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="text-end pe-0 text-muted">
                                    {{ number_format($kata->views) }} <i class="fas fa-eye ms-1 text-primary small"></i>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Aksi Cepat & Aktivitas Terbaru -->
    <div class="col-xl-3 col-lg-12">
        <div class="d-flex flex-column gap-3 h-100">
            <div class="kei-card p-3">
                <h6 class="fw-bold mb-3 text-dark px-1">Aksi Cepat</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('admin.kata.create') }}" class="quick-action-btn">
                            <div class="action-icon-circle kei-icon-blue">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Tambah Kata</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Masukkan kata baru</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.kategori.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle kei-icon-green">
                                <i class="fas fa-th-large"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Kelola Kategori</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Atur kategori kata</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.pengguna.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle kei-icon-purple">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Kelola Pengguna</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Atur akun pengguna</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.komentar.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle kei-icon-amber">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Lihat Komentar</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Moderasi komentar</small>
                        </a>
                    </div>
                </div>
            </div>

            <div class="kei-card p-3 flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <h6 class="fw-bold mb-0 text-dark">Aktivitas Terbaru</h6>
                    <a href="{{ route('admin.kata.index') }}" class="small text-primary text-decoration-none fw-semibold" style="font-size: 0.78rem;">Lihat Semua <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="d-flex flex-column gap-1 small">
                    @forelse($aktivitasTerbaru as $act)
                        <a href="{{ $act['url'] }}" class="d-flex align-items-start gap-2 activity-item-3d text-decoration-none">
                            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-sm" style="width: 30px; height: 30px; background: {{ $act['color'] }}; font-size: 0.75rem;">
                                <i class="fas {{ $act['icon'] }}"></i>
                            </div>
                            <div class="flex-grow-1" style="line-height: 1.3;">
                                <strong class="text-dark d-block">{{ $act['title'] }}</strong>
                                <small class="text-muted">{{ $act['detail'] }}</small><br>
                                <small class="text-secondary" style="font-size: 0.68rem;">{{ $act['time']?->format('d M Y, H:i') ?? '-' }}</small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted text-center py-2 mb-0">Belum ada aktivitas</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. DATA TERBARU TABLE -->
<div class="kei-card mb-4">
    <div class="kei-card-header d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">Data Terbaru</h5>
        <a href="{{ route('admin.kata.create') }}" class="btn btn-sm btn-kei-primary rounded-pill px-3 py-2">
            <i class="fas fa-plus me-1"></i> Tambah Kata
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover kei-table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kata</th>
                    <th>Kategori</th>
                    <th>Arti</th>
                    <th>Ditambahkan Pada</th>
                    <th class="text-center" style="width: 110px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kataTerbaru as $index => $kata)
                    <tr>
                        <td class="fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <a href="{{ route('admin.kata.edit', $kata->id) }}" class="text-decoration-none">
                                <strong class="text-dark">{{ $kata->kata }}</strong>
                            </a>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" 
                                  style="background: {{ $kata->kategori->warna ?? '#0284c7' }}18; color: {{ $kata->kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kata->kategori->warna ?? '#0284c7' }}30;">
                                {{ $kata->kategori->nama ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="text-secondary">
                            {{ Str::limit($kata->arti, 65) }}
                        </td>
                        <td class="text-secondary small">
                            {{ $kata->created_at?->format('d M Y, H:i') ?? '-' }}
                        </td>
                        <td class="text-center">
                            @if($index < 2)
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold shadow-sm">Baru</span>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary px-3 py-1 fw-semibold border">Aktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada kosakata terbaru</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('categoryDonutChart');
    if (ctx) {
        const labels = @json($kategoriStats->pluck('nama'));
        const dataValues = @json($kategoriStats->pluck('katas_count'));
        const colors = @json($kategoriStats->map(fn($k) => $k->warna ?: '#0284c7'));

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.parsed + ' kata';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
