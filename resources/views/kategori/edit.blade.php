@extends('layouts.main')

@section('content')
<div class="card shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="mb-3">Edit Kategori</h5>

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" 
                       name="nama_kategori" 
                       class="form-control" 
                       value="{{ $kategori->nama_kategori }}" 
                       required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection