@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-purple">
            <i class="fas fa-user-circle"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Detail Pengguna</h4>
            <p class="text-secondary small mb-0">Informasi akun dan kata favorit pengguna</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-kei-soft rounded-pill px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="btn btn-kei-warning rounded-pill px-3 py-2">
            <i class="fas fa-pen me-1"></i> Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="kei-card p-4 text-center">
            <div class="kei-icon-3d {{ $pengguna->isAdmin() ? 'kei-icon-purple' : 'kei-icon-blue' }} mx-auto mb-3" style="width: 72px; height: 72px; font-size: 1.7rem;">
                {{ strtoupper(substr($pengguna->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $pengguna->name }}</h5>
            <p class="text-muted small mb-3">{{ $pengguna->email }}</p>
            <div class="mb-3">
                <span class="badge rounded-pill {{ $pengguna->isAdmin() ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} px-3 py-1">
                    {{ $pengguna->isAdmin() ? 'Administrator' : 'Pengguna' }}
                </span>
            </div>
            <div class="border-top pt-3 small text-muted">
                <div>Total Favorit: <strong>{{ $pengguna->favorits_count }}</strong></div>
                <div>Terdaftar: {{ $pengguna->created_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">Kata Favorit Pengguna</h6>
            </div>
            <div class="card-body p-0">
                @if($pengguna->favorits->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover kei-table mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Kata</th>
                                    <th>Kategori</th>
                                    <th class="pe-4">Disimpan Pada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengguna->favorits as $favorit)
                                    @if($favorit->kata)
                                        <tr>
                                            <td class="ps-4">
                                                <a href="{{ route('admin.kata.show', $favorit->kata->id) }}" class="fw-bold text-decoration-none text-dark">
                                                    {{ $favorit->kata->kata }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-primary border rounded-pill">
                                                    {{ $favorit->kata->kategori->nama ?? 'Umum' }}
                                                </span>
                                            </td>
                                            <td class="pe-4 small text-muted">{{ $favorit->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="far fa-heart fa-2x opacity-50 mb-2"></i>
                        <p class="mb-0 small">Pengguna ini belum memiliki kata favorit.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
