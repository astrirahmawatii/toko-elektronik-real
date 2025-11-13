<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Detail_Transaksi;
use App\Models\Barang;
use App\Models\User;
use App\Models\Customer;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['customer', 'user'])->latest()->get();
        return view('home.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $barang = Barang::all();
        $user = User::all();
        $customer = Customer::all();
        return view('home.transaksi.create', compact('barang', 'user', 'customer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_customer' => 'required',
            'id_user' => 'required',
            'id_barang' => 'required',
            'id_barang.*' => 'required',
            'jumlah' => 'required',
            'jumlah.*' => 'integer',
            'diskon' => 'nullable|numeric|min:0|max:100',
        ]);

        $total = 0;

        // hitung total harga semua barang
        foreach ($request->id_barang as $index => $id_barang) {
            $barang = Barang::findOrFail($id_barang);
            $jumlah = $request->jumlah[$index];

            if ($barang->stok < $jumlah) {
                return back()->with('error', "Stok {$barang->nama_barang} tidak mencukupi!");
            }

            $subtotal = $barang->harga * $jumlah;
            $total += $subtotal;
        }

        // hitung total setelah diskon
        $diskon = $request->diskon ?? 0;
        $totalSetelahDiskon = $total - ($total * $diskon / 100);

        // buat transaksi
        $transaksi = Transaksi::create([
            'id_customer' => $request->id_customer,
            'id_user' => $request->id_user,
            'tgl_transaksi' => now(),
            'total_harga' => $totalSetelahDiskon,
            'diskon' => $diskon,
            'uang_bayar' => $request->uang_bayar ?? 0,
            'uang_kembalian' => max(($request->uang_bayar ?? 0) - $totalSetelahDiskon, 0),
            'status_pembayaran' => (($request->uang_bayar ?? 0) >= $totalSetelahDiskon) ? 'Lunas' : 'Belum Lunas',
        ]);

        // simpan detail transaksi
        foreach ($request->id_barang as $index => $id_barang) {
            $barang = Barang::find($id_barang);
            $jumlah = $request->jumlah[$index];
            $subtotal = $barang->harga * $jumlah;

            Detail_Transaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_barang' => $barang->id,
                'harga' => $barang->harga,
                'jumlah' => $jumlah,
                'total_harga' => $subtotal,
            ]);

            $barang->decrement('stok', $jumlah);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with(['customer', 'user', 'detailTransaksi.barang'])->findOrFail($id);
        $barang = Barang::all();
        return view('home.transaksi.detail', compact('transaksi', 'barang'));
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with(['customer', 'user', 'detailTransaksi.barang'])->findOrFail($id);
        return view('home.transaksi.cetak', compact('transaksi'));
    }


    public function destroy(string $id)
    {
        $transaksi = transaksi::find($id);
        $transaksi ->delete();
 return redirect() ->route('transaksi.index')->with('berhasil',  'Data berhasil di hapus!');


    }

public function show($id)
{
    $transaksi = Transaksi::with(['customer', 'user', 'detailTransaksi.barang'])->findOrFail($id);

    // Cek apakah transaksi belum lunas
    if (($transaksi->uang_bayar ?? 0) < ($transaksi->total_harga ?? 0)) {
        // Arahkan kembali ke form edit untuk dilunasi
        return redirect()
            ->route('transaksi.edit', $id)
            ->with('error', 'Transaksi belum lunas! Silakan lunasi terlebih dahulu.');
    }

    return view('transaksi.show', compact('transaksi'));
}
}
