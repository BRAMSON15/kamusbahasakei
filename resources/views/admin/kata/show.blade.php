@extends('layouts.admin')

@section('title', 'Detail Kata: ' . ($kata->kata ?? 'Kata'))

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-cyan">
            <i class="fas fa-book-reader"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Detail Kata: {{ $kata->kata ?? 'Kata' }}</h4>
            <p class="text-secondary small mb-0">Informasi lengkap kosakata, statistik, dan aksi cepat moderasi</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kata.index') }}" class="btn btn-kei-soft rounded-pill px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('kamus.show', $kata->slug ?? '#') }}" class="btn btn-kei-primary rounded-pill px-3 py-2" target="_blank">
            <i class="fas fa-external-link-alt me-1"></i> Lihat di Website
        </a>
        <a href="{{ route('admin.kata.edit', $kata->id) }}" class="btn btn-kei-warning rounded-pill px-3 py-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kei-card mb-4">
            <div class="p-4 text-white" style="background: linear-gradient(135deg, #0c2b54 0%, #0284c7 100%); box-shadow: inset 0 -1px 0 rgba(255,255,255,0.2);">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        @if(isset($kata->kategori))
                            <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3);">
                                <i class="{{ $kata->kategori->icon ?? 'fas fa-tag' }} me-1"></i>{{ $kata->kategori->nama }}
                            </span>
                        @endif
                        <h2 class="fw-extrabold mb-1">{{ $kata->kata ?? 'Kata' }}</h2>
                        @if(!empty($kata->pelafalan))
                            <p class="mb-0 opacity-90 fst-italic">
                                <i class="fas fa-volume-up me-2"></i>Pelafalan: <strong>/{{ $kata->pelafalan }}/</strong>
                            </p>
                        @endif
                    </div>
                    <div class="text-sm-end">
                        <span class="badge rounded-pill px-3 py-2 fs-6 shadow-sm bg-{{ ($kata->is_active ?? true) ? 'success' : 'danger' }}">
                            {{ ($kata->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <div class="small opacity-75 mt-2">
                            ID: #{{ $kata->id }} &bull; Slug: <code>{{ $kata->slug }}</code>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="mb-4 pb-3 border-bottom">
                    <h6 class="text-uppercase text-primary fw-bold small mb-2" style="letter-spacing: 0.6px;">
                        <i class="fas fa-book-open me-2"></i>Arti / Definisi
                    </h6>
                    <p class="fs-5 text-dark mb-0">{{ $kata->arti ?? 'Arti kata belum tersedia.' }}</p>
                </div>
                
                @if(!empty($kata->contoh))
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="text-uppercase text-primary fw-bold small mb-2" style="letter-spacing: 0.6px;">
                            <i class="fas fa-quote-left me-2"></i>Contoh Penggunaan
                        </h6>
                        <div class="p-3 rounded-4" style="background: #f0f9ff; border-left: 4px solid #0284c7;">
                            <p class="mb-0 fst-italic text-secondary">"{{ $kata->contoh }}"</p>
                        </div>
                    </div>
                @endif
                
                <div class="row g-3 mb-4">
                    @if(!empty($kata->sinonim))
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-primary fw-bold small mb-2">
                                <i class="fas fa-equals me-2"></i>Sinonim
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $kata->sinonim) as $sinonim)
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2">{{ trim($sinonim) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if(!empty($kata->antonim))
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-primary fw-bold small mb-2">
                                <i class="fas fa-not-equal me-2"></i>Antonim
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $kata->antonim) as $antonim)
                                    <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">{{ trim($antonim) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                
                @if(!empty($kata->etimologi))
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="text-uppercase text-primary fw-bold small mb-2">
                            <i class="fas fa-history me-2"></i>Etimologi
                        </h6>
                        <p class="text-secondary mb-0">{{ $kata->etimologi }}</p>
                    </div>
                @endif
                
                <div class="d-flex flex-wrap justify-content-between small text-muted pt-2">
                    <span><i class="fas fa-calendar-plus me-1 text-primary"></i> Dibuat: {{ $kata->created_at?->format('d M Y, H:i') ?? 'N/A' }}</span>
                    <span><i class="fas fa-clock me-1 text-primary"></i> Diperbarui: {{ $kata->updated_at?->format('d M Y, H:i') ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        
        @if(isset($relatedWords) && $relatedWords->count() > 0)
            <div class="kei-card">
                <div class="kei-card-header">
                    <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                        <i class="fas fa-link text-primary me-2"></i>Kata Terkait dalam Kategori Sama
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @foreach($relatedWords as $related)
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark">{{ $related->kata }}</h6>
                                        <small class="text-muted">{{ Str::limit($related->arti, 50) }}</small>
                                    </div>
                                    <a href="{{ route('admin.kata.show', $related->id) }}" class="kei-action-btn text-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-chart-bar text-primary me-2"></i>Statistik Kata
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 text-center">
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
            </div>
        </div>
        
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.kata.edit', $kata->id) }}" class="btn btn-kei-warning rounded-pill py-2">
                        <i class="fas fa-edit me-2"></i>Edit Kata
                    </a>
                    
                    <button type="button" class="btn {{ ($kata->is_active ?? true) ? 'btn-kei-soft' : 'btn-kei-success' }} rounded-pill py-2"
                            onclick="toggleStatus({{ $kata->id }})">
                        <i class="fas fa-{{ ($kata->is_active ?? true) ? 'eye-slash' : 'eye' }} me-2"></i>
                        {{ ($kata->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    
                    <button type="button" class="btn btn-kei-primary rounded-pill py-2" onclick="duplicateKata({{ $kata->id }})">
                        <i class="fas fa-copy me-2"></i>Duplikasi Kata
                    </button>
                    
                    <hr class="my-2">
                    
                    <button type="button" class="btn btn-kei-danger rounded-pill py-2" onclick="deleteKata({{ $kata->id }})">
                        <i class="fas fa-trash me-2"></i>Hapus Kata
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteKata(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kata ini? Tindakan ini tidak dapat dibatalkan.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/kata/${id}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

function toggleStatus(id) {
    if (confirm('Apakah Anda yakin ingin mengubah status kata ini?')) {
        fetch(`/admin/kata/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengubah status kata');
            }
        })
        .catch(() => alert('Terjadi kesalahan'));
    }
}

function duplicateKata(id) {
    if (confirm('Apakah Anda yakin ingin menduplikasi kata ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/kata/${id}/duplicate`;

        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';

        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection
