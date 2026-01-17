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
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <a href="{{ route('peminjaman.create') }}" class="btn text-white fw-bold shadow-sm px-4" 
                   style="background-color: #6495ED; border-radius: 50px;">
                    <i class="fas fa-plus-circle me-1"></i> Pinjam Barang
                </a>
                <h4 class="fw-bold text-dark m-0">Riwayat Peminjaman Aset</h4>
            </div>

            <div class="card shadow border-0" 
                 style="border-radius: 20px; overflow: hidden; border: 2px solid #6495ED !important; background-color: rgba(224, 242, 255, 0.9);">
                <div class="card-body p-0">
                    <table class="table mb-0 text-center table-colored">
                        <thead>
                            <tr style="background-color: #6495ED; color: white;">
                                <th class="py-3" style="width: 50px;">No</th>
                                <th class="py-3 text-center px-3">Peminjam</th>
                                <th class="py-3 text-center">Barang</th>
                                <th class="py-3">Jumlah</th>
                                <th class="py-3">Tgl Pinjam</th>
                                <th class="py-3">Tgl Kembali</th>
                                <th class="py-3">Status</th>
                                <th class="py-3" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman as $p)
                            <tr class="align-middle">
                                <td class="fw-bold text-dark">{{ $loop->iteration }}</td>
                                <td class="text-start px-3 fw-bold text-dark">{{ $p->nama_peminjam }}</td>
                                <td class="text-start text-dark fw-bold">{{ $p->barang->nama_barang }}</td>
                                <td><span class="badge bg-white text-danger border border-danger px-3 shadow-sm">- {{ $p->jumlah_pinjam }}</span></td>
                                <td class="text-dark">{{ $p->tanggal_pinjam }}</td>
                                <td class="text-dark">{{ $p->tanggal_kembali ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $p->status == 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success' }} px-3 shadow-sm">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-2">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('peminjaman.cetak_satuan', $p->id) }}" target="_blank" class="btn btn-sm btn-dark shadow-sm" style="border-radius: 8px;" title="Cetak Surat">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-sm btn-warning text-white shadow-sm" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" style="border-radius: 8px;" onclick="return confirm('Hapus data ini?')">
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
    .table-colored { background-color: transparent !important; border-collapse: collapse !important; }
    .table-colored th, .table-colored td { border: 1px solid rgba(0, 0, 0, 0.2) !important; background-color: transparent !important; }
    .table-colored tbody tr { background-color: rgba(255, 255, 255, 0.1) !important; }
    .table-colored tbody tr:nth-child(even) { background-color: rgba(0, 0, 0, 0.03) !important; } 
    .table-colored tbody tr:hover { background-color: rgba(100, 149, 237, 0.2) !important; transition: 0.3s; }
</style>
@endsection