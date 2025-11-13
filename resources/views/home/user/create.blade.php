@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah kasir</h1>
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
<form action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Nama Kasir</label>
        <input type="text" class="form-control" name="nama_user" id="" placeholder=""
        value="{{ old('nama_user') }}" />
        @error('nama_user')
            <div class="alert alert-denger mt-2">{{ $message }}
        @enderror
    </div>
      <div class="mb-3">
        <label for="" class="form-label">Username </label>
        <input type="text" class="form-control" name="username" id="" placeholder=""
        value="{{ old('username') }}" />
        @error('username')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
 </div>
    <div class="mb-3">
        <label for="" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="" placeholder=""
        value="{{ old('email') }}" />
        @error('email')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror
    <div class="mb-3">
        <label for="" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" id="" placeholder=""
        value="{{ old('password') }}" />
        @error('password')
            <div class="alert alert-denger mt-2">{{ $message }}
     @enderror

        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route ('user.index') }}">kembali ke index customer</a>
</form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
