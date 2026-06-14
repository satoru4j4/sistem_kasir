@extends('layout.style')
@section('title','Dashboard')

@section('content')

<style>

body{
    background-color: #f5f7fb;
}

.dashboard-title{
    font-weight: 700;
    color: #2c3e50;
}

.dashboard-subtitle{
    color: #7f8c8d;
    font-weight: 500;
}

.dashboard-card{
    border: none;
    border-radius: 18px;
    transition: 0.3s;
    overflow: hidden;
}

.dashboard-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.icon-box{
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.icon-box-sm{
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.card-title-custom{
    font-size: 14px;
    font-weight: 600;
    color: #95a5a6;
}

.card-value{
    font-size: 28px;
    font-weight: 700;
    color: #2d3436;
}

.card-value-sm{
    font-size: 22px;
    font-weight: 700;
    color: #2d3436;
}

.section-title{
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    margin-top: 2rem;
}

.chart-card{
    border: none;
    border-radius: 18px;
}

.list-card{
    border: none;
    border-radius: 18px;
}

.list-card table{
    margin-bottom: 0;
}

.list-card thead th{
    border-top: none;
    color: #95a5a6;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
}

.empty-state{
    color: #b2bec3;
    text-align: center;
    padding: 20px 0;
    margin-bottom: 0;
}

</style>

@if($tampilkanNotifStok)
<script>
document.addEventListener("DOMContentLoaded", function () {
    let items = @json(
        $stokMenipis->map(fn($s) => $s->nama_barang . ' — sisa ' . $s->stok . ' ' . $s->satuan)
    );

    Swal.fire({
        icon: 'warning',
        title: 'Stok Menipis!',
        html: 'Barang berikut perlu segera direstok:<br><br>' + items.join('<br>'),
        confirmButtonText: 'Mengerti'
    });
});
</script>
@endif

<div class="container-fluid">
    <div class="row g-0">

        @include('layout.sidebar')

        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                <div>
                    <h2 class="dashboard-title mb-1">Dashboard</h2>
                    <h6 class="dashboard-subtitle mb-0">Selamat datang di Dashboard</h6>
                </div>

                <a href="{{ route('backup.database') }}" class="btn btn-outline-primary shadow-sm">
                    <i class="fas fa-database me-2"></i>Backup Database
                </a>
            </div>

            <!-- STATISTIK UTAMA -->
            <div class="row g-4 mt-4">

                <!-- Barang -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box bg-primary text-white">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Barang</div>
                                <div class="card-value">{{ $totalbarang }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Belanja -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box bg-success text-white">
                                    <i class="fas fa-dolly"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Data Belanja</div>
                                <div class="card-value">{{ $totalbelanja }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Petugas -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box bg-warning text-white">
                                    <i class="fas fa-user-gear"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Petugas</div>
                                <div class="card-value">{{ $totalpetugas }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box bg-danger text-white">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Transaksi</div>
                                <div class="card-value">{{ $totaltransaksi }}</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RINGKASAN HARI INI & BULAN INI -->
            <h5 class="section-title">Ringkasan Penjualan</h5>
            <div class="row g-4">

                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box-sm bg-info text-white">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Omzet Hari Ini</div>
                                <div class="card-value-sm">Rp {{ number_format($omzetHariIni) }}</div>
                                <small class="text-muted">{{ $transaksiHariIni }} transaksi</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box-sm bg-primary text-white">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Omzet Bulan Ini</div>
                                <div class="card-value-sm">Rp {{ number_format($omzetBulanIni) }}</div>
                                <small class="text-muted">{{ $transaksiBulanIni }} transaksi</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box-sm bg-secondary text-white">
                                    <i class="fas fa-receipt"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Modal (HPP) Bulan Ini</div>
                                <div class="card-value-sm">Rp {{ number_format($modalBulanIni) }}</div>
                                <small class="text-muted">Berdasarkan harga beli</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card dashboard-card shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="icon-box-sm {{ $labaBulanIni >= 0 ? 'bg-success' : 'bg-danger' }} text-white">
                                    <i class="fas {{ $labaBulanIni >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                                </div>
                            </div>
                            <div>
                                <div class="card-title-custom">Laba / Rugi Bulan Ini</div>
                                <div class="card-value-sm {{ $labaBulanIni >= 0 ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($labaBulanIni) }}
                                </div>
                                <small class="text-muted">{{ $labaBulanIni >= 0 ? 'Untung' : 'Rugi' }}</small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- BARANG TERLARIS & STOK MENIPIS -->
            <h5 class="section-title">Insight Stok &amp; Penjualan</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card list-card shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-secondary">
                                <i class="fas fa-fire text-danger me-2"></i>Barang Terlaris (Bulan Ini)
                            </h6>
                            @if($barangTerlaris->isEmpty())
                                <p class="empty-state">Belum ada penjualan bulan ini.</p>
                            @else
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nama Barang</th>
                                            <th class="text-center">Terjual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($barangTerlaris as $b)
                                        <tr>
                                            <td>{{ $b->nama_barang }}</td>
                                            <td class="text-center">{{ $b->total_terjual }} {{ $b->satuan }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card list-card shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-secondary">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>Stok Menipis
                            </h6>
                            @if($stokMenipis->isEmpty())
                                <p class="empty-state">Semua stok aman.</p>
                            @else
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nama Barang</th>
                                            <th class="text-center">Sisa Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($stokMenipis as $s)
                                        <tr class="{{ $s->stok == 0 ? 'table-danger' : 'table-warning' }}">
                                            <td>{{ $s->nama_barang }}</td>
                                            <td class="text-center">{{ $s->stok }} {{ $s->satuan }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- GRAFIK -->
            <h5 class="section-title">Grafik Pembelian</h5>
            <div class="card chart-card shadow-sm mb-4">
                <div class="card-body">
                    <canvas id="grafikPembelian"></canvas>
                </div>
            </div>

        </div>
    </div>
</div>


<script>

document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('grafikPembelian');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($tanggal),
            datasets: [{
                label: 'Pembelian',
                data: @json($total),
                borderWidth: 3,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});

</script>
@endsection