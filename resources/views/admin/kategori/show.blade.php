@extends('layouts.admin')

@section('title', 'Detail Kategori: ' . $kategori->nama)

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Detail Kategori: {{ $kategori->nama }}</h4>
        <p class="text-secondary small mb-0">Informasi kategori dan daftar kata di dalamnya</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-warning rounded-pill px-3 fw-semibold">
            <i class="fas fa-pen me-1"></i> Edit Kategori
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm h-100" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 72px; height: 72px; background: {{ $kategori->warna ?? '#0284c7' }}18; color: {{ $kategori->warna ?? '#0284c7' }}; font-size: 1.8rem;">
                    <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $kategori->nama }}</h5>
                <small class="text-muted d-block mb-3">Slug: <code>{{ $kategori->slug }}</code></small>

                @if($kategori->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="{{ $kategori->nama }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 160px;">
                    </div>
                @endif

                <p class="text-secondary small mb-3">
                    {{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
                </p>

                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-1 {{ $kategori->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        {{ $kategori->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <span class="badge rounded-pill bg-light text-dark px-3 py-1">
                        Urutan: {{ $kategori->urutan ?? 0 }}
                    </span>
                    <span class="badge rounded-pill px-3 py-1" style="background: {{ $kategori->warna ?? '#0284c7' }}18; color: {{ $kategori->warna ?? '#0284c7' }};">
                        {{ $kategori->katas_count ?? 0 }} Kata
                    </span>
                </div>

                <div class="border-top pt-3 small text-muted">
                    <div>Dibuat: {{ $kategori->created_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
                    <div>Diperbarui: {{ $kategori->updated_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm h-100" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-header bg-transparent py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">Daftar Kata dalam Kategori Ini</h6>
                <a href="{{ route('admin.kata.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                    <i class="fas fa-plus me-1"></i> Tambah Kata
                </a>
            </div>
            <div class="card-body p-0">
                @if($katas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: #f8fafc;">
                                <tr class="small text-secondary fw-bold text-uppercase">
                                    <th class="ps-4">Kata</th>
                                    <th>Arti</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($katas as $kata)
                                    <tr>
                                        <td class="ps-4">
                                            <strong class="text-dark">{{ $kata->kata }}</strong>
                                            @if($kata->pelafalan)
                                                <small class="text-muted d-block">[{{ $kata->pelafalan }}]</small>
                                            @endif
                                        </td>
                                        <td class="text-secondary small">{{ Str::limit($kata->arti, 60) }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $kata->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                                                {{ $kata->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <a href="{{ route('admin.kata.show', $kata->id) }}" class="btn btn-sm btn-light text-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.kata.edit', $kata->id) }}" class="btn btn-sm btn-light text-warning" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center p-3">
                        {{ $katas->links() }}
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-book-open fa-2x opacity-50 mb-2"></i>
                        <p class="mb-0 small">Belum ada kata pada kategori ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
