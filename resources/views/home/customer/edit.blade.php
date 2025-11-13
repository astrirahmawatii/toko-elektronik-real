@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard 2</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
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
                    <h3>Edit customer</h3>
                </div>
                <form action="{{ route('customer.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
        <div class="mb-3">
             <label for="nama_customer" class="form-label">Nama Customer</label>
            <input type="text" class="form-control" name="nama_customer" id="nama_customer"
                     value="{{ old('nama_customer', $customer->nama_customer) }}">
            @error('nama_customer')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
             @enderror
            </div>

        <div class="mb-3">
             <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" id="alamat"
                     value="{{ old('alamat', $customer->alamat) }}">
            @error('alamat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
             @enderror
            </div>

        <div class="mb-3">
             <label for="no_telp" class="form-label">No Telp</label>
            <input type="text" class="form-control" name="no_telp" id="no_telp"
                     value="{{ old('no_telp', $customer->no_telp) }}">
            @error('no_telp')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
             @enderror
            </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('customer.index') }}" class="btn btn-warning">Kembali</a>
         <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
        </div>
            </div>
        </div>
    </div>
    </section>
  </div>
@endsection
