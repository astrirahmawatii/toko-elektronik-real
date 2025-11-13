@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="m-0">Data Barang</h1>
            <a class="btn btn-primary" href="{{ route('barang.create') }}">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="card-body">
                       <table id="example1" class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Gambar</th>
                                <th>Nama Barang</th>
                                <th>Merek</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barang as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if(empty($b->gambar) || $b->gambar == 'nopoto.jpg')
                                        <img src="{{ asset('image/nopoto.jpg') }}" class="rounded" style="width: 80px; height: auto;">
                                    @else
                                        <img src="{{ asset('image/'.$b->gambar) }}" class="rounded" style="width: 80px; height: auto;">
                                    @endif
                                </td>
                                <td>{{ $b->nama_barang }}</td>
                                <td>{{ $b->merek }}</td>
                                <td>Rp{{ number_format($b->harga, 0, ',', '.') }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>
                                    <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a class="btn btn-danger" href="{{ route('barang.destroy', $b->id) }}"
                                    onclick="return confirm('Yakin barang mau dihapus ?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-muted text-center">Belum ada data barang</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Pesan sukses/gagal -->
@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@if (session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

<!-- Konfirmasi Hapus -->
<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data ini tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/barang/" + id + "/delete";
                }
            })
        });
    });
</script>

@endsection
