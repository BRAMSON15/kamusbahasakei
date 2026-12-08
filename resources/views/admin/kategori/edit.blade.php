@extends('layouts.admin')

@section('title', 'Edit Kategori: ' . ($kategori->nama ?? 'Kategori'))

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-amber">
            <i class="fas fa-pen-to-square"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Edit Kategori: {{ $kategori->nama ?? 'Kategori' }}</h4>
            <p class="text-secondary small mb-0">Perbarui nama, warna pengenal, ikon, dan gambar kategori</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-kei-soft rounded-pill px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('kategori.show', $kategori->slug ?? '#') }}" class="btn btn-kei-primary rounded-pill px-3 py-2" target="_blank">
            <i class="fas fa-external-link-alt me-1"></i> Lihat di Website
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-edit text-warning me-2"></i>Form Edit Kategori
                </h6>
                <span class="badge rounded-pill {{ $kategori->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                    {{ $kategori->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            
            <div class="card-body p-4 kei-form">
                @if ($errors->any())
                    <div class="alert alert-danger kei-alert mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="slug" class="form-label fw-semibold">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug', $kategori->slug) }}" readonly>
                            <small class="form-text text-muted">Slug dibuat otomatis dari nama kategori</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="3" 
                                  placeholder="Masukkan deskripsi kategori...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="warna" class="form-label fw-semibold">Warna Kategori</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color @error('warna') is-invalid @enderror" 
                                       id="warna" name="warna" value="{{ old('warna', $kategori->warna ?? '#0284c7') }}" 
                                       title="Pilih warna kategori" style="max-width: 60px; border-radius: 12px 0 0 12px;">
                                <input type="text" class="form-control" id="warna-text" 
                                       value="{{ old('warna', $kategori->warna ?? '#0284c7') }}" readonly style="border-radius: 0 12px 12px 0;">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label fw-semibold">Icon (Font Awesome)</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="{{ old('icon', $kategori->icon ?? 'fas fa-folder') }} text-primary" id="icon-preview"></i>
                                </span>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                       id="icon" name="icon" value="{{ old('icon', $kategori->icon) }}" placeholder="fas fa-folder">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                                   id="urutan" name="urutan" value="{{ old('urutan', $kategori->urutan ?? 0) }}" min="0">
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label for="gambar" class="form-label fw-semibold">Gambar Kategori</label>
                            @if($kategori->gambar)
                                <div class="mb-2 p-2 rounded-3 bg-light border d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar kategori" class="rounded-3 shadow-sm" style="max-width: 90px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1">
                                        <label class="form-check-label text-danger small fw-semibold" for="hapus_gambar">Hapus gambar saat ini</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*">
                        </div>
                    </div>

                    <div class="p-3 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $kategori->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Aktifkan kategori di website</label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between pt-2 border-top">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-kei-soft rounded-pill px-4">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-kei-primary rounded-pill px-4">
                            <i class="fas fa-save me-1"></i> Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-info-circle text-primary me-2"></i>Informasi Kategori
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 text-center mb-3">
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: #f0f9ff; border: 1px solid #bae6fd;">
                            <div class="h4 fw-extrabold mb-0 text-primary">{{ $kategori->katas_count ?? 0 }}</div>
                            <small class="text-secondary fw-semibold">Total Kata</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <span class="badge rounded-pill bg-{{ $kategori->is_active ? 'success' : 'secondary' }} px-3 py-2">
                                {{ $kategori->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <small class="d-block text-muted mt-1">Status</small>
                        </div>
                    </div>
                </div>
                <div class="small text-muted d-flex flex-column gap-1 border-top pt-3">
                    <div><strong>Dibuat:</strong> {{ $kategori->created_at?->format('d M Y H:i') ?? 'N/A' }}</div>
                    <div><strong>Diupdate:</strong> {{ $kategori->updated_at?->format('d M Y H:i') ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-eye text-primary me-2"></i>Preview Kategori
                </h6>
            </div>
            <div class="card-body p-4 text-center">
                <div class="kategori-preview p-4 rounded-4 shadow-sm" 
                     style="background-color: {{ $kategori->warna ?? '#0284c7' }}18; border: 2px solid {{ $kategori->warna ?? '#0284c7' }};">
                    <i class="{{ $kategori->icon ?? 'fas fa-folder' }} fa-3x mb-3" 
                       style="color: {{ $kategori->warna ?? '#0284c7' }};"></i>
                    <h5 class="mb-2 fw-bold text-dark">{{ $kategori->nama }}</h5>
                    @if($kategori->deskripsi)
                        <p class="text-muted small">{{ Str::limit($kategori->deskripsi, 100) }}</p>
                    @endif
                    <small class="text-muted fw-semibold">{{ $kategori->katas_count ?? 0 }} kata</small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const namaInput = document.getElementById('nama');
    const slugInput = document.getElementById('slug');
    const colorInput = document.getElementById('warna');
    const colorText = document.getElementById('warna-text');
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('icon-preview');

    namaInput.addEventListener('input', function() {
        const slug = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        slugInput.value = slug;
        updatePreview();
    });

    colorInput.addEventListener('input', function() {
        colorText.value = this.value;
        updatePreview();
    });

    iconInput.addEventListener('input', function() {
        iconPreview.className = (this.value || 'fas fa-folder') + ' text-primary';
        updatePreview();
    });

    function updatePreview() {
        const preview = document.querySelector('.kategori-preview');
        const previewIcon = preview.querySelector('i');
        const previewTitle = preview.querySelector('h5');
        const color = colorInput.value;
        const icon = iconInput.value || 'fas fa-folder';
        const nama = namaInput.value || 'Nama Kategori';

        preview.style.backgroundColor = color + '18';
        preview.style.borderColor = color;
        previewIcon.className = icon + ' fa-3x mb-3';
        previewIcon.style.color = color;
        previewTitle.textContent = nama;
    }
});
</script>
@endpush
@endsection
