@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Detail Pengguna</h4>
        <p class="text-secondary small mb-0">Informasi akun dan kata favorit pengguna</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="btn btn-warning rounded-pill px-3 fw-semibold">
            <i class="fas fa-pen me-1"></i> Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm p-4 text-center" style="border: 1px solid #e2e8f0 !important;">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mx-auto mb-3"
                 style="width: 72px; height: 72px; font-size: 1.7rem; background: {{ $pengguna->isAdmin() ? '#8b5cf6' : '#0284c7' }};">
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
        <div class="card border-0 rounded-4 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-header bg-transparent py-3 px-4 border-bottom">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">Kata Favorit Pengguna</h6>
            </div>
            <div class="card-body p-0">
                @if($pengguna->favorits->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: #f8fafc;">
                                <tr class="small text-secondary fw-bold text-uppercase">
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
                                                <span class="badge bg-light text-primary rounded-pill">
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
