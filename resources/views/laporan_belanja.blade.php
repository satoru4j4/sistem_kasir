<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Belanja Barang</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .sub {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        tfoot td {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Laporan Data Belanja Barang</h2>
    @if($periode)
        <p class="sub">Periode: {{ $periode }}</p>
    @endif
    <p class="sub">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Tanggal Stok</th>
                <th>Jumlah Belanja</th>
                <th>Satuan</th>
                <th>Harga Beli</th>
                <th>Total Belanja</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($belanja as $i => $b)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $b->barang->kode ?? '-' }}</td>
                <td>{{ $b->barang->nama_barang ?? '-' }}</td>
                <td class="text-center">{{ $b->tgl_stok }}</td>
                <td class="text-center">{{ $b->jumlah_belanja }}</td>
                <td class="text-center">{{ $b->barang->satuan ?? '-' }}</td>
                <td class="text-end">Rp {{ number_format($b->harga_beli) }}</td>
                <td class="text-end">Rp {{ number_format($b->total_belanja) }}</td>
                <td class="text-end">Rp {{ number_format($b->harga_jual) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-end">Total Belanja Keseluruhan</td>
                <td class="text-end">Rp {{ number_format($belanja->sum('total_belanja')) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>