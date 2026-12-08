@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-green">
            <i class="fas fa-folder-plus"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Tambah Kategori Baru</h4>
            <p class="text-secondary small mb-0">Buat kategori tematik baru lengkap dengan ikon, warna pengenal, dan gambar</p>
        </div>
    </div>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-kei-soft rounded-pill px-4 py-2">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-edit text-success me-2"></i>Form Tambah Kategori
                </h6>
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1">Kategori Baru</span>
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
                
                <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama') }}" required
                                   placeholder="Masukkan nama kategori">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="slug" class="form-label fw-semibold">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug') }}"
                                   placeholder="Otomatis dari nama kategori">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="3"
                                  placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label fw-semibold">Icon (Font Awesome)</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i id="icon-preview" class="{{ old('icon', 'fas fa-folder') }} text-primary"></i>
                                </span>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                       id="icon" name="icon" value="{{ old('icon', 'fas fa-folder') }}"
                                       placeholder="fas fa-folder">
                            </div>
                            <div class="form-text">Pilih ikon cepat di panel kanan atau tulis class Font Awesome</div>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="warna" class="form-label fw-semibold">Warna Pengenal</label>
                            <div class="input-group">
                                <input type="color" 
                                       class="form-control form-control-color @error('warna') is-invalid @enderror" 
                                       id="warna" name="warna" value="{{ old('warna', '#0284c7') }}"
                                       title="Pilih warna kategori" style="max-width: 60px; border-radius: 12px 0 0 12px;">
                                <input type="text" class="form-control" id="warna-text" 
                                       value="{{ old('warna', '#0284c7') }}" readonly style="border-radius: 0 12px 12px 0;">
                            </div>
                            @error('warna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                                   id="urutan" name="urutan" value="{{ old('urutan', 0) }}" min="0">
                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="gambar" class="form-label fw-semibold">Gambar Kategori (Opsional)</label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                                   id="gambar" name="gambar" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF, WebP. Maksimal 2MB</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="p-3 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Aktifkan kategori ini di website
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-2 border-top">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-kei-soft rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" name="action" value="save" class="btn btn-kei-primary rounded-pill px-4">
                                <i class="fas fa-save me-2"></i>Simpan
                            </button>
                            <button type="submit" name="action" value="save_and_new" class="btn btn-kei-success rounded-pill px-4">
                                <i class="fas fa-plus me-2"></i>Simpan & Tambah Lagi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Preview & Icon Selector -->
    <div class="col-lg-4">
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-eye text-primary me-2"></i>Preview Kartu Kategori
                </h6>
            </div>
            <div class="card-body p-4 text-center">
                <div id="preview-box" class="p-4 rounded-4 shadow-sm" style="background: #0284c712; border: 2px solid #0284c7;">
                    <div class="mb-3">
                        <i id="preview-icon" class="fas fa-folder fa-3x" style="color: #0284c7;"></i>
                    </div>
                    <h5 id="preview-nama" class="fw-bold text-dark">Nama Kategori</h5>
                    <p id="preview-deskripsi" class="text-muted small">Deskripsi kategori akan muncul di sini</p>
                    <span id="preview-badge" class="badge rounded-pill px-3 py-1">0 kata</span>
                </div>
            </div>
        </div>
        
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-icons text-success me-2"></i>Pilih Icon Cepat
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-2">
                    @php
                        $presetIcons = [
                            ['fas fa-tree', 'Alam'],
                            ['fas fa-comments', 'Umum'],
                            ['fas fa-utensils', 'Kuliner'],
                            ['fas fa-users', 'Keluarga'],
                            ['fas fa-briefcase', 'Kerja'],
                            ['fas fa-landmark', 'Budaya'],
                            ['fas fa-heartbeat', 'Kesehatan'],
                            ['fas fa-globe', 'Geografi'],
                        ];
                    @endphp
                    @foreach($presetIcons as [$ico, $lbl])
                        <div class="col-3 text-center">
                            <button type="button" class="btn btn-kei-soft btn-sm w-100 py-2 rounded-3" onclick="selectIcon('{{ $ico }}')">
                                <i class="{{ $ico }}"></i>
                            </button>
                            <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ $lbl }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('nama').addEventListener('input', function() {
    const slug = this.value.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
    document.getElementById('slug').value = slug;
    updatePreview();
});

document.getElementById('icon').addEventListener('input', function() {
    const iconClass = this.value || 'fas fa-folder';
    document.getElementById('icon-preview').className = iconClass + ' text-primary';
    updatePreview();
});

function updatePreview() {
    const nama = document.getElementById('nama').value || 'Nama Kategori';
    const deskripsi = document.getElementById('deskripsi').value || 'Deskripsi kategori akan muncul di sini';
    const icon = document.getElementById('icon').value || 'fas fa-folder';
    const warna = document.getElementById('warna').value || '#0284c7';

    document.getElementById('warna-text').value = warna;
    document.getElementById('preview-nama').textContent = nama;
    document.getElementById('preview-deskripsi').textContent = deskripsi;
    const previewBox = document.getElementById('preview-box');
    previewBox.style.backgroundColor = warna + '15';
    previewBox.style.borderColor = warna;

    const previewIcon = document.getElementById('preview-icon');
    previewIcon.className = `${icon} fa-3x`;
    previewIcon.style.color = warna;

    const previewBadge = document.getElementById('preview-badge');
    previewBadge.style.backgroundColor = warna + '22';
    previewBadge.style.color = warna;
}

function selectIcon(iconClass) {
    document.getElementById('icon').value = iconClass;
    document.getElementById('icon-preview').className = iconClass + ' text-primary';
    updatePreview();
}

document.getElementById('deskripsi').addEventListener('input', updatePreview);
document.getElementById('warna').addEventListener('input', updatePreview);
document.getElementById('warna').addEventListener('change', updatePreview);
updatePreview();
</script>
@endpush
@endsection
