@extends('layouts.admin')

@section('title', 'Edit Kata: ' . ($kata->kata ?? 'Kata'))

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-amber">
            <i class="fas fa-pen-to-square"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Edit Kata: {{ $kata->kata ?? 'Kata' }}</h4>
            <p class="text-secondary small mb-0">Perbarui definisi, pelafalan, contoh kalimat, dan status kata</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kata.index') }}" class="btn btn-kei-soft rounded-pill px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('kamus.show', $kata->slug ?? '#') }}" class="btn btn-kei-primary rounded-pill px-3 py-2" target="_blank">
            <i class="fas fa-external-link-alt me-1"></i> Lihat di Website
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-edit text-warning me-2"></i>Form Edit Kata
                </h6>
                <span class="badge rounded-pill {{ ($kata->is_active ?? true) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                    {{ ($kata->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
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
                
                <form action="{{ route('admin.kata.update', $kata->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="kata" class="form-label fw-semibold">Kata <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kata') is-invalid @enderror" 
                                   id="kata" name="kata" value="{{ old('kata', $kata->kata ?? '') }}" required
                                   placeholder="Masukkan kata">
                            @error('kata')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-5 mb-3">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                    id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                @if(isset($kategoris))
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" 
                                                {{ old('kategori_id', $kata->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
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
                    
                    <div class="mb-3">
                        <label for="pelafalan" class="form-label fw-semibold">Pelafalan</label>
                        <input type="text" class="form-control @error('pelafalan') is-invalid @enderror" 
                               id="pelafalan" name="pelafalan" value="{{ old('pelafalan', $kata->pelafalan ?? '') }}"
                               placeholder="Contoh: me-dan / ta-hit">
                        <div class="form-text">Cara pelafalan kata (opsional)</div>
                        @error('pelafalan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="arti" class="form-label fw-semibold">Arti / Definisi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('arti') is-invalid @enderror" 
                                  id="arti" name="arti" rows="4" required
                                  placeholder="Masukkan arti atau definisi kata">{{ old('arti', $kata->arti ?? '') }}</textarea>
                        @error('arti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contoh" class="form-label fw-semibold">Contoh Penggunaan</label>
                        <textarea class="form-control @error('contoh') is-invalid @enderror" 
                                  id="contoh" name="contoh" rows="3"
                                  placeholder="Berikan contoh penggunaan kata dalam kalimat">{{ old('contoh', $kata->contoh ?? '') }}</textarea>
                        @error('contoh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sinonim" class="form-label fw-semibold">Sinonim</label>
                            <input type="text" class="form-control @error('sinonim') is-invalid @enderror" 
                                   id="sinonim" name="sinonim" value="{{ old('sinonim', $kata->sinonim ?? '') }}"
                                   placeholder="Pisahkan dengan koma">
                            <div class="form-text">Kata-kata yang memiliki arti serupa</div>
                            @error('sinonim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="antonim" class="form-label fw-semibold">Antonim</label>
                            <input type="text" class="form-control @error('antonim') is-invalid @enderror" 
                                   id="antonim" name="antonim" value="{{ old('antonim', $kata->antonim ?? '') }}"
                                   placeholder="Pisahkan dengan koma">
                            <div class="form-text">Kata-kata yang berlawanan arti</div>
                            @error('antonim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="etimologi" class="form-label fw-semibold">Etimologi & Konteks Budaya</label>
                        <textarea class="form-control @error('etimologi') is-invalid @enderror" 
                                  id="etimologi" name="etimologi" rows="2"
                                  placeholder="Asal-usul kata (opsional)">{{ old('etimologi', $kata->etimologi ?? '') }}</textarea>
                        @error('etimologi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="p-3 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $kata->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Aktifkan kata ini di kamus publik
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between pt-2 border-top">
                        <a href="{{ route('admin.kata.index') }}" class="btn btn-kei-soft rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-kei-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>Update Kata
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Info & Stats -->
    <div class="col-lg-4">
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-chart-pie text-info me-2"></i>Statistik Kata
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 text-center mb-3">
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: #f0f9ff; border: 1px solid #bae6fd;">
                            <div class="h4 fw-extrabold mb-0 text-primary">{{ number_format($kata->views ?? 0) }}</div>
                            <small class="text-secondary fw-semibold">Total Views</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                            <div class="h4 fw-extrabold mb-0 text-success">{{ $kata->favorits_count ?? 0 }}</div>
                            <small class="text-secondary fw-semibold">Favorit</small>
                        </div>
                    </div>
                </div>
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="fw-bold text-dark small">{{ $kata->created_at?->format('d/m/Y') ?? 'N/A' }}</div>
                            <small class="text-muted">Dibuat</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="fw-bold text-dark small">{{ $kata->updated_at?->format('d/m/Y') ?? 'N/A' }}</div>
                            <small class="text-muted">Diperbarui</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-eye text-primary me-2"></i>Live Preview
                </h6>
            </div>
            <div class="card-body p-4">
                <div id="preview-content" class="p-3 rounded-4" style="background: linear-gradient(180deg, #f8fbff 0%, #f1f5f9 100%); border: 1px solid #e2e8f0;">
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['kata', 'arti', 'contoh', 'pelafalan', 'sinonim', 'antonim'];
    const kategoriSelect = document.getElementById('kategori_id');

    const esc = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    updatePreview();

    inputs.forEach(inputId => {
        const element = document.getElementById(inputId);
        if (element) element.addEventListener('input', updatePreview);
    });
    if (kategoriSelect) kategoriSelect.addEventListener('change', updatePreview);

    function updatePreview() {
        const kata = document.getElementById('kata').value;
        const arti = document.getElementById('arti').value;
        const contoh = document.getElementById('contoh').value;
        const pelafalan = document.getElementById('pelafalan').value;
        const sinonim = document.getElementById('sinonim').value;
        const antonim = document.getElementById('antonim').value;
        const kategoriText = kategoriSelect.options[kategoriSelect.selectedIndex]?.text || '';

        let previewHtml = `
            <div class="border-bottom pb-2 mb-3">
                <h5 class="text-primary fw-bold mb-1">${esc(kata || 'Kata')}</h5>
                ${pelafalan ? `<small class="text-muted fst-italic">/${esc(pelafalan)}/</small>` : ''}
                ${kategoriSelect.value ? `<div class="mt-2"><span class="badge rounded-pill bg-primary">${esc(kategoriText)}</span></div>` : ''}
            </div>`;

        if (arti) {
            previewHtml += `<div class="mb-3"><h6 class="text-muted small fw-bold text-uppercase">Arti:</h6><p class="mb-0 small text-dark">${esc(arti)}</p></div>`;
        }
        if (contoh) {
            previewHtml += `<div class="mb-3"><h6 class="text-muted small fw-bold text-uppercase">Contoh:</h6><p class="mb-0 small fst-italic text-secondary">"${esc(contoh)}"</p></div>`;
        }
        if (sinonim) {
            const arr = sinonim.split(',').map(s => s.trim()).filter(Boolean);
            if (arr.length) {
                previewHtml += `<div class="mb-3"><h6 class="text-muted small fw-bold text-uppercase">Sinonim:</h6><div class="d-flex flex-wrap gap-1">${arr.map(s => `<span class="badge bg-secondary">${esc(s)}</span>`).join('')}</div></div>`;
            }
        }
        if (antonim) {
            const arr = antonim.split(',').map(s => s.trim()).filter(Boolean);
            if (arr.length) {
                previewHtml += `<div><h6 class="text-muted small fw-bold text-uppercase">Antonim:</h6><div class="d-flex flex-wrap gap-1">${arr.map(s => `<span class="badge bg-warning text-dark">${esc(s)}</span>`).join('')}</div></div>`;
            }
        }

        document.getElementById('preview-content').innerHTML = previewHtml;
    }
});
</script>
@endpush
@endsection
