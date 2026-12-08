@extends('layouts.admin')

@section('title', 'Detail Kategori: ' . $kategori->nama)

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d" style="background: {{ $kategori->warna ?? '#0284c7' }};">
            <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Detail Kategori: {{ $kategori->nama }}</h4>
            <p class="text-secondary small mb-0">Informasi kategori dan daftar kosakata di dalamnya</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-kei-soft rounded-pill px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-kei-warning rounded-pill px-3 py-2">
            <i class="fas fa-pen me-1"></i> Edit Kategori
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="kei-card h-100">
            <div class="card-body p-4 text-center">
                <div class="rounded-4 d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                     style="width: 78px; height: 78px; background: linear-gradient(135deg, {{ $kategori->warna ?? '#0284c7' }}28, {{ $kategori->warna ?? '#0284c7' }}12); color: {{ $kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kategori->warna ?? '#0284c7' }}35; font-size: 1.9rem;">
                    <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $kategori->nama }}</h5>
                <small class="text-muted d-block mb-3">Slug: <code>{{ $kategori->slug }}</code></small>

                @if($kategori->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="{{ $kategori->nama }}" class="img-fluid rounded-4 shadow-sm" style="max-height: 160px;">
                    </div>
                @endif

                <p class="text-secondary small mb-3">
                    {{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-1 {{ $kategori->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        {{ $kategori->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <span class="badge rounded-pill bg-light text-dark border px-3 py-1">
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
        <div class="kei-card h-100">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">Daftar Kata dalam Kategori Ini</h6>
                <a href="{{ route('admin.kata.create') }}" class="btn btn-sm btn-kei-primary rounded-pill px-3 py-1">
                    <i class="fas fa-plus me-1"></i> Tambah Kata
                </a>
            </div>
            <div class="card-body p-0">
                @if($katas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover kei-table mb-0">
                            <thead>
                                <tr>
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
                                            <div class="kei-action-group justify-content-end">
                                                <a href="{{ route('admin.kata.show', $kata->id) }}" class="kei-action-btn text-info" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.kata.edit', $kata->id) }}" class="kei-action-btn text-warning" title="Edit">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                            </div>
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
