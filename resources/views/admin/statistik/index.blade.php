@extends('layouts.admin')

@section('title', 'Statistik Sistem')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-cyan">
            <i class="fas fa-chart-line"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Statistik Sistem Kamus</h4>
            <p class="text-secondary small mb-0">Ringkasan pertumbuhan kosakata, aktivitas kunjungan, dan distribusi kategori</p>
        </div>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-kei-soft rounded-pill px-4 py-2">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="kei-stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Total Kata</small>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($totalKata) }}</h3>
                </div>
                <div class="kei-icon-3d kei-icon-blue">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="kei-stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Kata Aktif</small>
                    <h3 class="fw-extrabold mb-0" style="color: #059669;">{{ number_format($kataAktif) }}</h3>
                </div>
                <div class="kei-icon-3d kei-icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="kei-stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Kata Tidak Aktif</small>
                    <h3 class="fw-extrabold mb-0" style="color: #d97706;">{{ number_format($kataTidakAktif) }}</h3>
                </div>
                <div class="kei-icon-3d kei-icon-amber">
                    <i class="fas fa-pause-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="kei-stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Total Kategori</small>
                    <h3 class="fw-extrabold mb-0" style="color: #0891b2;">{{ number_format($totalKategori) }}</h3>
                </div>
                <div class="kei-icon-3d kei-icon-cyan">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="kei-card h-100">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-chart-area text-primary me-2"></i>Statistik Bulanan
                </h6>
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">6 Bulan Terakhir</span>
            </div>
            <div class="card-body p-4">
                <canvas id="monthlyChart" height="140"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="kei-card h-100">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-chart-bar text-info me-2"></i>Views 7 Hari Terakhir
                </h6>
            </div>
            <div class="card-body p-4">
                <canvas id="dailyChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kei-card h-100">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-trophy text-warning me-2"></i>Kata Paling Populer
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover kei-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Ranking</th>
                                <th>Kata</th>
                                <th>Kategori</th>
                                <th class="pe-4 text-end">Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kataPopuler as $index => $kata)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge rounded-pill px-3 py-1 shadow-sm {{ $index < 3 ? 'bg-warning text-dark' : 'bg-light text-secondary border' }}">
                                            #{{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.kata.show', $kata->id) }}" class="fw-bold text-dark text-decoration-none">
                                            {{ $kata->kata }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-1" style="background: {{ $kata->kategori->warna ?? '#0284c7' }}18; color: {{ $kata->kategori->warna ?? '#0284c7' }};">
                                            {{ $kata->kategori->nama ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end fw-semibold text-primary">{{ number_format($kata->views) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="kei-card h-100">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-layer-group text-success me-2"></i>Distribusi Kategori
                </h6>
            </div>
            <div class="card-body p-4">
                @forelse($kategoriStats as $kategori)
                    @php
                        $percent = $totalKata > 0 ? round(($kategori->katas_count / $totalKata) * 100) : 0;
                    @endphp
                    <div class="mb-3 p-2 rounded-3" style="background: #f8fafc; border: 1px solid #eef2f7;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-dark">{{ $kategori->nama }}</span>
                            <span class="small fw-semibold text-primary">{{ $kategori->katas_count }} kata ({{ $percent }}%)</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px; background: #e2e8f0;">
                            <div class="progress-bar rounded-pill" role="progressbar" 
                                 style="width: {{ $percent }}%; background: {{ $kategori->warna ?? '#0284c7' }};">
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada kategori</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyStats->pluck('month')) !!},
        datasets: [{
            label: 'Kata Baru',
            data: {!! json_encode($monthlyStats->pluck('kata')) !!},
            borderColor: '#0284c7',
            backgroundColor: 'rgba(2, 132, 199, 0.14)',
            fill: true,
            tension: 0.35
        }, {
            label: 'Total Views',
            data: {!! json_encode($monthlyStats->pluck('views')) !!},
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.12)',
            fill: true,
            tension: 0.35,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { type: 'linear', display: true, position: 'left' },
            y1: { type: 'linear', display: true, position: 'right', grid: { drawOnChartArea: false } }
        }
    }
});

const dailyCtx = document.getElementById('dailyChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($dailyViews->pluck('date')) !!},
        datasets: [{
            label: 'Views',
            data: {!! json_encode($dailyViews->pluck('views')) !!},
            backgroundColor: 'rgba(14, 165, 233, 0.85)',
            borderColor: '#0284c7',
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endpush
@endsection
