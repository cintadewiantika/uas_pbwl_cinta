@extends('layouts.main')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 70px);"> 
    <div class="row justify-content-center w-100">
        <div class="col-lg-11">
            
            <div class="p-4 p-md-5 rounded-5 shadow-lg text-white position-relative overflow-hidden mb-4" 
                 style="background: linear-gradient(135deg, #4682B4 0%, #2c5270 100%); border: 2px solid rgba(255,255,255,0.2);">
                <div class="position-absolute top-0 end-0 p-3 opacity-25 d-none d-md-block">
                    <i class="fas fa-boxes-stacked fa-5x"></i>
                </div>
                
                <div class="position-relative text-center text-lg-start">
                    <h2 class="fw-bold mb-1">Halo, Rekan Inventaris! 👋</h2>
                    <h5 class="fw-light mb-3 opacity-90">Senang melihat Anda kembali di SIMBARA.</h5>
                    <hr class="w-25 border-white border-2 mb-3 opacity-50 d-none d-lg-block">
                    <p class="mb-0 fs-6 fw-light shadow-text" style="max-width: 800px;">
                        Mari wujudkan manajemen aset Desa Mangkai Baru yang lebih transparan dan akuntabel. 
                        Pantau stok dan pastikan setiap barang tercatat dengan sempurna hari ini.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center g-4">
                {{-- CARD 1: PUSAT BARANG --}}
                <div class="col-md-4 col-lg-4">
                    <div class="card border-0 shadow-lg rounded-5 hover-card h-100" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-block p-3 rounded-circle mb-3 shadow-sm" style="background-color: rgba(70, 130, 180, 0.1);">
                                <i class="fas fa-box-open fa-xl text-steel-blue"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Pusat Barang</h5>
                            <p class="text-muted small mb-3">Akses cepat untuk memantau sirkulasi stok secara mendalam.</p>
                            <a href="{{ route('barang.index') }}" class="btn btn-steel w-100 rounded-pill fw-bold py-2 shadow-sm transition-all">
                                Eksplorasi Barang <i class="fas fa-chevron-right ms-2 small"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: KELOLA KATEGORI --}}
                <div class="col-md-4 col-lg-4">
                    <div class="card border-0 shadow-lg rounded-5 hover-card h-100" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-block p-3 rounded-circle mb-3 shadow-sm" style="background-color: rgba(108, 117, 125, 0.1);">
                                <i class="fas fa-folder-tree fa-xl text-secondary"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Kelola Kategori</h5>
                            <p class="text-muted small mb-3">Atur klasifikasi barang agar pendataan jadi lebih sistematis.</p>
                            <a href="{{ route('kategori.index') }}" class="btn btn-outline-steel w-100 rounded-pill fw-bold py-2 border-2 transition-all">
                                Lihat Kategori <i class="fas fa-tags ms-2 small"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- CARD 3: RIWAYAT PEMINJAMAN (WARNA BARU #FAA602) --}}
                <div class="col-md-4 col-lg-4">
                    <div class="card border-0 shadow-lg rounded-5 hover-card h-100" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-block p-3 rounded-circle mb-3 shadow-sm" style="background-color: rgba(250, 166, 2, 0.1);">
                                <i class="fas fa-hand-holding-heart fa-xl" style="color: #faa602;"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Peminjaman</h5>
                            <p class="text-muted small mb-3">Pantau keluar masuknya aset yang sedang dipinjam warga.</p>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-golden-orange text-white w-100 rounded-pill fw-bold py-2 shadow-sm transition-all">
                                Cek Peminjaman <i class="fas fa-history ms-2 small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    :root { 
        --steel-blue: #4682B4; 
        --golden-orange: #fda60f;
    }
    .text-steel-blue { color: var(--steel-blue); }
    
    .btn-steel { background-color: var(--steel-blue); color: white; border: none; }
    .btn-steel:hover { background-color: #36648b; color: white; transform: scale(1.03); }
    

    .btn-golden-orange { background-color: var(--golden-orange); color: white; border: none; }
    .btn-golden-orange:hover { background-color: #d48d02; color: white; transform: scale(1.03); }

    .btn-outline-steel { border-color: var(--steel-blue); color: var(--steel-blue); }
    .btn-outline-steel:hover { background-color: var(--steel-blue); color: white; transform: scale(1.03); }
    
    .hover-card { transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05) !important; }
    .hover-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
    
    body { overflow-y: auto; }
</style>
@endsection