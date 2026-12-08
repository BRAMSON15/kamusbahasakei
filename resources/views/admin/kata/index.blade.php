@extends('layouts.admin')

@section('title', 'Manajemen Kosakata Kei')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Daftar Kosakata Bahasa Kei</h4>
        <p class="text-secondary small mb-0">Kelola dan pantau seluruh perbendaharaan kata kamus digital</p>
    </div>
    <a href="{{ route('admin.kata.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="fas fa-plus me-2"></i>Tambah Kata Baru
    </a>
</div>

<!-- Filters Card -->
<div class="card border-0 rounded-4 shadow-sm mb-4" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.kata.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group rounded-pill overflow-hidden shadow-none" style="border: 1px solid #e2e8f0;">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 shadow-none px-2" 
                               placeholder="Cari kata atau arti..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select rounded-pill px-3" style="border: 1px solid #e2e8f0;">
                        <option value="">Semua Kategori</option>
                        @if(isset($kategoris))
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" 
                                        {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select rounded-pill px-3" style="border: 1px solid #e2e8f0;">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                        <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A - Z)</option>
                        <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Populer</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary rounded-pill w-100 fw-semibold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Words Table Card -->
<div class="card border-0 rounded-4 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-header bg-transparent py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Total Kosakata: 
            <span class="text-primary">{{ isset($katas) ? $katas->total() : 0 }}</span>
        </h6>
    </div>
    
    <div class="card-body p-0">
        @if(isset($katas) && $katas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #f8fafc;">
                        <tr class="small text-secondary fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                            <th class="ps-4" width="40">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="form-check-input">
                            </th>
                            <th>Kata (Kei)</th>
                            <th>Kategori</th>
                            <th>Arti</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-4 text-end" width="160">Aksi</th>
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
                                        <button type="button" class="btn btn-sm btn-light rounded-circle text-primary p-0 d-flex align-items-center justify-content-center" 
                                                style="width: 28px; height: 28px;" onclick="playAudio('{{ $kata->kata }}')" title="Dengar suara">
                                            <i class="fas fa-volume-up small"></i>
                                        </button>
                                        <div>
                                            <strong class="text-dark">{{ $kata->kata }}</strong>
                                            @if($kata->pelafalan)
                                                <small class="text-primary d-block fst-italic">[{{ $kata->pelafalan }}]</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($kata->kategori)
                                        <span class="badge rounded-pill px-3 py-1 fw-semibold" 
                                              style="background: {{ $kata->kategori->warna ?? '#0284c7' }}15; color: {{ $kata->kategori->warna ?? '#0284c7' }};">
                                            {{ $kata->kategori->nama }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-secondary rounded-pill">Umum</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ Str::limit($kata->arti, 45) }}</td>
                                <td>
                                    <span class="badge bg-light text-secondary rounded-pill px-2">
                                        <i class="fas fa-eye me-1 text-primary"></i> {{ number_format($kata->views ?? 0) }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" 
                                            onclick="toggleStatus({{ $kata->id }})"
                                            class="badge border-0 rounded-pill {{ ($kata->is_active ?? true) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1 fw-semibold"
                                            title="Klik untuk ubah status" style="cursor: pointer;">
                                        {{ ($kata->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="text-secondary small">{{ $kata->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden" role="group">
                                        <a href="{{ route('admin.kata.show', $kata->id) }}" 
                                           class="btn btn-sm btn-light text-info px-2" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('kamus.show', $kata->slug) }}" 
                                           class="btn btn-sm btn-light text-primary px-2" title="Lihat di Web" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.kata.edit', $kata->id) }}" 
                                           class="btn btn-sm btn-light text-warning px-2" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light text-danger px-2" 
                                                onclick="deleteKata({{ $kata->id }})" title="Hapus">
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
                <i class="fas fa-book-open fa-3x text-muted opacity-50 mb-3"></i>
                <h5 class="fw-bold">Tidak Ada Kosakata Ditemukan</h5>
                <p class="text-secondary small mb-3">
                    Belum ada kata yang cocok dengan filter yang dipilih.
                </p>
                <a href="{{ route('admin.kata.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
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