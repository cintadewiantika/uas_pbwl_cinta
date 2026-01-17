@extends('layouts.main')

@section('content')
<div class="container py-3">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="mb-3 text-start">
                <a href="{{ route('barang.create') }}" class="btn text-white fw-bold shadow-sm px-4" 
                   style="background-color: #6495ED; border-radius: 50px;">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Aset
                </a>
            </div>

            <div class="card shadow border-0" 
                 style="border-radius: 20px; overflow: hidden; border: 2px solid #6495ED !important; background-color: rgba(224, 242, 255, 0.9);">
                <div class="card-body p-0">
                    <table class="table mb-0 table-colored text-center">
                        <thead>
                            <tr style="background-color: #6495ED; color: white;">
                                <th class="py-3" style="width: 60px;">No</th>
                                <th class="py-3 text-center px-4">Nama Aset Desa</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3">Stok Awal</th>
                                <th class="py-3">Stok Keluar</th>
                                <th class="py-3">Sisa Stok</th>
                                <th class="py-3" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barang as $b)
                            <tr class="align-middle">
                                <td class="fw-bold text-dark">{{ $loop->iteration }}</td>
                                <td class="text-start px-4 fw-bold text-dark">{{ $b->nama_barang }}</td>
                                <td>
                                    <span class="badge bg-white text-primary border border-primary px-3 shadow-sm">
                                        {{ $b->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-primary fw-bold">{{ $b->stok_awal }}</td>
                                <td class="text-danger fw-bold">
                                    {{ $b->keluar ?? 0 }}
                                </td>
                                <td>
                                    <span class="badge {{ $b->stok <= 5 ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2 shadow-sm">
                                        {{ $b->stok }}
                                    </span>
                                </td>
                                <td class="px-2">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm text-white px-2 shadow-sm" style="border-radius: 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm text-white px-2 shadow-sm" style="border-radius: 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-colored { 
        background-color: transparent !important; 
        border-collapse: collapse !important; 
    }
    .table-colored th, .table-colored td { 
        border: 1px solid rgba(0, 0, 0, 0.2) !important; 
        background-color: transparent !important; 
    }
    .table-colored tbody tr { 
        background-color: rgba(255, 255, 255, 0.1) !important; 
    }
    .table-colored tbody tr:nth-child(even) { 
        background-color: rgba(0, 0, 0, 0.03) !important; 
    } 
    .table-colored tbody tr:hover { 
        background-color: rgba(100, 149, 237, 0.2) !important; 
        transition: 0.3s; 
    }
</style>
@endsection