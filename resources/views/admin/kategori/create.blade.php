@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')
@section('page-title', 'Tambah Kategori Baru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kategori</h6>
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
                
                <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required
                               placeholder="Masukkan nama kategori">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" name="slug" value="{{ old('slug') }}"
                               placeholder="Akan dibuat otomatis jika kosong">
                        <div class="form-text">URL-friendly version dari nama kategori</div>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4"
                                  placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="icon" class="form-label">Icon</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i id="icon-preview" class="fas fa-folder"></i>
                                    </span>
                                    <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                           id="icon" name="icon" value="{{ old('icon') }}"
                                           placeholder="fas fa-folder">
                                </div>
                                <div class="form-text">Font Awesome class (contoh: fas fa-laptop-code)</div>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna</label>
                                <div class="input-group">
                                    <input type="color" 
                                           class="form-control form-control-color @error('warna') is-invalid @enderror" 
                                           id="warna" name="warna" value="{{ old('warna', '#0284c7') }}"
                                           title="Pilih warna kategori">
                                    <input type="text" class="form-control" id="warna-text" 
                                           value="{{ old('warna', '#0284c7') }}" readonly>
                                </div>
                                <div class="form-text">Pilih warna identitas kategori (format hex)</div>
                                @error('warna')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Kategori (Opsional)</label>
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                               id="gambar" name="gambar" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF, WebP. Maksimal 2MB</div>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="urutan" class="form-label">Urutan</label>
                        <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                               id="urutan" name="urutan" value="{{ old('urutan', 0) }}" min="0"
                               placeholder="0">
                        <div class="form-text">Urutan tampil kategori (semakin kecil semakin atas)</div>
                        @error('urutan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktifkan kategori ini
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <div>
                            <button type="submit" name="action" value="save" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan
                            </button>
                            <button type="submit" name="action" value="save_and_new" class="btn btn-success">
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
        <!-- Preview Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
            </div>
            <div class="card-body text-center">
                <div id="preview-content">
                    <div class="mb-3">
                        <i id="preview-icon" class="fas fa-folder fa-3x text-primary"></i>
                    </div>
                    <h5 id="preview-nama">Nama Kategori</h5>
                    <p id="preview-deskripsi" class="text-muted">Deskripsi kategori akan muncul di sini</p>
                    <span id="preview-badge" class="badge bg-primary">0 kata</span>
                </div>
            </div>
        </div>
        
        <!-- Icon Selector -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Pilih Icon</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-graduation-cap')">
                            <i class="fas fa-graduation-cap"></i>
                        </button>
                        <small class="text-muted">Pendidikan</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-laptop-code')">
                            <i class="fas fa-laptop-code"></i>
                        </button>
                        <small class="text-muted">Teknologi</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-briefcase')">
                            <i class="fas fa-briefcase"></i>
                        </button>
                        <small class="text-muted">Bisnis</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-heartbeat')">
                            <i class="fas fa-heartbeat"></i>
                        </button>
                        <small class="text-muted">Kesehatan</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-palette')">
                            <i class="fas fa-palette"></i>
                        </button>
                        <small class="text-muted">Seni</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-leaf')">
                            <i class="fas fa-leaf"></i>
                        </button>
                        <small class="text-muted">Alam</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-utensils')">
                            <i class="fas fa-utensils"></i>
                        </button>
                        <small class="text-muted">Kuliner</small>
                    </div>
                    <div class="col-3 text-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" 
                                onclick="selectIcon('fas fa-globe')">
                            <i class="fas fa-globe"></i>
                        </button>
                        <small class="text-muted">Geografi</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tips -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Tips</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Gunakan nama yang jelas dan mudah dipahami
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Pilih icon yang relevan dengan kategori
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Deskripsi membantu pengguna memahami kategori
                    </li>
                    <li>
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Atur urutan untuk menentukan prioritas tampil
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto generate slug
document.getElementById('nama').addEventListener('input', function() {
    const nama = this.value;
    const slug = nama.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim('-');
    document.getElementById('slug').value = slug;
    updatePreview();
});

// Update icon preview
document.getElementById('icon').addEventListener('input', function() {
    const iconClass = this.value || 'fas fa-folder';
    document.getElementById('icon-preview').className = iconClass;
    updatePreview();
});

// Update preview
function updatePreview() {
    const nama = document.getElementById('nama').value || 'Nama Kategori';
    const deskripsi = document.getElementById('deskripsi').value || 'Deskripsi kategori akan muncul di sini';
    const icon = document.getElementById('icon').value || 'fas fa-folder';
    const warna = document.getElementById('warna').value || '#0284c7';
    
    document.getElementById('warna-text').value = warna;
    document.getElementById('preview-nama').textContent = nama;
    document.getElementById('preview-deskripsi').textContent = deskripsi;
    const previewIcon = document.getElementById('preview-icon');
    previewIcon.className = `${icon} fa-3x`;
    previewIcon.style.color = warna;
    const previewBadge = document.getElementById('preview-badge');
    previewBadge.className = 'badge rounded-pill px-3 py-1';
    previewBadge.style.backgroundColor = warna + '20';
    previewBadge.style.color = warna;
}

// Select icon
function selectIcon(iconClass) {
    document.getElementById('icon').value = iconClass;
    document.getElementById('icon-preview').className = iconClass;
    updatePreview();
}

// Listen to other inputs
document.getElementById('deskripsi').addEventListener('input', updatePreview);
document.getElementById('warna').addEventListener('input', updatePreview);
document.getElementById('warna').addEventListener('change', updatePreview);
updatePreview();
</script>
@endpush
@endsection