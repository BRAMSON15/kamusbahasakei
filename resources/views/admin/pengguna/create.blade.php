@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-purple">
            <i class="fas fa-user-plus"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Tambah Pengguna Baru</h4>
            <p class="text-secondary small mb-0">Buat akun administrator atau pengguna baru</p>
        </div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-kei-soft rounded-pill px-4 py-2">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-id-card text-primary me-2"></i>Data Akun Pengguna
                </h6>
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

                <form action="{{ route('admin.pengguna.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="role" class="form-label fw-semibold">Peran <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="user" {{ old('role', 'user') == 'user' ? 'selected' : '' }}>Pengguna Biasa</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" required placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi">
                        </div>
                    </div>

                    <div class="p-3 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="is_verified" name="is_verified" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_verified">Tandai email terverifikasi</label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-kei-soft rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-kei-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
