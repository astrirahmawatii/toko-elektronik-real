<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Struk Transaksi</title>
    <style>
        body { font-family: 'Poppins', sans-serif; width: 320px; margin: auto; font-size: 13px; color: #333; background: #f8f9fa; }
        .struk { background: #fff; border-radius: 10px; padding: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; font-size: 18px; margin-bottom: 0; color: #2b2b2b; }
        p { text-align: center; margin: 0; font-size: 12px; color: #555; }
        hr { border: none; border-top: 1px dashed #aaa; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        .barang th { text-align: left; border-bottom: 1px solid #ddd; font-size: 13px; color: #555; }
        .barang td { padding: 6px 0; border-bottom: 1px dotted #eee; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total { font-weight: bold; color: #000; }
        .footer { text-align: center; font-size: 12px; margin-top: 10px; color: #666; }
        @media print { body { background: white; margin: 0; } .struk { box-shadow: none; border: none; } button { display: none; } }
        button { display: block; width: 100%; margin-top: 15px; background: #4caf50; color: #fff; border: none; padding: 8px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        button:hover { background: #45a049; }
    </style>
</head>

<body onload="window.print()">

<div class="struk">
    <h2>TOKO ELEKTRONIK</h2>
    <p>Jl.BEC No.27, Bandung</p>
    <hr>

    <table class="info">
        <tr><td>Kasir</td><td>: {{ $transaksi->user->username ?? '-' }}</td></tr>
        <tr><td>Customer</td><td>: {{ $transaksi->customer->nama_customer ?? '-' }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ $transaksi->tgl_transaksi }}</td></tr>
    </table>

    <hr>

    <table class="barang">
        <thead>
            <tr><th>Barang</th><th class="center">Jumlah</th><th class="right">Harga</th><th class="right">Sub</th></tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksi as $detail)
                <tr>
                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                    <td class="center">{{ $detail->jumlah }}</td>
                    <td class="right">{{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <table>
        <tr><td>Diskon</td><td class="right">{{ $transaksi->diskon }}%</td></tr>
        <tr class="total"><td>Total</td><td class="right">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td></tr>
    </table>

    <hr>

    <p class="footer">Terima kasih telah berbelanja di <b>Toko Elektronik Makmur</b> 💡</p>
    <p class="footer">Barang yang sudah dibeli tidak dapat dikembalikan.</p>

    <button onclick="window.print()">🖨 Cetak Struk</button>
</div>

</body>
</html>
