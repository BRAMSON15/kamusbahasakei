@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="kei-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="kei-icon-3d kei-icon-blue">
            <i class="fas fa-cog"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1" style="color: #0c2b54;">Pengaturan Sistem</h4>
            <p class="text-secondary small mb-0">Konfigurasi identitas situs, tampilan kamus, moderasi komentar, dan profil administrator</p>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger kei-alert mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Left: General & Feature Settings -->
    <div class="col-lg-7">
        <div class="kei-card">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-sliders-h text-primary me-2"></i>Pengaturan Umum & Fitur Kamus
                </h6>
            </div>
            <div class="card-body p-4 kei-form">
                <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="site_name" class="form-label fw-semibold">Nama Aplikasi / Kamus</label>
                        <input type="text" class="form-control" id="site_name" name="site_name"
                               value="{{ old('site_name', $settings['site_name'] ?? 'Kamus Bahasa Kei') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="site_tagline" class="form-label fw-semibold">Tagline / Semboyan</label>
                        <input type="text" class="form-control" id="site_tagline" name="site_tagline"
                               value="{{ old('site_tagline', $settings['site_tagline'] ?? 'Bahasa Kei Warisan Budaya Kita') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="site_description" class="form-label fw-semibold">Deskripsi Situs</label>
                        <textarea class="form-control" id="site_description" name="site_description" rows="3">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact_email" class="form-label fw-semibold">Email Kontak</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email"
                                   value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contact_address" class="form-label fw-semibold">Lokasi / Alamat</label>
                            <input type="text" class="form-control" id="contact_address" name="contact_address"
                                   value="{{ old('contact_address', $settings['contact_address'] ?? '') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="footer_text" class="form-label fw-semibold">Teks Footer</label>
                            <input type="text" class="form-control" id="footer_text" name="footer_text"
                                   value="{{ old('footer_text', $settings['footer_text'] ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="items_per_page" class="form-label fw-semibold">Kata Per Halaman</label>
                            <input type="number" class="form-control" id="items_per_page" name="items_per_page"
                                   min="6" max="60" value="{{ old('items_per_page', $settings['items_per_page'] ?? 12) }}" required>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-dark mb-3">Kontrol Fitur</h6>

                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="enable_comments" name="enable_comments" value="1"
                                       {{ ($settings['enable_comments'] ?? '1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="enable_comments">Aktifkan Komentar Publik</label>
                                <small class="d-block text-muted">Izinkan pengunjung mengirim komentar pada halaman detail kata.</small>
                            </div>
                        </div>

                        <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="auto_approve_comments" name="auto_approve_comments" value="1"
                                       {{ ($settings['auto_approve_comments'] ?? '0') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="auto_approve_comments">Setujui Komentar Otomatis</label>
                                <small class="d-block text-muted">Jika nonaktif, komentar baru akan masuk antrean moderasi admin.</small>
                            </div>
                        </div>

                        <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="enable_registration" name="enable_registration" value="1"
                                       {{ ($settings['enable_registration'] ?? '1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="enable_registration">Aktifkan Registrasi Pengguna</label>
                                <small class="d-block text-muted">Izinkan pengguna baru mendaftar akun di website.</small>
                            </div>
                        </div>

                        <div class="p-3 rounded-4" style="background: #fffbeb; border: 1px solid #fde68a;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1"
                                       {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-warning" for="maintenance_mode">Status Mode Pemeliharaan</label>
                                <small class="d-block text-muted">Tandai sistem sedang dalam pemeliharaan terjadwal.</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end pt-2 border-top">
                        <button type="submit" class="btn btn-kei-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right: Admin Account Profile & System Info -->
    <div class="col-lg-5">
        <div class="kei-card mb-4">
            <div class="kei-card-header">
                <h6 class="m-0 fw-bold" style="color: #0c2b54;">
                    <i class="fas fa-user-shield text-primary me-2"></i>Profil Administrator
                </h6>
            </div>
            <div class="card-body p-4 kei-form">
                <form action="{{ route('admin.pengaturan.profile') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="admin_name" class="form-label fw-semibold">Nama Administrator</label>
                        <input type="text" class="form-control" id="admin_name" name="name"
                               value="{{ old('name', $admin->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="admin_email" class="form-label fw-semibold">Email Login</label>
                        <input type="email" class="form-control" id="admin_email" name="email"
                               value="{{ old('email', $admin->email) }}" required>
                    </div>

                    <hr class="my-3">
                    <small class="text-muted d-block mb-3">Kosongkan kolom kata sandi jika tidak ingin mengganti password.</small>

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control" id="current_password" name="current_password">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>

                    <div class="d-flex justify-content-end pt-2 border-top">
                        <button type="submit" class="btn btn-kei-soft rounded-pill px-4">
                            <i class="fas fa-user-check me-2 text-primary"></i>Perbarui Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="kei-card p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-server text-info me-2"></i>Informasi Lingkungan</h6>
            <div class="small text-secondary d-flex flex-column gap-2 p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="d-flex justify-content-between">
                    <span>Versi Laravel</span>
                    <strong class="text-dark">{{ app()->version() }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Versi PHP</span>
                    <strong class="text-dark">{{ PHP_VERSION }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Database Driver</span>
                    <strong class="text-dark">{{ config('database.default') }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Timezone</span>
                    <strong class="text-dark">{{ config('app.timezone') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
