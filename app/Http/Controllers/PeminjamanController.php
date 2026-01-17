<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('barang')->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create() {
        $barang = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barang'));
    }

    public function store(Request $request) {
        $request->validate([
            'barang_id' => 'required',
            'nama_peminjam' => 'required',
            'jumlah_pinjam' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        
        if ($barang->stok < $request->jumlah_pinjam) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $status = $request->tanggal_kembali ? 'Di kembalikan' : 'Dipinjam';
        if ($status == 'Dipinjam') {
            $barang->stok -= $request->jumlah_pinjam;
            $barang->keluar += $request->jumlah_pinjam;
            $barang->save();
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $status
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman disimpan!');
    }

    public function edit($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barang'));
    }

    public function update(Request $request, $id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::findOrFail($peminjaman->barang_id);

        if ($peminjaman->status == 'Dipinjam' && $request->status == 'Di kembalikan') {
            $barang->stok += $peminjaman->jumlah_pinjam; 
            $barang->keluar -= $peminjaman->jumlah_pinjam; 
            $barang->save();
        } 
        elseif ($peminjaman->status == 'Di kembalikan' && $request->status == 'Dipinjam') {
            $barang->stok -= $peminjaman->jumlah_pinjam;
            $barang->keluar += $peminjaman->jumlah_pinjam;
            $barang->save();
        }

        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')->with('success', 'Data diperbarui!');
    }

    public function destroy($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::find($peminjaman->barang_id);

        if ($barang && $peminjaman->status == 'Dipinjam') {
            $barang->stok += $peminjaman->jumlah_pinjam;
            $barang->keluar -= $peminjaman->jumlah_pinjam;
            $barang->save();
        }

        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data dihapus!');
    }

    public function cetak_satuan($id) {
        $peminjaman = Peminjaman::with('barang')->where('id', $id)->get();
        return view('peminjaman.cetak', compact('peminjaman'));
    }
}