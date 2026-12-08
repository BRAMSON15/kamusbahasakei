@extends('layouts.admin')

@section('title', 'Tambah Kata Baru')
@section('page-title', 'Tambah Kata Baru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kata</h6>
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
                
                <form action="{{ route('admin.kata.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="kata" class="form-label">Kata <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kata') is-invalid @enderror" 
                                       id="kata" name="kata" value="{{ old('kata') }}" required
                                       placeholder="Masukkan kata">
                                @error('kata')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                        id="kategori_id" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @if(isset($kategoris))
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" 
                                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pelafalan" class="form-label">Pelafalan</label>
                        <input type="text" class="form-control @error('pelafalan') is-invalid @enderror" 
                               id="pelafalan" name="pelafalan" value="{{ old('pelafalan') }}"
                               placeholder="Contoh: al-go-rit-ma">
                        <div class="form-text">Cara pelafalan kata (opsional)</div>
                        @error('pelafalan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="arti" class="form-label">Arti/Definisi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('arti') is-invalid @enderror" 
                                  id="arti" name="arti" rows="4" required
                                  placeholder="Masukkan arti atau definisi kata">{{ old('arti') }}</textarea>
                        @error('arti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contoh" class="form-label">Contoh Penggunaan</label>
                        <textarea class="form-control @error('contoh') is-invalid @enderror" 
                                  id="contoh" name="contoh" rows="3"
                                  placeholder="Berikan contoh penggunaan kata dalam kalimat">{{ old('contoh') }}</textarea>
                        @error('contoh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sinonim" class="form-label">Sinonim</label>
                                <input type="text" class="form-control @error('sinonim') is-invalid @enderror" 
                                       id="sinonim" name="sinonim" value="{{ old('sinonim') }}"
                                       placeholder="Pisahkan dengan koma">
                                <div class="form-text">Kata-kata yang memiliki arti serupa</div>
                                @error('sinonim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="antonim" class="form-label">Antonim</label>
                                <input type="text" class="form-control @error('antonim') is-invalid @enderror" 
                                       id="antonim" name="antonim" value="{{ old('antonim') }}"
                                       placeholder="Pisahkan dengan koma">
                                <div class="form-text">Kata-kata yang berlawanan arti</div>
                                @error('antonim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="etimologi" class="form-label">Etimologi</label>
                        <textarea class="form-control @error('etimologi') is-invalid @enderror" 
                                  id="etimologi" name="etimologi" rows="2"
                                  placeholder="Asal-usul kata (opsional)">{{ old('etimologi') }}</textarea>
                        @error('etimologi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktifkan kata ini
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kata.index') }}" class="btn btn-secondary">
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
    
    <!-- Preview Card -->
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
            </div>
            <div class="card-body">
                <div id="preview-content">
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-eye fa-2x mb-2"></i>
                        <p>Preview akan muncul saat Anda mengisi form</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tips -->
        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Tips</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Gunakan definisi yang jelas dan mudah dipahami
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Berikan contoh penggunaan yang relevan
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Pilih kategori yang tepat untuk memudahkan pencarian
                    </li>
                    <li>
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Periksa ejaan sebelum menyimpan
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Live preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['kata', 'arti', 'contoh', 'pelafalan', 'sinonim', 'antonim'];
    const kategoriSelect = document.getElementById('kategori_id');
    
    inputs.forEach(inputId => {
        const element = document.getElementById(inputId);
        if (element) {
            element.addEventListener('input', updatePreview);
        }
    });
    
    if (kategoriSelect) {
        kategoriSelect.addEventListener('change', updatePreview);
    }
    
    function updatePreview() {
        const kata = document.getElementById('kata').value;
        const arti = document.getElementById('arti').value;
        const contoh = document.getElementById('contoh').value;
        const pelafalan = document.getElementById('pelafalan').value;
        const sinonim = document.getElementById('sinonim').value;
        const antonim = document.getElementById('antonim').value;
        const kategoriText = kategoriSelect.options[kategoriSelect.selectedIndex].text;
        
        if (!kata && !arti) {
            document.getElementById('preview-content').innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-eye fa-2x mb-2"></i>
                    <p>Preview akan muncul saat Anda mengisi form</p>
                </div>
            `;
            return;
        }
        
        let previewHtml = `
            <div class="border-bottom pb-2 mb-3">
                <h5 class="text-primary mb-1">${kata || 'Kata'}</h5>
                ${pelafalan ? `<small class="text-muted">/${pelafalan}/</small>` : ''}
                ${kategoriSelect.value ? `<div class="mt-1"><span class="badge bg-primary">${kategoriText}</span></div>` : ''}
            </div>
        `;
        
        if (arti) {
            previewHtml += `
                <div class="mb-3">
                    <h6 class="text-muted">Arti:</h6>
                    <p class="mb-0">${arti}</p>
                </div>
            `;
        }
        
        if (contoh) {
            previewHtml += `
                <div class="mb-3">
                    <h6 class="text-muted">Contoh:</h6>
                    <p class="mb-0 fst-italic">"${contoh}"</p>
                </div>
            `;
        }
        
        if (sinonim) {
            const sinonimsArray = sinonim.split(',').map(s => s.trim()).filter(s => s);
            if (sinonimsArray.length > 0) {
                previewHtml += `
                    <div class="mb-3">
                        <h6 class="text-muted">Sinonim:</h6>
                        <div class="d-flex flex-wrap gap-1">
                            ${sinonimsArray.map(s => `<span class="badge bg-secondary">${s}</span>`).join('')}
                        </div>
                    </div>
                `;
            }
        }
        
        if (antonim) {
            const antonimsArray = antonim.split(',').map(s => s.trim()).filter(s => s);
            if (antonimsArray.length > 0) {
                previewHtml += `
                    <div class="mb-3">
                        <h6 class="text-muted">Antonim:</h6>
                        <div class="d-flex flex-wrap gap-1">
                            ${antonimsArray.map(s => `<span class="badge bg-warning text-dark">${s}</span>`).join('')}
                        </div>
                    </div>
                `;
            }
        }
        
        document.getElementById('preview-content').innerHTML = previewHtml;
    }
});
</script>
@endpush
@endsection