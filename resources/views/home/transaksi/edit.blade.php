@extends('layout.index')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Edit Transaksi</h1>
        </div>
    </div>

    <section class="content">
        <div class="card p-4">
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Id Customer</label>
                    <input type="number" class="form-control" name="id_customer" id="id_kasi" placeholder=""
                    value="{{$transaksi->id_customer}}" />
                @error('id_customer')
                    </div class="alert alert-danger mt-2">{{$message}}
                @enderror
                </div>

                 <div class="mb-3">
            <label for="" class="form-label">Id kasir</label>
            <input type="number" class="form-control" name="id_kasir" id="id_kasir" placeholder=""
                value="{{ $transaksi->id_kasir }}" />
            @error('id_kasir')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
            </div>

                <div class="mb-3">
            <label for="" class="form-label">tanggal_transaksi </label>
            <input type="date" class="form-control" name="tgl_transaksi" id="tgl_transaksi" placeholder=""
                value="{{ $transaksi->tgl_transaksi }}" />
            @error('tanggal_transaski')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
            </div>

                  <div class="mb-3">
            <label for="" class="form-label">total_harga</label>
            <input type="number" class="form-control" name="total_harga" id="total_harga" placeholder=""
                value="{{ $transaksi->total_harga }}" />
            @error('total_harga')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
            </div>

        <div class="mb-3">
            <label for="" class="form-label">diskon (%)</label>
            <input type="number" class="form-control" name="diskon" id="diskon" placeholder=""
                value="{{ $transaksi->diskon }}" />
            @error('diskon')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
            </div>
            <div class="mb-3">
            <label for="" class="form-label">diskon (%)</label>
            <input type="number" class="form-control" name="diskon" id="diskon" placeholder=""
                value="{{ $transaksi->diskon }}" />
            @error('diskon')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
            </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-warning">Kembali</a>
            </form>
        </div>
    </section>
</div>
@endsection
