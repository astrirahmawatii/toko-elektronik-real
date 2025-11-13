@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah customer</h1>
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
<form action="{{ route('customer.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Nama Customer</label>
        <input type="text" class="form-control" name="nama_customer" id="" placeholder=""
        value="{{ old('nama_customer') }}" />
        @error('nama_customer')
            <div class="alert alert-denger mt-2">{{ $message }}
        @enderror
    </div>
      <div class="mb-3">
        <label for="" class="form-label">Alamat </label>
        <input type="text" class="form-control" name="alamat" id="" placeholder=""
        value="{{ old('alamat') }}" />
        @error('alamat')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
 </div>
    <div class="mb-3">
        <label for="" class="form-label">No Telp</label>
        <input type="number" class="form-control" name="no_telp" id="" placeholder=""
        value="{{ old('no_telp') }}" />
        @error('no_telp')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route ('customer.index') }}">kembali ke index customer</a>
</form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
