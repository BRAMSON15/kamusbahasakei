@extends('layouts.admin')

@section('title', 'Manajemen Komentar')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Moderasi Komentar & Masukan</h4>
        <p class="text-secondary small mb-0">Kelola komentar pengguna, tanggapan kosakata, dan balasan administrator</p>
    </div>
    <a href="{{ route('admin.komentar.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="fas fa-plus me-2"></i>Tambah Komentar / Catatan
    </a>
</div>

<!-- Stats Summary -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 rounded-4 shadow-sm p-3" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-comments fs-5"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0c2b54;">{{ number_format($stats['total']) }}</h4>
                    <small class="text-secondary fw-semibold">Total Komentar</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 rounded-4 shadow-sm p-3" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #fef3c7; color: #f59e0b;">
                    <i class="fas fa-clock fs-5"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0c2b54;">{{ number_format($stats['pending']) }}</h4>
                    <small class="text-secondary fw-semibold">Menunggu Moderasi</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 rounded-4 shadow-sm p-3" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #d1fae5; color: #10b981;">
                    <i class="fas fa-check-circle fs-5"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0c2b54;">{{ number_format($stats['approved']) }}</h4>
                    <small class="text-secondary fw-semibold">Disetujui</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 rounded-4 shadow-sm p-3" style="border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #fee2e2; color: #ef4444;">
                    <i class="fas fa-times-circle fs-5"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0c2b54;">{{ number_format($stats['rejected']) }}</h4>
                    <small class="text-secondary fw-semibold">Ditolak</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card border-0 rounded-4 shadow-sm mb-4" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.komentar.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group rounded-pill overflow-hidden shadow-none" style="border: 1px solid #e2e8f0;">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 shadow-none px-2"
                               placeholder="Cari pengirim, isi komentar, atau kata..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select rounded-pill px-3" style="border: 1px solid #e2e8f0;">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Moderasi</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kata_id" class="form-select rounded-pill px-3" style="border: 1px solid #e2e8f0;">
                        <option value="">Semua Kata</option>
                        @foreach($katas as $item)
                            <option value="{{ $item->id }}" {{ request('kata_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kata }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary rounded-pill w-100 fw-semibold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Comments Table -->
<div class="card border-0 rounded-4 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-header bg-transparent py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Daftar Komentar: <span class="text-primary">{{ $komentars->total() }}</span>
        </h6>
    </div>
    <div class="card-body p-0">
        @if($komentars->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #f8fafc;">
                        <tr class="small text-secondary fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                            <th class="ps-4">Pengirim</th>
                            <th>Kata Terkait</th>
                            <th>Isi Komentar & Balasan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-4 text-end" width="180">Aksi</th>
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
                                        <span class="badge rounded-pill bg-light text-secondary px-3 py-1">Umum</span>
                                    @endif
                                </td>
                                <td style="max-width: 340px;">
                                    <p class="mb-1 text-dark small">{{ Str::limit($komentar->isi, 100) }}</p>
                                    @if($komentar->balasan_admin)
                                        <small class="text-success d-block">
                                            <i class="fas fa-reply me-1"></i>Admin: {{ Str::limit($komentar->balasan_admin, 70) }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($komentar->status === 'approved')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">Disetujui</span>
                                    @elseif($komentar->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">Ditolak</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1 fw-semibold">Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $komentar->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden" role="group">
                                        @if($komentar->status !== 'approved')
                                            <form action="{{ route('admin.komentar.approve', $komentar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-success px-2" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($komentar->status !== 'rejected')
                                            <form action="{{ route('admin.komentar.reject', $komentar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-secondary px-2" title="Tolak">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.komentar.edit', $komentar->id) }}"
                                           class="btn btn-sm btn-light text-warning px-2" title="Edit / Balas">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light text-danger px-2"
                                                onclick="deleteKomentar({{ $komentar->id }})" title="Hapus">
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
                <i class="fas fa-comment-dots fa-3x text-muted opacity-50 mb-3"></i>
                <h5 class="fw-bold">Belum Ada Komentar</h5>
                <p class="text-secondary small mb-3">Belum ada komentar atau masukan yang sesuai filter.</p>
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
