<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\User; // ganti Kasir jadi User
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah data di setiap tabel
        $jumlahBarang = Barang::count();
        $jumlahCustomer = Customer::count();
        $jumlahKasir = User::count(); // ganti Kasir jadi User
        $jumlahTransaksi = Transaksi::count();

        // Ambil 10 transaksi terbaru
        $riwayatTransaksi = Transaksi::with(['customer', 'user']) // ganti 'kasir' jadi 'user'
                            ->orderBy('tgl_transaksi', 'desc')
                            ->take(10)
                            ->get();

        // Kirim data ke view
        return view('dashboard', compact(
            'jumlahBarang',
            'jumlahCustomer',
            'jumlahKasir',
            'jumlahTransaksi',
            'riwayatTransaksi'
        ));
    }
}
