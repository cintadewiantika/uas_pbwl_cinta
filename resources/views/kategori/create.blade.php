@extends('layouts.main')

@section('content')
<div class="card shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="mb-3">Tambah Kategori</h5>

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" 
                       name="nama_kategori" 
                       class="form-control" 
                       placeholder="Contoh: Elektronik" 
                       required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection