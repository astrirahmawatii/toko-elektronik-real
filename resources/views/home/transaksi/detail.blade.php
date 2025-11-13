@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Transaksi</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten -->
    <section class="content">
        <div class="container-fluid">
            <!-- Informasi Transaksi -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Informasi Transaksi</h3>
                </div>
                <div class="card-body">
                    <p><strong>Customer:</strong> {{ $transaksi->customer->nama_customer ?? '-' }}</p>
                    <p><strong>Kasir:</strong> {{ $transaksi->user->username ?? '-' }}</p>
                    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d/m/Y H:i') }}</p>
                    <p><strong>Diskon:</strong> {{ $transaksi->diskon }}%</p>
                    <p><strong>Total Harga:</strong> Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                    <p><strong>Uang Bayar:</strong> Rp{{ number_format($transaksi->uang_bayar ?? 0, 0, ',', '.') }}</p>
                    <p><strong>Uang Kembalian:</strong> Rp{{ number_format(($transaksi->uang_bayar ?? 0) - ($transaksi->total_harga ?? 0), 0, ',', '.') }}</p>
                    <p>
                        <strong>Status:</strong>
                        @if(($transaksi->uang_bayar ?? 0) >= ($transaksi->total_harga ?? 0))
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Lunas</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Detail Barang -->
            <div class="card mt-3">
                <div class="card-header bg-secondary text-white">
                    <h3 class="card-title">Daftar Barang</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle" id="barang-table">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi->detailTransaksi as $index => $detail)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                <td>Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp{{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="form-group mt-3">
                        <label><strong>Total:</strong></label>
                        <input type="text" class="form-control" value="Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}" readonly>
                    </div>

<!-- 🔹 Tombol Aksi Sejajar -->
<div class="d-flex justify-content-start align-items-center gap-2 mt-4">
    <a href="{{ route('transaksi.index') }}" class="btn btn-warning">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank" class="btn btn-success">
        <i class="fas fa-print"></i> Cetak
    </a>

    <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="m-0"
          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </form>
</div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

@endsection
