@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Edit Pengguna: {{ $pengguna->name }}</h4>
        <p class="text-secondary small mb-0">Perbarui informasi akun dan hak akses pengguna</p>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.pengguna.update', $pengguna->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $pengguna->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $pengguna->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="role" class="form-label fw-semibold">Peran <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="user" {{ old('role', $pengguna->role) != 'admin' ? 'selected' : '' }}>Pengguna Biasa</option>
                                <option value="admin" {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-dark mb-3">Ubah Kata Sandi (Opsional)</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="fas fa-save me-2"></i>Update Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm p-4 text-center" style="border: 1px solid #e2e8f0 !important;">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mx-auto mb-3"
                 style="width: 64px; height: 64px; font-size: 1.5rem; background: {{ $pengguna->isAdmin() ? '#8b5cf6' : '#0284c7' }};">
                {{ strtoupper(substr($pengguna->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $pengguna->name }}</h5>
            <p class="text-muted small mb-3">{{ $pengguna->email }}</p>
            <div class="d-flex justify-content-center gap-2 mb-3">
                <span class="badge rounded-pill {{ $pengguna->isAdmin() ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} px-3 py-1">
                    {{ $pengguna->isAdmin() ? 'Administrator' : 'Pengguna' }}
                </span>
                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1">
                    <i class="fas fa-heart me-1"></i> {{ $pengguna->favorits_count ?? 0 }} Favorit
                </span>
            </div>
            <div class="border-top pt-3 small text-muted">
                <div>Bergabung: {{ $pengguna->created_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
                <div>Diperbarui: {{ $pengguna->updated_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
