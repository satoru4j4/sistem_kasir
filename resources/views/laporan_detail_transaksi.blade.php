<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .sub { text-align: center; margin-bottom: 20px; color: #666; }
        .info { margin-bottom: 15px; }
        .info td { padding: 2px 8px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #333; padding: 6px; }
        table.data th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        tfoot td { font-weight: bold; }
    </style>
</head>
<body>

    <h2>Detail Transaksi Pembelian</h2>
    <p class="sub">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>

    <table class="info">
        <tr>
            <td><strong>No. Nota</strong></td>
            <td>: {{ $transaksi->nota }}</td>
            <td style="width: 50px;"></td>
            <td><strong>Tanggal</strong></td>
            <td>: {{ \Carbon\Carbon::parse($transaksi->created_at)->translatedFormat('d F Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Kasir</strong></td>
            <td>: {{ $transaksi->ke_petugas->nama_petugas ?? '-' }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Harga Modal</th>
                <th>Harga Jual</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $index => $tran)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $tran->kode }}</td>
                <td>{{ $tran->barang->nama_barang ?? 'Dihapus' }}</td>
                <td class="text-center">{{ $tran->jumlah }}</td>
                <td class="text-center">{{ $tran->barang->satuan ?? '-' }}</td>
                <td class="text-end">Rp {{ number_format($tran->harga_beli) }}</td>
                <td class="text-end">Rp {{ number_format($tran->harga_jual) }}</td>
                <td class="text-end">Rp {{ number_format($tran->subtotal) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-end">Total</td>
                <td class="text-end">Rp {{ number_format($transaksi->details->sum('subtotal')) }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>