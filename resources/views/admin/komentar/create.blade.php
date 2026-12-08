@extends('layouts.admin')

@section('title', 'Tambah Komentar')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-amber">
            <i class="fas fa-comment-medical"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Tambah Komentar / Masukan</h4>
            <p class="text-secondary small mb-0">Tambahkan komentar atau catatan untuk kosakata kamus</p>
        </div>
    </div>
    <a href="{{ route('admin.komentar.index') }}" class="btn btn-kei-soft rounded-pill px-4 py-2">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-pen text-primary me-2"></i>Form Komentar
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

                <form action="{{ route('admin.komentar.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Pengirim <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email (Opsional)</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kata_id" class="form-label fw-semibold">Kata Terkait</label>
                            <select class="form-select @error('kata_id') is-invalid @enderror" id="kata_id" name="kata_id">
                                <option value="">Komentar Umum (Tanpa Kata Spesifik)</option>
                                @foreach($katas as $kata)
                                    <option value="{{ $kata->id }}" {{ old('kata_id') == $kata->id ? 'selected' : '' }}>
                                        {{ $kata->kata }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status Moderasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="approved" {{ old('status', 'approved') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label fw-semibold">Isi Komentar <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="4" required>{{ old('isi') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="balasan_admin" class="form-label fw-semibold">Balasan Administrator (Opsional)</label>
                        <textarea class="form-control @error('balasan_admin') is-invalid @enderror" id="balasan_admin" name="balasan_admin" rows="3">{{ old('balasan_admin') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <a href="{{ route('admin.komentar.index') }}" class="btn btn-kei-soft rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-kei-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>Simpan Komentar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
