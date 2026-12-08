<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 border-0 rounded-4 shadow-sm" style="transition: all 0.3s ease; border: 1px solid #e2e8f0 !important; background: var(--bs-card-bg, #ffffff);">
        <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
                <!-- Category Badge & Favorite Toggle -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    @if(isset($kata->kategori))
                        <span class="badge rounded-pill px-3 py-1 fw-semibold" 
                              style="background: {{ $kata->kategori->warna ?? '#0284c7' }}15; color: {{ $kata->kategori->warna ?? '#0284c7' }}; border: 1px solid {{ $kata->kategori->warna ?? '#0284c7' }}30;">
                            <i class="{{ $kata->kategori->icon ?? 'fas fa-tag' }} me-1"></i> {{ $kata->kategori->nama }}
                        </span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill px-3 py-1">Umum</span>
                    @endif
                    
                    @auth
                        <form action="{{ route('favorit.toggle', $kata->id ?? 1) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light rounded-circle shadow-none border-0" title="Simpan ke favorit">
                                <i class="fas fa-heart {{ isset($kata->is_favorite) && $kata->is_favorite ? 'text-danger' : 'text-muted' }}"></i>
                            </button>
                        </form>
                    @endauth
                </div>

                <!-- Word & Pronunciation -->
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h4 class="fw-bold mb-1">
                            <a href="{{ route('kamus.show', $kata->slug ?? '#') }}" class="text-decoration-none text-dark hover-primary" style="color: #0f172a !important;">
                                {{ $kata->kata ?? 'Kata' }}
                            </a>
                        </h4>
                        @if(!empty($kata->pelafalan))
                            <small class="text-primary fw-semibold fst-italic">[{{ $kata->pelafalan }}]</small>
                        @endif
                    </div>
                    
                    <!-- Audio Button -->
                    <button type="button" 
                            class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" 
                            style="width: 38px; height: 38px; border: 1px solid #e0f2fe;" 
                            onclick="playKeiPronunciation('{{ $kata->kata ?? '' }}')" 
                            title="Dengarkan pelafalan">
                        <i class="fas fa-volume-up"></i>
                    </button>
                </div>

                <!-- Meaning -->
                <p class="text-secondary small mb-3" style="line-height: 1.6;">
                    {{ Str::limit($kata->arti ?? 'Arti kata belum tersedia.', 100) }}
                </p>

                <!-- Example Usage -->
                @if(!empty($kata->contoh))
                    <div class="p-2 px-3 rounded-3 mb-3" style="background: rgba(2, 132, 199, 0.05); border-left: 3px solid #0284c7;">
                        <small class="text-muted fst-italic d-block">
                            "{{ Str::limit($kata->contoh, 70) }}"
                        </small>
                    </div>
                @endif
            </div>

            <!-- Card Bottom Bar -->
            <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted d-flex align-items-center">
                    <i class="fas fa-eye me-1 text-primary"></i> {{ number_format($kata->views ?? 0) }} views
                </small>

                <a href="{{ route('kamus.show', $kata->slug ?? '#') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold">
                    Detail <i class="fas fa-chevron-right ms-1" style="font-size: 0.75rem;"></i>
                </a>
            </div>
        </div>
    </div>
</div>