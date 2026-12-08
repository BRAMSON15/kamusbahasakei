@extends('layouts.admin')

@section('title', 'Manajemen Kosakata Kei')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-blue">
            <i class="fas fa-book-open"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Daftar Kosakata Bahasa Kei</h4>
            <p class="text-secondary small mb-0">Kelola dan pantau seluruh perbendaharaan kata kamus digital</p>
        </div>
    </div>
    <a href="{{ route('admin.kata.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
        <i class="fas fa-plus me-2"></i>Tambah Kata Baru
    </a>
</div>

<!-- Filters Card -->
<div class="kei-card mb-4 kei-filter-bar">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.kata.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #cbd5e1;">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="Cari kata atau arti..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @if(isset($kategoris))
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A - Z)</option>
                        <option value="populer" {{ in_array(request('sort'), ['populer', 'views']) ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-kei-primary w-100 rounded-3 py-2" title="Terapkan Filter">
                        <i class="fas fa-filter"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Words Table Card -->
<div class="kei-card">
    <div class="kei-card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Total Kosakata:
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 ms-1">{{ isset($katas) ? $katas->total() : 0 }}</span>
        </h6>
        @if(request()->anyFilled(['search', 'kategori', 'status', 'sort']))
            <a href="{{ route('admin.kata.index') }}" class="btn btn-sm btn-kei-soft rounded-pill px-3">
                <i class="fas fa-undo me-1"></i> Reset Filter
            </a>
        @endif
    </div>
    
    <div class="card-body p-0">
        @if(isset($katas) && $katas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover kei-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="40">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="form-check-input">
                            </th>
                            <th>Kata (Kei)</th>
                            <th>Kategori</th>
                            <th>Arti</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-4 text-end" width="175">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($katas as $kata)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" name="selected_ids[]" value="{{ $kata->id }}" class="row-checkbox form-check-input">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="kei-action-btn text-primary flex-shrink-0"
                                                onclick="playAudio('{{ addslashes($kata->kata) }}')" title="Dengar suara">
                                            <i class="fas fa-volume-up small"></i>
                                        </button>
                                        <div>
                                            <a href="{{ route('admin.kata.show', $kata->id) }}" class="text-decoration-none">
                                                <strong class="text-dark">{{ $kata->kata }}</strong>
                                            </a>
                                            @if($kata->pelafalan)
                                                <small class="text-primary d-block fst-italic">[{{ $kata->pelafalan }}]</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($kata->kategori)
                                        <span class="badge rounded-pill px-3 py-1 fw-semibold"
                                              style="background: {{ $kata->kategori->warna ?? '#0284c7' }}18; color: {{ $kata->kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kata->kategori->warna ?? '#0284c7' }}30;">
                                            {{ $kata->kategori->nama }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-secondary rounded-pill border">Umum</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ Str::limit($kata->arti, 48) }}</td>
                                <td>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1">
                                        <i class="fas fa-eye me-1 text-primary"></i> {{ number_format($kata->views ?? 0) }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button"
                                            onclick="toggleStatus({{ $kata->id }})"
                                            class="badge border-0 rounded-pill shadow-sm {{ ($kata->is_active ?? true) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 fw-semibold"
                                            title="Klik untuk ubah status" style="cursor: pointer;">
                                        <i class="fas fa-{{ ($kata->is_active ?? true) ? 'check-circle' : 'ban' }} me-1"></i>
                                        {{ ($kata->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="text-secondary small">{{ $kata->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="kei-action-group justify-content-end">
                                        <a href="{{ route('admin.kata.show', $kata->id) }}" class="kei-action-btn text-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('kamus.show', $kata->slug) }}" class="kei-action-btn text-primary" title="Lihat di Web" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.kata.edit', $kata->id) }}" class="kei-action-btn text-warning" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="kei-action-btn text-danger" onclick="deleteKata({{ $kata->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center p-4">
                {{ $katas->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5 p-4">
                <div class="kei-icon-3d kei-icon-blue mx-auto mb-3 opacity-75">
                    <i class="fas fa-book-open"></i>
                </div>
                <h5 class="fw-bold">Tidak Ada Kosakata Ditemukan</h5>
                <p class="text-secondary small mb-3">
                    Belum ada kata yang cocok dengan filter yang dipilih.
                </p>
                <a href="{{ route('admin.kata.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
                    <i class="fas fa-plus me-2"></i>Tambah Kata Baru
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function playAudio(word) {
    if ('speechSynthesis' in window && word) {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(word);
        utterance.lang = 'id-ID';
        utterance.rate = 0.85;
        window.speechSynthesis.speak(utterance);
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function toggleStatus(id) {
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
    .catch(() => alert('Terjadi kesalahan saat mengubah status'));
}

function deleteKata(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kosakata Kei ini?')) {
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
</script>
@endpush
@endsection
