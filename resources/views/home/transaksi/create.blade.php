@extends('layout.index')
@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Tambah Transaksi</h1>
        </div>
    </div>

    <section class="content">
        <div class="card p-4">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <!-- Customer -->
                <div class="mb-3">
                    <label>Customer</label>
                    <select class="form-control" name="id_customer" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customer as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_customer }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kasir -->
                <div class="mb-3">
                    <label>Kasir</label>
                    <select class="form-control" name="id_user" required>
                        <option value="">-- Pilih Kasir --</option>
                        @foreach($user as $u)
                            <option value="{{ $u->id }}">{{ $u->username }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Barang -->
                <div class="mb-3">
                    <label>Barang</label>
                    <div id="barang-container"></div>
                    <button type="button" class="btn btn-success mt-2" id="tambah-barang">Tambah Barang</button>
                </div>

                <!-- Total Harga -->
                <div class="mb-3">
                    <label>Total Harga</label>
                    <input type="number" name="total_harga" id="total_harga" class="form-control" readonly>
                </div>

                <!-- Diskon -->
                <div class="mb-3">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" id="diskon" class="form-control" value="0" min="0" max="100">
                </div>

                <!-- Total Setelah Diskon -->
                <div class="mb-3">
                    <label>Total Setelah Diskon</label>
                    <input type="number" id="total_diskon" class="form-control" readonly>
                </div>

                <!-- Uang Bayar -->
                <div class="mb-3">
                    <label>Uang Bayar</label>
                    <input type="number" name="uang_bayar" id="uang_bayar" class="form-control" min="0" placeholder="Masukkan jumlah uang">
                </div>

                <!-- Uang Kembalian -->
                <div class="mb-3">
                    <label>Uang Kembalian</label>
                    <input type="number" id="uang_kembalian" name="uang_kembalian" class="form-control" readonly>
                </div>

                <!-- Status Pembayaran -->
                <div class="mb-3">
                    <label>Status Pembayaran</label>
                    <input type="text" id="status_pembayaran" name="status_pembayaran" class="form-control" readonly>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-warning">Kembali</a>
            </form>
        </div>
    </section>
</div>

<script>
    const barangContainer = document.getElementById('barang-container');
    const tambahBarangBtn = document.getElementById('tambah-barang');
    const total = document.getElementById('total_harga');
    const diskon = document.getElementById('diskon');
    const totalDiskon = document.getElementById('total_diskon');
    const uangBayar = document.getElementById('uang_bayar');
    const uangKembalian = document.getElementById('uang_kembalian');
    const statusPembayaran = document.getElementById('status_pembayaran');

    // Tambah baris barang
    function addBarang() {
        const div = document.createElement('div');
        div.classList.add('row', 'mb-2');

        div.innerHTML = `
            <div class="col-md-6">
                <select class="form-control barang-select" name="id_barang[]" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">{{ $b->nama_barang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="jumlah[]" class="form-control jumlah" value="1" min="1">
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control subtotal" readonly>
            </div>
        `;

        barangContainer.appendChild(div);
        updateTotal();

        div.querySelector('.barang-select').addEventListener('change', updateTotal);
        div.querySelector('.jumlah').addEventListener('input', updateTotal);
    }

    // Hitung total & diskon
    function updateTotal() {
        let totalHarga = 0;

        document.querySelectorAll('.barang-select').forEach((select, index) => {
            const harga = parseFloat(select.selectedOptions[0]?.dataset.harga || 0);
            const jumlah = parseInt(document.querySelectorAll('.jumlah')[index].value) || 0;
            const subtotal = harga * jumlah;
            document.querySelectorAll('.subtotal')[index].value = subtotal;
            totalHarga += subtotal;
        });

        total.value = totalHarga;

        const d = parseFloat(diskon.value) || 0;
        if (d > 100) diskon.value = 100; // 🔒 Batasi diskon maksimal 100
        totalDiskon.value = totalHarga - (totalHarga * d / 100);

        hitungKembalian();
    }

    // Hitung kembalian
    function hitungKembalian() {
        const bayar = parseFloat(uangBayar.value) || 0;
        const totalBayar = parseFloat(totalDiskon.value) || 0;
        const kembali = bayar - totalBayar;

        uangKembalian.value = kembali > 0 ? kembali : 0;

        // Status otomatis
        if (bayar >= totalBayar && totalBayar > 0) {
            statusPembayaran.value = 'Lunas';
            statusPembayaran.classList.remove('bg-warning');
            statusPembayaran.classList.add('bg-success', 'text-white');
        } else {
            statusPembayaran.value = 'Belum Lunas';
            statusPembayaran.classList.remove('bg-success');
            statusPembayaran.classList.add('bg-warning', 'text-dark');
        }
    }

    tambahBarangBtn.addEventListener('click', addBarang);
    diskon.addEventListener('input', updateTotal);
    uangBayar.addEventListener('input', hitungKembalian);
</script>

@endsection
