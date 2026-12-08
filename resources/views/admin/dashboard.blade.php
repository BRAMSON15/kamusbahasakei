@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-banner-card {
        background: linear-gradient(90deg, #bae6fd 0%, #e0f2fe 55%, transparent 100%), 
                    url('{{ asset('images/kei_wooden_sign.jpg') }}') no-repeat right center;
        background-size: cover;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #bae6fd;
        position: relative;
    }
    
    .admin-stat-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .admin-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(2, 132, 199, 0.08);
    }
    
    .stat-square-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 14px;
    }
    
    .quick-action-btn {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 16px 12px;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    .quick-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    }
    .action-icon-circle {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #ffffff;
    }
    
    .table-modern th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 700;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 14px;
    }
    .table-modern td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 0.88rem;
        border-bottom: 1px solid #f1f5f9;
    }
</style>
@endpush

@section('content')

<!-- ==========================================
     1. WELCOME BANNER (SESUAI SKETSA 1)
     ========================================== -->
<div class="admin-banner-card p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <h2 class="fw-extrabold mb-2" style="color: #0c2b54; font-size: 2rem;">
                Selamat Datang, Administrator!
            </h2>
            <p class="mb-0 text-secondary" style="font-size: 1.05rem; max-width: 500px; line-height: 1.6;">
                Kelola dan pantau seluruh data pada Kamus Bahasa Kei dengan mudah dan efisien.
            </p>
        </div>
        <div class="col-lg-5 text-end d-none d-lg-block">
            <div class="d-inline-block px-4 py-2 rounded-pill shadow-sm" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(4px);">
                <span class="fst-italic fw-bold text-primary" style="font-size: 1.05rem;">
                    "{{ $siteTagline ?? 'Bahasa Kei Warisan Budaya Kita' }}"
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     2. 4 STAT CARDS (SESUAI SKETSA 1)
     ========================================== -->
<div class="row g-3 mb-4">
    <!-- Total Kata -->
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.kata.index') }}" class="text-decoration-none">
            <div class="admin-stat-card">
                <div class="stat-square-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKata, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Total Kata</span>
                <div class="small fw-semibold" style="color: #10b981;">
                    <i class="fas fa-check-circle me-1"></i> {{ number_format($kataAktif ?? $totalKata, 0, ',', '.') }} kata aktif
                </div>
            </div>
        </a>
    </div>

    <!-- Kategori -->
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.kategori.index') }}" class="text-decoration-none">
            <div class="admin-stat-card">
                <div class="stat-square-icon" style="background: #d1fae5; color: #10b981;">
                    <i class="fas fa-th-large"></i>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKategori, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Kategori</span>
                <div class="small fw-semibold" style="color: #10b981;">
                    <i class="fas fa-layer-group me-1"></i> Ranah tematik aktif
                </div>
            </div>
        </a>
    </div>

    <!-- Pengguna -->
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.pengguna.index') }}" class="text-decoration-none">
            <div class="admin-stat-card">
                <div class="stat-square-icon" style="background: #ede9fe; color: #8b5cf6;">
                    <i class="fas fa-user-friends"></i>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalPengguna, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Pengguna</span>
                <div class="small fw-semibold" style="color: #8b5cf6;">
                    <i class="fas fa-users me-1"></i> Akun terdaftar
                </div>
            </div>
        </a>
    </div>

    <!-- Komentar -->
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.komentar.index') }}" class="text-decoration-none">
            <div class="admin-stat-card">
                <div class="stat-square-icon" style="background: #fef3c7; color: #f59e0b;">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <h3 class="fw-extrabold mb-1" style="color: #0f172a;">
                    {{ number_format($totalKomentar, 0, ',', '.') }}
                </h3>
                <span class="text-secondary small fw-semibold d-block mb-2">Komentar</span>
                <div class="small fw-semibold" style="color: {{ ($komentarPending ?? 0) > 0 ? '#f59e0b' : '#10b981' }};">
                    <i class="fas fa-clock me-1"></i> {{ $komentarPending ?? 0 }} menunggu moderasi
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ==========================================
     3. CHARTS, POPULAR WORDS, & ACTIONS (SESUAI SKETSA 1)
     ========================================== -->
<div class="row g-4 mb-4">
    
    <!-- Donut Chart: Statistik Kata Berdasarkan Kategori -->
    <div class="col-xl-5 col-lg-6">
        <div class="card border-0 rounded-4 shadow-sm p-4 h-100" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Statistik Kata Berdasarkan Kategori</h6>
                <a href="{{ route('admin.statistik.index') }}" class="small text-primary text-decoration-none fw-semibold">
                    Detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="row align-items-center my-auto">
                <div class="col-sm-6 position-relative text-center">
                    <canvas id="categoryDonutChart" height="200"></canvas>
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
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-truncate me-2">
                                    <i class="fas fa-circle me-2" style="color: {{ $statKat->warna ?? '#0284c7' }}; font-size: 0.65rem;"></i>{{ $statKat->nama }}
                                </span>
                                <strong class="flex-shrink-0">{{ $statKat->katas_count }} ({{ $pct }}%)</strong>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada kategori</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table: Kata Populer (Sesuai Sketsa 1) -->
    <div class="col-xl-4 col-lg-6">
        <div class="card border-0 rounded-4 shadow-sm p-4 h-100" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Kata Populer</h6>
                <a href="{{ route('admin.kata.index', ['sort' => 'populer']) }}" class="small text-primary text-decoration-none fw-semibold">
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
                                    <strong class="text-dark">{{ $kata->kata }}</strong>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 small fw-semibold" 
                                          style="background: {{ $kata->kategori->warna ?? '#0284c7' }}15; color: {{ $kata->kategori->warna ?? '#0284c7' }};">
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

    <!-- Aksi Cepat & Aktivitas Terbaru (Sesuai Sketsa 1) -->
    <div class="col-xl-3 col-lg-12">
        <div class="d-flex flex-column gap-3 h-100">
            <!-- Aksi Cepat (2x2 Grid) -->
            <div class="card border-0 rounded-4 shadow-sm p-3" style="border: 1px solid #e2e8f0 !important;">
                <h6 class="fw-bold mb-3 text-dark px-1">Aksi Cepat</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('admin.kata.create') }}" class="quick-action-btn">
                            <div class="action-icon-circle bg-primary">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Tambah Kata</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Masukkan kata baru</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.kategori.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle" style="background: #10b981;">
                                <i class="fas fa-th-large"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Kelola Kategori</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Atur kategori kata</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.pengguna.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle" style="background: #8b5cf6;">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Kelola Pengguna</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Atur akun pengguna</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.komentar.index') }}" class="quick-action-btn">
                            <div class="action-icon-circle" style="background: #f59e0b;">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <span class="fw-bold text-dark small" style="font-size: 0.78rem;">Lihat Komentar</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Moderasi komentar</small>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="card border-0 rounded-4 shadow-sm p-3 flex-grow-1" style="border: 1px solid #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <h6 class="fw-bold mb-0 text-dark">Aktivitas Terbaru</h6>
                    <a href="{{ route('admin.kata.index') }}" class="small text-primary text-decoration-none" style="font-size: 0.78rem;">Lihat Semua <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="d-flex flex-column gap-2 small">
                    @forelse($aktivitasTerbaru as $act)
                        <a href="{{ $act['url'] }}" class="d-flex align-items-start gap-2 p-1 text-decoration-none rounded-2 hover-bg-light">
                            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 28px; height: 28px; background: {{ $act['color'] }}; font-size: 0.75rem;">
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

<!-- ==========================================
     4. DATA TERBARU TABLE (SESUAI SKETSA 1)
     ========================================== -->
<div class="card border-0 rounded-4 shadow-sm p-4 mb-4" style="border: 1px solid #e2e8f0 !important;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark">Data Terbaru</h5>
        <a href="{{ route('admin.kata.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold">
            <i class="fas fa-plus me-1"></i> Tambah Kata
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover table-modern mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kata</th>
                    <th>Kategori</th>
                    <th>Arti</th>
                    <th>Ditambahkan Pada</th>
                    <th class="text-center" style="width: 90px;">Status</th>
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
                                  style="background: {{ $kata->kategori->warna ?? '#0284c7' }}15; color: {{ $kata->kategori->warna ?? '#0284c7' }};">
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
                                <span class="badge rounded-pill bg-success px-3 py-1 fw-semibold">Baru</span>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary px-3 py-1 fw-semibold">Aktif</span>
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
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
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