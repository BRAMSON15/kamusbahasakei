@extends('layouts.admin')

@section('title', 'Detail Kata')
@section('page-title', 'Detail Kata: ' . ($kata->kata ?? 'Kata'))

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Word Details -->
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Kata</h6>
                <div class="btn-group">
                    <a href="{{ route('kamus.show', $kata->slug ?? '#') }}" 
                       class="btn btn-sm btn-info" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>Lihat di Website
                    </a>
                    <a href="{{ route('admin.kata.edit', $kata->id ?? 1) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" 
                            onclick="deleteKata({{ $kata->id ?? 1 }})">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="text-primary mb-2">{{ $kata->kata ?? 'Kata' }}</h2>
                        
                        @if(isset($kata->pelafalan))
                            <p class="text-muted mb-3">
                                <i class="fas fa-volume-up me-2"></i>
                                Pelafalan: <strong>/{{ $kata->pelafalan }}/</strong>
                            </p>
                        @endif
                        
                        @if(isset($kata->kategori))
                            <div class="mb-3">
                                <span class="badge bg-primary fs-6">
                                    <i class="fas fa-tag me-1"></i>{{ $kata->kategori->nama }}
                                </span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-md-4 text-end">
                        <div class="mb-2">
                            <span class="badge bg-{{ ($kata->is_active ?? true) ? 'success' : 'danger' }} fs-6">
                                {{ ($kata->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <small class="text-muted">
                            ID: {{ $kata->id ?? 'N/A' }}<br>
                            Slug: {{ $kata->slug ?? 'N/A' }}
                        </small>
                    </div>
                </div>
                
                <hr>
                
                <!-- Definition -->
                <div class="mb-4">
                    <h5 class="text-muted mb-2">
                        <i class="fas fa-book-open me-2"></i>Arti/Definisi
                    </h5>
                    <p class="fs-5">{{ $kata->arti ?? 'Arti kata belum tersedia.' }}</p>
                </div>
                
                <!-- Example -->
                @if(isset($kata->contoh))
                    <div class="mb-4">
                        <h5 class="text-muted mb-2">
                            <i class="fas fa-quote-left me-2"></i>Contoh Penggunaan
                        </h5>
                        <blockquote class="blockquote">
                            <p class="mb-0 fst-italic">"{{ $kata->contoh }}"</p>
                        </blockquote>
                    </div>
                @endif
                
                <!-- Synonyms & Antonyms -->
                <div class="row">
                    @if(isset($kata->sinonim))
                        <div class="col-md-6 mb-4">
                            <h5 class="text-muted mb-2">
                                <i class="fas fa-equals me-2"></i>Sinonim
                            </h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $kata->sinonim) as $sinonim)
                                    <span class="badge bg-secondary fs-6">{{ trim($sinonim) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if(isset($kata->antonim))
                        <div class="col-md-6 mb-4">
                            <h5 class="text-muted mb-2">
                                <i class="fas fa-not-equal me-2"></i>Antonim
                            </h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $kata->antonim) as $antonim)
                                    <span class="badge bg-warning text-dark fs-6">{{ trim($antonim) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Etymology -->
                @if(isset($kata->etimologi))
                    <div class="mb-4">
                        <h5 class="text-muted mb-2">
                            <i class="fas fa-history me-2"></i>Etimologi
                        </h5>
                        <p>{{ $kata->etimologi }}</p>
                    </div>
                @endif
                
                <!-- Metadata -->
                <div class="row mt-4 pt-4 border-top">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-calendar-plus me-1"></i>
                            Dibuat: {{ isset($kata->created_at) ? $kata->created_at->format('d M Y H:i') : 'N/A' }}
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            <i class="fas fa-calendar-edit me-1"></i>
                            Diperbarui: {{ isset($kata->updated_at) ? $kata->updated_at->format('d M Y H:i') : 'N/A' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Words -->
        @if(isset($relatedWords) && $relatedWords->count() > 0)
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kata Terkait</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($relatedWords as $related)
                            <div class="col-md-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-0">{{ $related->kata }}</h6>
                                                <small class="text-muted">{{ Str::limit($related->arti, 50) }}</small>
                                            </div>
                                            <a href="{{ route('admin.kata.show', $related->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Statistics -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h4 mb-0 text-info">{{ $kata->views ?? 0 }}</div>
                            <small class="text-muted">Total Views</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h4 mb-0 text-success">{{ $kata->favorits_count ?? 0 }}</div>
                        <small class="text-muted">Favorit</small>
                    </div>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h6 mb-0 text-warning">{{ $kata->searches_count ?? 0 }}</div>
                            <small class="text-muted">Pencarian</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h6 mb-0 text-primary">{{ $kata->shares_count ?? 0 }}</div>
                        <small class="text-muted">Dibagikan</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.kata.edit', $kata->id ?? 1) }}" 
                       class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Kata
                    </a>
                    
                    <button type="button" class="btn btn-{{ ($kata->is_active ?? true) ? 'secondary' : 'success' }}"
                            onclick="toggleStatus({{ $kata->id ?? 1 }})">
                        <i class="fas fa-{{ ($kata->is_active ?? true) ? 'eye-slash' : 'eye' }} me-2"></i>
                        {{ ($kata->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    
                    <button type="button" class="btn btn-info" onclick="duplicateKata({{ $kata->id ?? 1 }})">
                        <i class="fas fa-copy me-2"></i>Duplikasi
                    </button>
                    
                    <hr>
                    
                    <button type="button" class="btn btn-danger" onclick="deleteKata({{ $kata->id ?? 1 }})">
                        <i class="fas fa-trash me-2"></i>Hapus Kata
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Activity Log -->
        @if(isset($kata->activities) && $kata->activities->count() > 0)
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Log Aktivitas</h6>
                </div>
                <div class="card-body">
                    @foreach($kata->activities->take(10) as $activity)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-{{ $activity->icon ?? 'circle' }} text-{{ $activity->color ?? 'primary' }}"></i>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <div class="small">
                                    <strong>{{ $activity->description }}</strong>
                                </div>
                                <div class="text-muted small">
                                    {{ $activity->created_at->diffForHumans() }}
                                    @if(isset($activity->causer))
                                        oleh {{ $activity->causer->name }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Back Button -->
<div class="row mt-4">
    <div class="col-12">
        <a href="{{ route('admin.kata.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Kata
        </a>
    </div>
</div>

@push('scripts')
<script>
function deleteKata(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kata ini? Tindakan ini tidak dapat dibatalkan.')) {
        // Create form and submit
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
        // Implementation for toggling status
        // This would typically be a separate route/endpoint
        fetch(`/admin/kata/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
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