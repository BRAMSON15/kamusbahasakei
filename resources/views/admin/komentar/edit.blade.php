@extends('layouts.admin')

@section('title', 'Edit & Moderasi Komentar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0c2b54;">Edit & Moderasi Komentar</h4>
        <p class="text-secondary small mb-0">Ubah status moderasi atau berikan balasan resmi administrator</p>
    </div>
    <a href="{{ route('admin.komentar.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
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

                <form action="{{ route('admin.komentar.update', $komentar->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Pengirim <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama', $komentar->nama) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $komentar->email) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kata_id" class="form-label fw-semibold">Kata Terkait</label>
                            <select class="form-select @error('kata_id') is-invalid @enderror" id="kata_id" name="kata_id">
                                <option value="">Komentar Umum (Tanpa Kata Spesifik)</option>
                                @foreach($katas as $kata)
                                    <option value="{{ $kata->id }}" {{ old('kata_id', $komentar->kata_id) == $kata->id ? 'selected' : '' }}>
                                        {{ $kata->kata }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status Moderasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $komentar->status) == 'pending' ? 'selected' : '' }}>Menunggu Moderasi</option>
                                <option value="approved" {{ old('status', $komentar->status) == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ old('status', $komentar->status) == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label fw-semibold">Isi Komentar <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="4" required>{{ old('isi', $komentar->isi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="balasan_admin" class="form-label fw-semibold">Balasan Administrator</label>
                        <textarea class="form-control @error('balasan_admin') is-invalid @enderror"
                                  id="balasan_admin" name="balasan_admin" rows="3"
                                  placeholder="Tulis balasan atau klarifikasi resmi dari admin...">{{ old('balasan_admin', $komentar->balasan_admin) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.komentar.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm p-4" style="border: 1px solid #e2e8f0 !important;">
            <h6 class="fw-bold text-dark mb-3">Informasi Komentar</h6>
            <div class="small text-secondary d-flex flex-column gap-2">
                <div><strong>Pengirim:</strong> {{ $komentar->nama }}</div>
                <div><strong>Email:</strong> {{ $komentar->email ?: '-' }}</div>
                <div>
                    <strong>Kata:</strong>
                    @if($komentar->kata)
                        <a href="{{ route('admin.kata.show', $komentar->kata->id) }}" class="text-primary text-decoration-none">
                            {{ $komentar->kata->kata }}
                        </a>
                    @else
                        Komentar Umum
                    @endif
                </div>
                <div><strong>Dikirim:</strong> {{ $komentar->created_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
                <div><strong>Diperbarui:</strong> {{ $komentar->updated_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
