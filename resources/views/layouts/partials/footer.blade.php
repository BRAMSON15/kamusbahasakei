<footer class="bg-dark text-white pt-5 pb-4 mt-5" style="background: linear-gradient(180deg, #0f172a 0%, #070d19 100%) !important;">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <svg width="34" height="34" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                        <circle cx="24" cy="14" r="8" fill="#FBBF24" opacity="0.9"/>
                        <path d="M24 17C18 13 10 14 6 17.5V36C10 33 18 32 24 35C30 32 38 33 42 36V17.5C38 14 30 13 24 17Z" fill="#38BDF8"/>
                        <path d="M24 17V35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                        <path d="M6 39.5C11 37.5 15 40.5 20 38.5C25 36.5 29 39.5 34 37.5C38 36 40 37.5 42 38.5" stroke="#FBBF24" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <span class="fs-4 fw-bold text-white">Kamus Bahasa Kei</span>
                </div>
                <p class="text-secondary small mb-3" style="line-height: 1.7;">
                    Platform kamus digital interaktif untuk mendokumentasikan, melestarikan, dan menyebarluaskan kekayaan bahasa serta kearifan budaya Kepulauan Kei bagi generasi penerus.
                </p>
                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                    <div class="fw-semibold text-warning small mb-1">
                        <i class="fas fa-quote-left me-1"></i> Ain ni Ain
                    </div>
                    <small class="text-secondary fst-italic">"Kita bersaudara satu tubuh, saling menjaga dan menghidupkan warisan leluhur Kei."</small>
                </div>
            </div>
            
            <!-- Menu Navigasi -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ route('beranda') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-chevron-right me-1 text-primary" style="font-size: 0.7rem;"></i> Beranda</a></li>
                    <li><a href="{{ route('kamus.index') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-chevron-right me-1 text-primary" style="font-size: 0.7rem;"></i> Kamus</a></li>
                    <li><a href="{{ route('kategori.index') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-chevron-right me-1 text-primary" style="font-size: 0.7rem;"></i> Kategori</a></li>
                    <li><a href="{{ route('beranda') }}#tentang" class="text-secondary text-decoration-none hover-white"><i class="fas fa-chevron-right me-1 text-primary" style="font-size: 0.7rem;"></i> Tentang Kei</a></li>
                    <li><a href="{{ route('beranda') }}#kontak" class="text-secondary text-decoration-none hover-white"><i class="fas fa-chevron-right me-1 text-primary" style="font-size: 0.7rem;"></i> Kontak</a></li>
                </ul>
            </div>
            
            <!-- Kategori Populer -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="text-white fw-bold mb-3">Kategori Unggulan</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ route('kategori.show', 'alam-dan-lingkungan') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-leaf me-2 text-info"></i> Alam & Lingkungan</a></li>
                    <li><a href="{{ route('kategori.show', 'budaya-dan-adat') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-landmark me-2 text-warning"></i> Budaya & Adat Sasi</a></li>
                    <li><a href="{{ route('kategori.show', 'keluarga') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-users me-2 text-danger"></i> Keluarga & Silsilah</a></li>
                    <li><a href="{{ route('kategori.show', 'makanan-dan-minuman') }}" class="text-secondary text-decoration-none hover-white"><i class="fas fa-utensils me-2 text-success"></i> Makanan & Hasil Laut</a></li>
                </ul>
            </div>
            
            <!-- Hubungi & Budaya -->
            <div class="col-lg-3 col-md-6" id="kontak">
                <h6 class="text-white fw-bold mb-3">Hubungi & Kontribusi</h6>
                <p class="text-secondary small mb-3">Ingin menambahkan kosakata Kei atau bekerja sama?</p>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-2 mb-3">
                    <li><i class="fas fa-map-marker-alt me-2 text-warning"></i> Kepulauan Kei, Maluku Tenggara</li>
                    <li><i class="fas fa-envelope me-2 text-warning"></i> info@kamuskei.id</li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <hr class="border-secondary my-4 opacity-25">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
            <p class="mb-2 mb-md-0">&copy; {{ date('Y') }} Kamus Bahasa Kei. Lestarikan Bahasa Kei untuk Generasi Mendatang.</p>
            <div class="d-flex gap-3">
                <a href="#" class="text-secondary text-decoration-none hover-white">Kebijakan Privasi</a>
                <span class="opacity-50">•</span>
                <a href="#" class="text-secondary text-decoration-none hover-white">Syarat Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-white:hover {
        color: #ffffff !important;
        transform: translateX(2px);
        transition: all 0.2s ease;
    }
</style>