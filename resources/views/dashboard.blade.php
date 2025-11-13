@extends('layout.index')

@section('content')

<div class="card-group">
    <!-- Barang -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex no-block align-items-center">
                <div>
                    <i class="mdi mdi-package-variant font-20 text-muted"></i>
                    <p class="font-16 m-b-5">Barang</p>
                </div>
                <div class="ml-auto">
                    <h1 class="font-light text-right">{{ $jumlahBarang }}</h1>
                </div>
            </div>
            <div class="progress mt-2">
                <div class="progress-bar bg-info" style="width: 75%; height: 6px;"></div>
            </div>
        </div>
    </div>

    <!-- Customer -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex no-block align-items-center">
                <div>
                    <i class="mdi mdi-account-multiple font-20 text-muted"></i>
                    <p class="font-16 m-b-5">Customer</p>
                </div>
                <div class="ml-auto">
                    <h1 class="font-light text-right">{{ $jumlahCustomer }}</h1>
                </div>
            </div>
            <div class="progress mt-2">
                <div class="progress-bar bg-success" style="width: 60%; height: 6px;"></div>
            </div>
        </div>
    </div>

    <!-- Kasir -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex no-block align-items-center">
                <div>
                    <i class="mdi mdi-account-cash font-20 text-muted"></i>
                    <p class="font-16 m-b-5">Kasir</p>
                </div>
                <div class="ml-auto">
                    <h1 class="font-light text-right">{{ $jumlahKasir }}</h1>
                </div>
            </div>
            <div class="progress mt-2">
                <div class="progress-bar bg-purple" style="width: 65%; height: 6px;"></div>
            </div>
        </div>
    </div>

    <!-- Transaksi -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex no-block align-items-center">
                <div>
                    <i class="mdi mdi-cash-register font-20 text-muted"></i>
                    <p class="font-16 m-b-5">Transaksi</p>
                </div>
                <div class="ml-auto">
                    <h1 class="font-light text-right">{{ $jumlahTransaksi }}</h1>
                </div>
            </div>
            <div class="progress mt-2">
                <div class="progress-bar bg-danger" style="width: 70%; height: 6px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Transaksi -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Riwayat Transaksi</h4>
                <h6 class="card-subtitle">Transaksi terbaru yang sudah dilakukan</h6>
                <div class="table-responsive mt-3">
                    <table id="riwayat_table" class="table table-striped table-bordered display">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>Kasir</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Diskon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatTransaksi as $index => $transaksi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $transaksi->customer->nama_customer ?? '-' }}</td>
                                <td>{{ $transaksi->user->nama_user ?? '-' }}</td>
                                <td>{{ $transaksi->tgl_transaksi }}</td>
                                <td>{{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $transaksi->diskon }}%</td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
