@extends('layouts.main')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-4 col-md-6 mx-auto" style="border-radius: 20px; border: 2px solid #6495ED !important;">
        <h5 class="fw-bold mb-4">Edit Status Peminjaman</h5>
        <form method="POST" action="{{ route('peminjaman.update', $peminjaman->id) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control" value="{{ $peminjaman->nama_peminjam }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Status</label>
                <<select name="status" class="form-select">
    <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
    <option value="Di kembalikan" {{ $peminjaman->status == 'Di kembalikan' ? 'selected' : '' }}>Di kembalikan</option>
</select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" value="{{ $peminjaman->tanggal_kembali }}">
            </div>
            <button type="submit" class="btn text-white fw-bold px-4" style="background-color: #6495ED; border-radius: 12px;">Simpan Perubahan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-light border px-4" style="border-radius: 12px;">Batal</a>
        </form>
    </div>
</div>
@endsection