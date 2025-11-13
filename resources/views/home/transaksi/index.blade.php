@extends('layout.index')

@section('content')
<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Transaksi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Daftar Transaksi</h3>
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Transaksi
                        </a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @elseif (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                    <div class="card-body">
                       <table id="example1" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Kasir</th>
                                    <th>Tanggal</th>
                                    <th>Total Harga</th>
                                    <th>Diskon (%)</th>
                                    <th>Uang Bayar</th>
                                    <th>Uang Kembalian</th>
                                    <th>Status</th>
                                    <th width="25%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($transaksi as $t)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $t->customer->nama_customer ?? '-' }}</td>
                                        <td>{{ $t->user->username ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($t->tgl_transaksi)->format('d/m/Y') }}</td>
                                        <td class="text-end">Rp{{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                        <td>{{ $t->diskon ?? 0 }}%</td>
                                        <td class="text-end">Rp{{ number_format($t->uang_bayar ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            Rp{{ number_format(($t->uang_bayar ?? 0) - ($t->total_harga ?? 0), 0, ',', '.') }}
                                        </td>
                                        <td>
                                            @if(($t->uang_bayar ?? 0) >= ($t->total_harga ?? 0))
                                                <span class="badge bg-success p-2">Lunas</span>
                                            @else
                                                <span class="badge bg-warning text-dark p-2">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('transaksi.detail', $t->id) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>

                                                <a href="{{ route('transaksi.cetak', $t->id) }}"
                                                   target="_blank"
                                                   class="btn btn-success btn-sm">
                                                    <i class="fas fa-print"></i> Cetak
                                                </a>

                                                <form action="{{ route('transaksi.destroy', $t->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                                      style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Belum ada transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection
