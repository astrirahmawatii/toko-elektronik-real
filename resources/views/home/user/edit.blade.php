@extends('layout.index')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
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
                        <h3 class="card-title">Sample Table</h3>
                    </div>
                    <div class="card-body">
<form action="{{route('user.update',$user->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for=""class="form-label">nama Kasir </label>
        <input type="text" class="form-control" name="nama_user" id="" placeholder=""
                 value="{{$user->nama_user}}"/>
        @error('nama_user')
        <div class="alert alert-denger mt-2"> {{$message}}
        </div>
        @enderror
    </div>
        <div class="mb-3">
        <label for=""class="form-label">username</label>
        <input type="text" class="form-control" name="username" id="" placeholder=""
                 value="{{$user->username}}"/>
        @error('username')
        <div class="alert alert-denger mt-2"> {{$message}}
        </div>
        @enderror
    </div>

        <div class="mb-3">
        <label for=""class="form-label">email</label>
        <input type="text" class="form-control" name="email" id="" placeholder=""
                 value="{{$user->email}}"/>
        @error('email')
        <div class="alert alert-denger mt-2"> {{$message}}
        </div>
        @enderror
    </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route ('user.index') }}">kembali ke user</a>
</form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection



