@extends('layouts.admin')

@section('title', 'Manajemen Komentar')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-amber">
            <i class="fas fa-comment-dots"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Moderasi Komentar & Masukan</h4>
            <p class="text-secondary small mb-0">Kelola komentar pengguna, tanggapan kosakata, dan balasan administrator</p>
        </div>
    </div>
    <a href="{{ route('admin.komentar.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
        <i class="fas fa-plus me-2"></i>Tambah Komentar / Catatan
    </a>
</div>

<!-- Stats Summary -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-blue">
                    <i class="fas fa-comments"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['total']) }}</h3>
                    <small class="text-secondary fw-semibold">Total Komentar</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-amber">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['pending']) }}</h3>
                    <small class="text-secondary fw-semibold">Menunggu Moderasi</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['approved']) }}</h3>
                    <small class="text-secondary fw-semibold">Disetujui</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-red">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['rejected']) }}</h3>
                    <small class="text-secondary fw-semibold">Ditolak</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="kei-card mb-4 kei-filter-bar">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.komentar.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #cbd5e1;">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="Cari pengirim, isi komentar, atau kata..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Moderasi</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kata_id" class="form-select">
                        <option value="">Semua Kata</option>
                        @foreach($katas as $item)
                            <option value="{{ $item->id }}" {{ request('kata_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kata }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-kei-primary rounded-3 w-100 py-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Comments Table -->
<div class="kei-card">
    <div class="kei-card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Daftar Komentar: <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 ms-1">{{ $komentars->total() }}</span>
        </h6>
    </div>
    <div class="card-body p-0">
        @if($komentars->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover kei-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Pengirim</th>
                            <th>Kata Terkait</th>
                            <th>Isi Komentar & Balasan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-4 text-end" width="185">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($komentars as $komentar)
                            <tr>
                                <td class="ps-4">
                                    <strong class="text-dark d-block">{{ $komentar->nama }}</strong>
                                    @if($komentar->email)
                                        <small class="text-muted">{{ $komentar->email }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($komentar->kata)
                                        <a href="{{ route('admin.kata.show', $komentar->kata->id) }}" class="badge rounded-pill bg-primary-subtle text-primary text-decoration-none px-3 py-1">
                                            {{ $komentar->kata->kata }}
                                        </a>
                                    @else
                                        <span class="badge rounded-pill bg-light text-secondary border px-3 py-1">Umum</span>
                                    @endif
                                </td>
                                <td style="max-width: 340px;">
                                    <p class="mb-1 text-dark small">{{ Str::limit($komentar->isi, 100) }}</p>
                                    @if($komentar->balasan_admin)
                                        <small class="text-success d-block fw-semibold">
                                            <i class="fas fa-reply me-1"></i>Admin: {{ Str::limit($komentar->balasan_admin, 70) }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($komentar->status === 'approved')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold shadow-sm">Disetujui</span>
                                    @elseif($komentar->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold shadow-sm">Ditolak</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1 fw-semibold shadow-sm">Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $komentar->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="kei-action-group justify-content-end">
                                        @if($komentar->status !== 'approved')
                                            <form action="{{ route('admin.komentar.approve', $komentar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="kei-action-btn text-success" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($komentar->status !== 'rejected')
                                            <form action="{{ route('admin.komentar.reject', $komentar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="kei-action-btn text-secondary" title="Tolak">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.komentar.edit', $komentar->id) }}" class="kei-action-btn text-warning" title="Edit / Balas">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="kei-action-btn text-danger" onclick="deleteKomentar({{ $komentar->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-4">
                {{ $komentars->links() }}
            </div>
        @else
            <div class="text-center py-5 p-4">
                <div class="kei-icon-3d kei-icon-amber mx-auto mb-3 opacity-75">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <h5 class="fw-bold">Belum Ada Komentar</h5>
                <p class="text-secondary small mb-0">Belum ada komentar atau masukan yang sesuai filter.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function deleteKomentar(id) {
    if (confirm('Apakah Anda yakin ingin menghapus komentar ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/komentar/${id}`;

        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';

        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';

        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection
