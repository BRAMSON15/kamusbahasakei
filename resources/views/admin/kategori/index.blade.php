@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-green">
            <i class="fas fa-th-large"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Daftar Kategori Bahasa Kei</h4>
            <p class="text-secondary small mb-0">Kelola kelompok ranah tematik kosakata dan warna pengenal</p>
        </div>
    </div>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
        <i class="fas fa-plus me-2"></i>Tambah Kategori Baru
    </a>
</div>

<!-- Filters Card -->
<div class="kei-card mb-4 kei-filter-bar">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.kategori.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-7">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #cbd5e1;">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="Cari kategori..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Abjad (A - Z)</option>
                        <option value="jumlah_kata" {{ request('sort') == 'jumlah_kata' ? 'selected' : '' }}>Jumlah Kosakata</option>
                        <option value="urutan" {{ request('sort') == 'urutan' ? 'selected' : '' }}>Urutan Tampil</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-kei-primary rounded-3 w-100 py-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Categories Table Card -->
<div class="kei-card">
    <div class="kei-card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Total Kategori:
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 ms-1">{{ isset($kategoris) ? $kategoris->total() : 0 }}</span>
        </h6>
    </div>
    
    <div class="card-body p-0">
        @if(isset($kategoris) && $kategoris->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover kei-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="40">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="form-check-input">
                            </th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Kata</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-4 text-end" width="175">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategoris as $kategori)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" name="selected_ids[]" value="{{ $kategori->id }}" class="row-checkbox form-check-input">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" 
                                             style="width: 42px; height: 42px; background: linear-gradient(135deg, {{ $kategori->warna ?? '#0284c7' }}28, {{ $kategori->warna ?? '#0284c7' }}12); color: {{ $kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kategori->warna ?? '#0284c7' }}35;">
                                            <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.kategori.show', $kategori->id) }}" class="text-decoration-none">
                                                <strong class="text-dark">{{ $kategori->nama }}</strong>
                                            </a>
                                            <small class="text-muted d-block" style="font-size: 0.75rem;">{{ $kategori->slug }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary small">{{ Str::limit($kategori->deskripsi ?? 'Tidak ada deskripsi', 50) }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background: {{ $kategori->warna ?? '#0284c7' }}18; color: {{ $kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kategori->warna ?? '#0284c7' }}30;">
                                        <i class="fas fa-book me-1"></i> {{ $kategori->katas_count ?? $kategori->katas()->count() }} kata
                                    </span>
                                </td>
                                <td>
                                    @if($kategori->is_active ?? true)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold shadow-sm">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold shadow-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $kategori->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="kei-action-group justify-content-end">
                                        <a href="{{ route('admin.kategori.show', $kategori->id) }}" class="kei-action-btn text-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('kategori.show', $kategori->slug) }}" class="kei-action-btn text-primary" title="Lihat di Web" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="kei-action-btn text-warning" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="kei-action-btn text-danger" onclick="deleteKategori({{ $kategori->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center p-4">
                {{ $kategoris->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5 p-4">
                <div class="kei-icon-3d kei-icon-green mx-auto mb-3 opacity-75">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h5 class="fw-bold">Tidak Ada Kategori Ditemukan</h5>
                <p class="text-secondary small mb-3">Belum ada kategori yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
                    <i class="fas fa-plus me-2"></i>Tambah Kategori Baru
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function deleteKategori(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/kategori/${id}`;
        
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
