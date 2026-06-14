@extends('layout.style')
@section('title','Lihat Transaksi')
@section('content')

<div class="container-fluid">
    <div class="row g-0">
        @include('layout.sidebar')

    <div class="col-md-9 col-lg-10 p-4">

        <div class="mb-3">
            <h2 class="fw-bold mb-0">Transaksi</h2>
        </div>

        <!-- Filter & Export PDF -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-3">
                <form action="{{ route('transaksi.exportPdfAll') }}" method="GET" class="row g-3 align-items-end">

                    <div class="col-sm-4 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="fas fa-calendar-alt me-1"></i>Dari Tanggal
                        </label>
                        <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                    </div>

                    <div class="col-sm-4 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="fas fa-calendar-check me-1"></i>Sampai Tanggal
                        </label>
                        <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                    </div>

                    <div class="col-sm-4 col-md-3">
                        <button type="submit" class="btn btn-danger w-100 shadow-sm">
                            <i class="fas fa-file-pdf me-2"></i>Export PDF
                        </button>
                    </div>

                </form>
            </div>
        </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <form method="GET" class="mb-3">
                            <div class="input-group" style="max-width: 350px;">
                                <input type="text" name="search" class="form-control" placeholder="Cari NotaTransaksi" value="{{ $search }}">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                @if($search)
                                <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
                                @endif
                            </div>
                        </form>
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Nota</th>
                                    <th>Tanggal Jual</th>
                                    <th>Harga Total</th>
                                    <th>Nama Kasir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_transaksi as $dat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="{{ url('/detail_transaksi/'.$dat->nota) }}">{{ $dat->nota }}</a></td>
                                    <td>{{ $dat->tgl_jual }}</td>
                                    <td>Rp {{ number_format ($dat->total_jual) }}</td>
                                    <td>@if(!empty($dat->ke_petugas->nama_petugas))
                                        {{ $dat->ke_petugas->nama_petugas }}
                                    @else
                                        Dihapus
                                    @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $data_transaksi->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection