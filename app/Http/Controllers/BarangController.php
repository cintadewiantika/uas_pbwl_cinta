<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori')->get();

        foreach ($barang as $b) {
            $b->keluar = Peminjaman::where('barang_id', $b->id)
                                    ->where('status', 'Dipinjam')
                                    ->sum('jumlah_pinjam');
            $b->sisa_stok = $b->stok_awal - $b->keluar;
        }

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
            'kategori_id' => 'required',
        ]);

        $data = $request->all();
        $data['stok_awal'] = $request->stok; 
        $data['stok'] = $request->stok; 

        Barang::create($data);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_barang' => 'required', 'stok' => 'required|numeric', 'kategori_id' => 'required']);
        $barang = Barang::findOrFail($id);
        $data = $request->all();
        $data['stok_awal'] = $request->stok;
        $data['stok'] = $request->stok;
        $barang->update($data);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}