@extends('layout.style')
@section('title','Detail Transaksi')
@section('content')

<div class="container-fluid">
    <div class="row g-0">
        @include('layout.sidebar')

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="fw-bold mb-0">Detail Pembelian</h2>
                </div>
            </div>

            <a href="{{ route('transaksi.exportPdf', $transaksi->nota) }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </a>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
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
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $tran->kode}}</td>
                                    <td>@if(!empty($tran->barang->nama_barang))
                                        {{ $tran->barang->nama_barang }}
                                    @else
                                        Dihapus
                                    @endif</td>
                                    <td>{{ $tran->jumlah }}</td>
                                    <td>{{ $tran->barang->satuan }}</td>
                                    <td>Rp {{ number_format ($tran->harga_beli) }}</td>
                                    <td>Rp {{ number_format ($tran->harga_jual) }}</td>
                                    <td>Rp {{ number_format ($tran->subtotal) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>

    </div>
</div>