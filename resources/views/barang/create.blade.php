@extends('layouts.main')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-4 col-md-6 mx-auto" style="border-radius: 20px; border: 2px solid #6495ED !important;">
        <h5 class="fw-bold mb-4 text-dark">Tambah Aset Barang</h5>
        
        <form method="POST" action="{{ route('barang.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control shadow-sm" placeholder="Masukkan nama barang..." required style="border-radius: 10px;">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Jumlah Stok</label>
                <input type="number" name="stok" class="form-control shadow-sm" placeholder="Masukkan angka stok..." required style="border-radius: 10px;">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <select name="kategori_id" class="form-select shadow-sm" required style="border-radius: 10px;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #6495ED; border-radius: 12px;">
                    Simpan Data
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-light fw-bold px-4 border shadow-sm" style="border-radius: 12px;">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection