@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-purple">
            <i class="fas fa-user-friends"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Manajemen Pengguna</h4>
            <p class="text-secondary small mb-0">Kelola akun administrator dan pengguna terdaftar Kamus Bahasa Kei</p>
        </div>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
        <i class="fas fa-user-plus me-2"></i>Tambah Pengguna
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-blue">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['total']) }}</h3>
                    <small class="text-secondary fw-semibold">Total Pengguna</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-purple">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['admin']) }}</h3>
                    <small class="text-secondary fw-semibold">Administrator</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kei-stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="kei-icon-3d kei-icon-green">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #0c2b54;">{{ number_format($stats['user']) }}</h3>
                    <small class="text-secondary fw-semibold">Pengguna Biasa</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="kei-card mb-4 kei-filter-bar">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('admin.pengguna.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #cbd5e1;">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="Cari nama atau email..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Pengguna</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama (A - Z)</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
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

<!-- Users Table Card -->
<div class="kei-card">
    <div class="kei-card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #0c2b54;">
            Daftar Pengguna: <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 ms-1">{{ $penggunas->total() }}</span>
        </h6>
    </div>

    <div class="card-body p-0">
        @if($penggunas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover kei-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Pengguna</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Favorit</th>
                            <th>Bergabung</th>
                            <th class="pe-4 text-end" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penggunas as $pengguna)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="kei-icon-3d {{ $pengguna->isAdmin() ? 'kei-icon-purple' : 'kei-icon-blue' }}" style="width: 40px; height: 40px; border-radius: 12px; font-size: 0.95rem;">
                                            {{ strtoupper(substr($pengguna->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.pengguna.show', $pengguna->id) }}" class="text-decoration-none">
                                                <strong class="text-dark">{{ $pengguna->name }}</strong>
                                            </a>
                                            @if($pengguna->id === Auth::id())
                                                <span class="badge bg-info-subtle text-info rounded-pill ms-1" style="font-size: 0.7rem;">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary small">{{ $pengguna->email }}</td>
                                <td>
                                    @if($pengguna->isAdmin())
                                        <span class="badge rounded-pill px-3 py-1 fw-semibold shadow-sm" style="background: #ede9fe; color: #7c3aed;">
                                            <i class="fas fa-user-shield me-1"></i> Admin
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 fw-semibold shadow-sm">
                                            <i class="fas fa-user me-1"></i> Pengguna
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1">
                                        <i class="fas fa-heart text-danger me-1"></i> {{ $pengguna->favorits_count }}
                                    </span>
                                </td>
                                <td class="text-secondary small">{{ $pengguna->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="pe-4 text-end">
                                    <div class="kei-action-group justify-content-end">
                                        <a href="{{ route('admin.pengguna.show', $pengguna->id) }}" class="kei-action-btn text-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="kei-action-btn text-warning" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @if($pengguna->id !== Auth::id())
                                            <button type="button" class="kei-action-btn text-danger" onclick="deletePengguna({{ $pengguna->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-4">
                {{ $penggunas->links() }}
            </div>
        @else
            <div class="text-center py-5 p-4">
                <div class="kei-icon-3d kei-icon-purple mx-auto mb-3 opacity-75">
                    <i class="fas fa-user-friends"></i>
                </div>
                <h5 class="fw-bold">Tidak Ada Pengguna Ditemukan</h5>
                <p class="text-secondary small mb-3">Belum ada pengguna yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('admin.pengguna.create') }}" class="btn btn-kei-primary rounded-pill px-4 py-2">
                    <i class="fas fa-user-plus me-2"></i>Tambah Pengguna
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function deletePengguna(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/pengguna/${id}`;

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
