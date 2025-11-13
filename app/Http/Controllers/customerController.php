<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\customer;


class customerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = customer::all();
         return view('home.customer.index', compact('customer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('home.customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request -> validate (
            [
                'nama_customer'=>'required|max:45',
                'alamat'=>'required',
                'no_telp'=>'required'
            ]
            );

            customer::create([
            'nama_customer' => $request->nama_customer,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            ]);

        return redirect()->route('customer.index')->with('success', 'customer berhasil di simpan');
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
        $customer= customer::find($id);
        return view('home.customer.edit', compact('customer'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // validasi data terlebih dahulu
    $request->validate([
        'nama_customer' => 'required|max:45',
        'alamat' => 'required',
        'no_telp' => 'required'
    ]);

$customer = Customer::find($id);

    $customer->update([
        'nama_customer' => $request->nama_customer,
        'alamat' => $request->alamat,
        'no_telp' => $request->no_telp
    ]);

    return redirect()->route('customer.index')->with('success', 'customer berhasil diupdate');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = customer::find($id);
        $customer ->delete();
 return redirect() ->route('customer.index')->with('berhasil',  'Data berhasil di hapus!');


    }
}
