@extends('layouts.app')

@section('title', ($kategori->nama ?? 'Kategori') . ' - Kamus Bahasa Kei')

@section('content')
<div class="container py-5">
    <!-- Category Header Card -->
    <div class="card border-0 rounded-4 shadow-sm mb-5 p-4 p-md-5 text-center" 
         style="background: linear-gradient(135deg, #ffffff 0%, {{ $kategori->warna ?? '#0284c7' }}10 100%); border: 1px solid {{ $kategori->warna ?? '#0284c7' }}30 !important;">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3 shadow-sm" 
             style="width: 80px; height: 80px; background: {{ $kategori->warna ?? '#0284c7' }}20; color: {{ $kategori->warna ?? '#0284c7' }}; font-size: 2.2rem;">
            <i class="{{ $kategori->icon ?? 'fas fa-folder' }}"></i>
        </div>
        
        <h1 class="fw-extrabold display-6 mb-2" style="color: #0c2b54;">{{ $kategori->nama }}</h1>
        
        @if(isset($kategori->deskripsi))
            <p class="text-secondary lead fs-6 mx-auto mb-3" style="max-width: 600px;">
                {{ $kategori->deskripsi }}
            </p>
        @endif
        
        <div class="d-flex justify-content-center gap-2 mt-1">
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: {{ $kategori->warna ?? '#0284c7' }}20; color: {{ $kategori->warna ?? '#0284c7' }};">
                <i class="fas fa-book me-1"></i> {{ isset($katas) ? $katas->total() : 0 }} Kosakata Tersedia
            </span>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                <i class="fas fa-arrow-left me-1"></i> Semua Kategori
            </a>
        </div>
    </div>
    
    <!-- Search within Category & Sort -->
    <div class="row mb-4 align-items-center justify-content-between g-3">
        <div class="col-md-6">
            <form action="{{ route('kategori.show', $kategori->slug) }}" method="GET">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border: 1px solid #e2e8f0;">
                    <span class="input-group-text bg-white border-0 ps-3">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-0 shadow-none px-2" 
                           placeholder="Cari kata dalam kategori {{ $kategori->nama }}..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary rounded-pill px-4" type="submit">
                        Cari
                    </button>
                </div>
            </form>
        </div>
        
        @if(isset($katas) && $katas->count() > 0)
            <div class="col-md-4 text-md-end">
                <select class="form-select rounded-pill px-3 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;" onchange="updateSort(this.value)">
                    <option value="abjad" {{ request('sort') == 'abjad' ? 'selected' : '' }}>Urutkan Abjad (A - Z)</option>
                    <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                    <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Populer</option>
                </select>
            </div>
        @endif
    </div>
    
    <!-- Words List -->
    <div class="row">
        @if(isset($katas) && $katas->count() > 0)
            @foreach($katas as $kata)
                @include('kamus.partials.card', ['kata' => $kata])
            @endforeach
            
            <!-- Pagination -->
            <div class="col-12">
                <div class="d-flex justify-content-center mt-4">
                    {{ $katas->appends(request()->query())->links() }}
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm text-center py-5 p-4 my-3">
                    <div class="mb-3">
                        <i class="fas fa-search fa-3x text-primary opacity-50"></i>
                    </div>
                    <h4 class="fw-bold">Tidak ada kata ditemukan</h4>
                    @if(request('search'))
                        <p class="text-secondary mb-3">Tidak ada kata yang cocok dengan "{{ request('search') }}" dalam kategori ini</p>
                        <div>
                            <a href="{{ route('kategori.show', $kategori->slug) }}" class="btn btn-primary rounded-pill px-4 py-2">
                                Tampilkan Semua Kata Kategori Ini
                            </a>
                        </div>
                    @else
                        <p class="text-secondary mb-0">Belum ada kosakata yang tercatat dalam kategori ini.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function updateSort(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    window.location.href = url.toString();
}
</script>
@endpush
@endsection