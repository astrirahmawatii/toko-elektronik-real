<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detail_Transaksi;
use App\Models\Transaksi;
use App\Models\Barang;



class Detail_TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_transaksi = detail_transaksi::all();
         return view('home.detail_transaksi.index', compact('detail_transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksi = Transaksi::all();
        $barang = Barang::all();
         return view('home.detail_transaksi.create',compact('transaksi','barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'id_transaksi' => 'required|max:45',
        'id_barang' => 'required',
        'jumlah' => 'required|numeric|min:1',
    ]);

    // ambil data barang berdasarkan id_barang
    $barang = Barang::findOrFail($request->id_barang);
    $harga = $barang->harga;
    $total_harga = $harga * $request->jumlah;

    Detail_Transaksi::create([
        'id_transaksi' => $request->id_transaksi,
        'id_barang' => $request->id_barang,
        'harga' =>$request-> harga,
        'jumlah' => $request->jumlah,
        'total_harga' => $total_harga,
    ]);

    return redirect()->route('detail_transaksi.index')
        ->with('success', 'Detail transaksi berhasil disimpan!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detail_transaksi= Detail_Dransaksi::find($id);
        return view('home.detail_transaksi.edit', compact('detail_transaksi'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // validasi data terlebih dahulu
    $request->validate([

        'id_barang'=>'required',
        'total_harga'=>'required',
        'jumlah'=>'required'
    ]);

    $detail_transaksi->update([

            'id_barang' => $request->id_barang,
            'total_harga' => $request->total_harga,
            'jumlah' => $request->jumlah,  ]);

    return redirect()->route('detail_transaksi.index')->with('success', 'detail_transaksi berhasil diupdate');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail_transaksi = Detail_Dransaksi::find($id);
        $detail_transaksi ->delete();
 return redirect() ->route('detail_transaksi.index')->with('berhasil',  'Data berhasil di hapus!');


    }
}
