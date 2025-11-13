<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('home.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:4096',
            'nama_barang' => 'required|max:45',
            'merek' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ]);

        if (!empty($request->gambar)) {
            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = 'nopoto.jpg';
        }

        Barang::create([
            'gambar' => $fileName,
            'nama_barang' => $request->nama_barang,
            'merek' => $request->merek,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil disimpan!');
    }

    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required|max:45',
            'merek' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ]);

        $barang = Barang::findOrFail($id);

        if (!empty($request->gambar)) {
            if ($barang->gambar && $barang->gambar != 'nopoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
                unlink(public_path('image/' . $barang->gambar));
            }
            $fileName = 'gambar_' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = $barang->gambar;
        }

        $barang->update([
            'gambar' => $fileName,
            'nama_barang' => $request->nama_barang,
            'merek' => $request->merek,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar && $barang->gambar != 'nopoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
            unlink(public_path('image/' . $barang->gambar));
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
