@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori: ' . ($kategori->nama ?? 'Kategori'))

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Kategori</h6>
                <div>
                    <a href="{{ route('kategori.show', $kategori->slug ?? '#') }}" 
                       class="btn btn-sm btn-info" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>Lihat di Website
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" 
                                       name="nama" 
                                       value="{{ old('nama', $kategori->nama) }}" 
                                       required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" 
                                       class="form-control @error('slug') is-invalid @enderror" 
                                       id="slug" 
                                       name="slug" 
                                       value="{{ old('slug', $kategori->slug) }}" 
                                       readonly>
                                <small class="form-text text-muted">Slug akan dibuat otomatis dari nama kategori</small>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4" 
                                  placeholder="Masukkan deskripsi kategori...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna Kategori</label>
                                <div class="input-group">
                                    <input type="color" 
                                           class="form-control form-control-color @error('warna') is-invalid @enderror" 
                                           id="warna" 
                                           name="warna" 
                                           value="{{ old('warna', $kategori->warna ?? '#007bff') }}" 
                                           title="Pilih warna kategori">
                                    <input type="text" 
                                           class="form-control" 
                                           id="warna-text" 
                                           value="{{ old('warna', $kategori->warna ?? '#007bff') }}" 
                                           readonly>
                                </div>
                                @error('warna')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="icon" class="form-label">Icon (Font Awesome)</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="{{ old('icon', $kategori->icon ?? 'fas fa-folder') }}" id="icon-preview"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('icon') is-invalid @enderror" 
                                           id="icon" 
                                           name="icon" 
                                           value="{{ old('icon', $kategori->icon) }}" 
                                           placeholder="fas fa-folder">
                                </div>
                                <small class="form-text text-muted">Contoh: fas fa-book, fas fa-laptop, fas fa-heart</small>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="urutan" class="form-label">Urutan Tampil</label>
                                <input type="number" 
                                       class="form-control @error('urutan') is-invalid @enderror" 
                                       id="urutan" 
                                       name="urutan" 
                                       value="{{ old('urutan', $kategori->urutan ?? 0) }}" 
                                       min="0">
                                <small class="form-text text-muted">Semakin kecil angka, semakin awal tampil</small>
                                @error('urutan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="is_active" 
                                           name="is_active" 
                                           value="1" 
                                           {{ old('is_active', $kategori->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Aktif
                                    </label>
                                </div>
                                <small class="form-text text-muted">Kategori aktif akan ditampilkan di website</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Kategori</label>
                        @if($kategori->gambar)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $kategori->gambar) }}" 
                                     alt="Gambar kategori" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="hapus_gambar" 
                                           name="hapus_gambar" 
                                           value="1">
                                    <label class="form-check-label text-danger" for="hapus_gambar">
                                        Hapus gambar yang ada
                                    </label>
                                </div>
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('gambar') is-invalid @enderror" 
                               id="gambar" 
                               name="gambar" 
                               accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Kategori
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Info Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Kategori</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Dibuat:</strong></p>
                        <p class="text-muted">{{ $kategori->created_at?->format('d M Y H:i') ?? 'N/A' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Diupdate:</strong></p>
                        <p class="text-muted">{{ $kategori->updated_at?->format('d M Y H:i') ?? 'N/A' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Total Kata:</strong></p>
                        <p class="text-primary fw-bold">{{ $kategori->katas_count ?? 0 }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Status:</strong></p>
                        <span class="badge bg-{{ $kategori->is_active ? 'success' : 'secondary' }}">
                            {{ $kategori->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview Kategori</h6>
            </div>
            <div class="card-body text-center">
                <div class="kategori-preview p-3 rounded" 
                     style="background-color: {{ $kategori->warna ?? '#007bff' }}20; border: 2px solid {{ $kategori->warna ?? '#007bff' }};">
                    <i class="{{ $kategori->icon ?? 'fas fa-folder' }} fa-3x mb-3" 
                       style="color: {{ $kategori->warna ?? '#007bff' }};"></i>
                    <h5 class="mb-2">{{ $kategori->nama }}</h5>
                    @if($kategori->deskripsi)
                        <p class="text-muted small">{{ Str::limit($kategori->deskripsi, 100) }}</p>
                    @endif
                    <small class="text-muted">{{ $kategori->katas_count ?? 0 }} kata</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto generate slug from nama
    const namaInput = document.getElementById('nama');
    const slugInput = document.getElementById('slug');
    
    namaInput.addEventListener('input', function() {
        const nama = this.value;
        const slug = nama.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        slugInput.value = slug;
    });
    
    // Color picker sync
    const colorInput = document.getElementById('warna');
    const colorText = document.getElementById('warna-text');
    
    colorInput.addEventListener('change', function() {
        colorText.value = this.value;
        updatePreview();
    });
    
    // Icon preview
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('icon-preview');
    
    iconInput.addEventListener('input', function() {
        iconPreview.className = this.value || 'fas fa-folder';
        updatePreview();
    });
    
    // Update preview
    function updatePreview() {
        const preview = document.querySelector('.kategori-preview');
        const previewIcon = preview.querySelector('i');
        const previewTitle = preview.querySelector('h5');
        const color = colorInput.value;
        const icon = iconInput.value || 'fas fa-folder';
        const nama = namaInput.value || 'Nama Kategori';
        
        preview.style.backgroundColor = color + '20';
        preview.style.borderColor = color;
        previewIcon.className = icon + ' fa-3x mb-3';
        previewIcon.style.color = color;
        previewTitle.textContent = nama;
    }
    
    // Update preview on input changes
    namaInput.addEventListener('input', updatePreview);
});
</script>
@endsection