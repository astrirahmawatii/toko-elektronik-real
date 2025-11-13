@extends('layout.index')

@section('content')
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Barang</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Barang</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">

                    <div class="card-header">
                        <h3>Edit Data Barang</h3>
                    </div>

                                <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                                            <!-- Gambar -->
                            <div class="mb-3">
                                <label class="form-label">Gambar</label>
                                <div class="mb-2">
                                    @if (!empty($barang->gambar))
                                        <img src="{{ url('images/' . $barang->gambar) }}" alt="Gambar Barang"
                                             class="rounded" style="max-width: 150px; height: auto;">
                                    @else
                                        <img src="{{ url('images/nophoto.jpg') }}" alt="Tidak Ada Gambar"
                                             class="rounded" style="max-width: 150px; height: auto;">
                                    @endif
                                </div>
                                <input type="file" class="form-control" name="gambar" id="gambar">
                            </div>

                            <!-- Nama Barang -->
                            <div class="mb-3">
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" name="nama_barang" id="nama_barang"
                                       value="{{ old('nama_barang', $barang->nama_barang) }}">
                                @error('nama_barang')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Merek -->
                            <div class="mb-3">
                                <label for="merek" class="form-label">Merek</label>
                                <input type="text" class="form-control" name="merek" id="merek"
                                       value="{{ old('merek', $barang->merek) }}">
                                @error('merek')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" name="harga" id="harga"
                                       value="{{ old('harga', $barang->harga) }}">
                                @error('harga')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok" id="stok"
                                       value="{{ old('stok', $barang->stok) }}">
                                @error('stok')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('barang.index') }}" class="btn btn-warning">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->

</div>
@endsection
