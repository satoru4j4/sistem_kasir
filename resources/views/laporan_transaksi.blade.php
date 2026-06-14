<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .sub { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        tfoot td { font-weight: bold; }
    </style>
</head>
<body>

    <h2>Laporan Data Transaksi</h2>
    @if($periode)
        <p class="sub">Periode: {{ $periode }}</p>
    @endif
    <p class="sub">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Nota</th>
                <th>Tanggal Jual</th>
                <th>Harga Total</th>
                <th>Nama Kasir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_transaksi as $i => $dat)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $dat->nota }}</td>
                <td class="text-center">{{ $dat->tgl_jual }}</td>
                <td class="text-end">Rp {{ number_format($dat->total_jual) }}</td>
                <td>{{ $dat->ke_petugas->nama_petugas ?? 'Dihapus' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">Total Keseluruhan</td>
                <td class="text-end">Rp {{ number_format($data_transaksi->sum('total_jual')) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>