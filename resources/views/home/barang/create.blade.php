@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Barang</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">

                    </div>
                    <div class="card-body">
<form action="{{ route('barang.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Gambar</label>
        <input type="file" class="form-control" name="gambar" id="gambar"
        aria-describedby="helpId" placeholder=""/>
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Nama barang</label>
        <input type="text" class="form-control" name="nama_barang" id="" placeholder=""
        value="{{ old('nama_barang') }}" />
        @error('nama_barang')
            <div class="alert alert-denger mt-2">{{ $message }}
        @enderror
    </div>
      <div class="mb-3">
        <label for="" class="form-label">merek </label>
        <input type="text" class="form-control" name="merek" id="" placeholder=""
        value="{{ old('merek') }}" />
        @error('merek')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
 </div>
 </div>
    <div class="mb-3">
        <label for="" class="form-label">harga</label>
        <input type="number" class="form-control" name="harga" id="" placeholder=""
        value="{{ old('harga') }}" />
        @error('harga')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
    <div class="mb-3">
        <label for="" class="form-label">Stok </label>
        <input type="number" class="form-control" name="stok" id="" placeholder=""
        value="{{ old('stok') }}" />
        @error('stok')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror

        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route ('barang.index') }}">kembali ke index barang</a>
</form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
