@extends('layout.style')
@section('title','Data Belanja Barang')
@section('content')

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: "{{ session('success') }}"
});
</script>
@endif

<div class="container-fluid">
    <div class="row g-0">
        @include('layout.sidebar')

    <div class="col-md-9 col-lg-10 p-4">

    <!-- Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="fw-bold mb-0">Data Belanja Barang</h2>
            <small class="text-muted">Kelola data barang</small>
        </div>

        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i>Tambah Data
        </button>
    </div>

    <!-- Filter & Export PDF -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form action="{{ route('belanja.exportPdf') }}" method="GET" class="row g-3 align-items-end">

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

            <div class="modal fade" id="modalTambah" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog">
                    <form action="{{ route('belanja.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-boxes me-2"></i>Tambah Barang
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Kode Barang</label>
                                    <select name="kode" class="form-select select-kode">
                                        <option value="">-- Cari Code Barang --</option>
                                        @foreach($kode as $code)
                                        <option value="{{ $code->kode }}">{{ $code->kode }} - {{ $code->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal Stok</label>
                                    <input type="date" name="tgl_stok" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah Belanja</label>
                                    <input type="text" name="jumlah_belanja" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga Beli</label>
                                    <input type="text" name="harga_beli" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Total Belanja</label>
                                    <input type="text" name="total_belanja" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga Jual</label>
                                    <input type="text" name="harga_jual" class="form-control" required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary"> <i class="fas fa-save me-1"></i>Tambah
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">

            <form method="GET" class="mb-3">
                <div class="input-group" style="max-width: 350px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari Data Pembelian" value="{{ $search }}">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    @if($search)
                    <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
            
                    <table class="table table-hover align-middle text-sm table-belanja">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Stok</th>
                                <th>Jumlah Belanja</th>
                                <th>Jumlah Stok</th>
                                <th>Harga Beli</th>
                                <th>Total Belanja</th>
                                <th>Harga Jual</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($belanja as $belanja1)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $belanja1->barang->kode ?? '-' }}</td>
                                <td class="fw-semibold">{{ $belanja1->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $belanja1->tgl_stok }}</td>
                                <td class="text-center">{{ $belanja1->jumlah_belanja }}</td>
                                <td class="text-center">{{ $belanja1->jumlah_belanja }} {{ $belanja1->barang->satuan ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($belanja1->harga_beli) }}</td>
                                <td class="text-end">Rp {{ number_format($belanja1->total_belanja) }}</td>
                                <td class="text-end text-success fw-semibold">Rp {{ number_format($belanja1->harga_jual) }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $belanja1->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $belanja1->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEdit{{ $belanja1->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog">
                                    <form action="{{ route('belanja.update', $belanja1->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-boxes me-2"></i>Edit Data Belanja
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Restok</label>
                                                    <input type="date" name="tgl_stok" class="form-control" value="{{ $belanja1->tgl_stok }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Jumlah Stok</label>
                                                    <input type="text" name="jumlah_belanja" class="form-control" value="{{ $belanja1->jumlah_belanja }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Harga Beli</label>
                                                    <input type="text" name="harga_beli" class="form-control" value="{{ $belanja1->harga_beli }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Total Belanja</label>
                                                    <input type="text" name="total_belanja" class="form-control" value="{{ $belanja1->total_belanja }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Harga Jual</label>
                                                    <input type="text" name="harga_jual" class="form-control" value="{{ $belanja1->harga_jual }}" required>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary"> <i class="fas fa-save me-1"></i>Update
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="modal fade" id="modalHapus{{ $belanja1->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-sm">
                                    <form action="{{ route('belanja.destroy', $belanja1->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">
                                            <div class="modal-body text-center p-4">
                                                <i class="fas fa-exclamation-triangle text-danger fs-1 mb-3"></i>
                                                <p class="mb-3">Yakin ingin menghapus data ini?</p>

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm"
                                                    data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $belanja->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
