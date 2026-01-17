@extends('layouts.main')

@section('content')
<div class="container py-2">
    <div class="card shadow-sm p-3 col-md-6 mx-auto" style="border-radius: 20px; border: 2px solid #6495ED !important;">
        <h5 class="fw-bold mb-2 text-dark">Form Peminjaman Barang</h5>
        
        @if(session('error'))
            <div class="alert alert-danger py-2 mb-2" style="border-radius: 10px;">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('peminjaman.store') }}">
            @csrf
            <div class="mb-2">
                <label class="form-label fw-bold mb-1">Pilih Barang</label>
                <select name="barang_id" class="form-select form-select-sm shadow-sm" required style="border-radius: 10px;">
                    <option value="">-- Pilih Barang Tersedia --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_barang }} (Sisa: {{ $b->stok }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label fw-bold mb-1">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control form-control-sm shadow-sm" placeholder="Nama lengkap..." required style="border-radius: 10px;">
            </div>

            <div class="mb-2">
                <label class="form-label fw-bold mb-1">Jumlah Pinjam</label>
                <input type="number" name="jumlah_pinjam" class="form-control form-control-sm shadow-sm" min="1" required style="border-radius: 10px;">
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control form-control-sm shadow-sm" value="{{ date('Y-m-d') }}" required style="border-radius: 10px;">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold mb-1">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control form-control-sm shadow-sm" style="border-radius: 10px;">
                    <small class="text-muted" style="font-size: 0.75rem;"></small>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #6495ED; border-radius: 12px;">Konfirmasi Pinjam</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-light fw-bold px-4 border shadow-sm" style="border-radius: 12px;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection