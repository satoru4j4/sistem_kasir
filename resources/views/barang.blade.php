@extends('layout.style')
@section('title','Data Barang')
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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="fw-bold mb-0">Data Barang</h2>
                    <small class="text-muted">Kelola data barang</small>
                </div>

                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-2"></i>Tambah Barang
                </button>
            </div>

            <div class="modal fade" id="modalTambah" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog">
                    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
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
                                    <label class="form-label">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kode Barang</label>
                                    <input type="text" id="kode" name="kode" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Satuan</label>
                                        <select name="satuan" class="form-select select2 select-satuan">
                                            <option value="">-- Cari Satuan Barang --</option>
                                            <option value="pcs">pcs</option>
                                            <option value="unit">unit</option>
                                            <option value="buah">buah</option>
                                            <option value="box">box</option>
                                            <option value="dus">dus</option>
                                            <option value="karton">karton</option>
                                            <option value="pack">pack</option>
                                            <option value="pak">pak</option>
                                            <option value="lusin">lusin</option>
                                            <option value="rim">rim</option>
                                            <option value="roll">roll</option>
                                            <option value="set">set</option>
                                            <option value="botol">botol</option>
                                            <option value="kaleng">kaleng</option>
                                            <option value="sachet">sachet</option>
                                            <option value="strip">strip</option>
                                            <option value="tabung">tabung</option>
                                            <option value="kg">kg</option>
                                            <option value="gram">gram</option>
                                            <option value="mg">mg</option>
                                            <option value="ton">ton</option>
                                            <option value="liter">liter</option>
                                            <option value="ml">ml</option>
                                            <option value="cc">cc</option>
                                            <option value="meter">meter</option>
                                            <option value="cm">cm</option>
                                            <option value="mm">mm</option>
                                            <option value="m2">m2</option>
                                            <option value="m3">m3</option>
                                            <option value="yard">yard</option>
                                            <option value="inch">inch</option>
                                            <option value="feet">feet</option>
                                            <option value="karung">karung</option>
                                            <option value="ikat">ikat</option>
                                            <option value="lembar">lembar</option>
                                            <option value="batang">batang</option>
                                            <option value="biji">biji</option>
                                            <option value="ekor">ekor</option>
                                            <option value="galon">galon</option>
                                            <option value="tray">tray</option>
                                            <option value="pail">pail</option>
                                            <option value="drum">drum</option>
                                            <option value="bal">bal</option>
                                        </select>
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
                            <input type="text" name="search" class="form-control" placeholder="Cari Data Barang" value="{{ $search }}">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            @if($search)
                            <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </form>

                    <a href="{{ route('barang.export', ['search' => $search]) }}" class="btn btn-success shadow-sm mb-3">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>

                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Kode Barang</th>
                                    <th>Satuan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barang as $barang2)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $barang2->nama_barang }}</td>
                                    <td>{{ $barang2->kode }}</td>
                                    <td>{{ $barang2->satuan }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $barang2->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $barang2->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <div class="modal fade" id="modalEdit{{ $barang2->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog">
                                    <form action="{{ route('barang.update', $barang2->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-edit me-2"></i>Edit Barang
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">Nama Barang</label>
                                                    <input type="text" name="nama_barang" value="{{ $barang2->nama_barang }}" class="form-control" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Satuan</label>
                                                    <select name="satuan" class="form-select select2 select-satuan">
                                                        <option value="pcs" {{ $barang2->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                                                        <option value="unit" {{ $barang2->satuan == 'unit' ? 'selected' : '' }}>unit</option>
                                                        <option value="buah" {{ $barang2->satuan == 'buah' ? 'selected' : '' }}>buah</option>
                                                        <option value="box" {{ $barang2->satuan == 'box' ? 'selected' : '' }}>box</option>
                                                        <option value="dus" {{ $barang2->satuan == 'dus' ? 'selected' : '' }}>dus</option>
                                                        <option value="karton" {{ $barang2->satuan == 'karton' ? 'selected' : '' }}>karton</option>
                                                        <option value="pack" {{ $barang2->satuan == 'pack' ? 'selected' : '' }}>pack</option>
                                                        <option value="pak" {{ $barang2->satuan == 'pak' ? 'selected' : '' }}>pak</option>
                                                        <option value="lusin" {{ $barang2->satuan == 'lusin' ? 'selected' : '' }}>lusin</option>
                                                        <option value="rim" {{ $barang2->satuan == 'rim' ? 'selected' : '' }}>rim</option>
                                                        <option value="roll" {{ $barang2->satuan == 'roll' ? 'selected' : '' }}>roll</option>
                                                        <option value="set" {{ $barang2->satuan == 'set' ? 'selected' : '' }}>set</option>
                                                        <option value="botol" {{ $barang2->satuan == 'botol' ? 'selected' : '' }}>botol</option>
                                                        <option value="kaleng" {{ $barang2->satuan == 'kaleng' ? 'selected' : '' }}>kaleng</option>
                                                        <option value="sachet" {{ $barang2->satuan == 'sachet' ? 'selected' : '' }}>sachet</option>
                                                        <option value="strip" {{ $barang2->satuan == 'strip' ? 'selected' : '' }}>strip</option>
                                                        <option value="tabung" {{ $barang2->satuan == 'tabung' ? 'selected' : '' }}>tabung</option>
                                                        <option value="kg" {{ $barang2->satuan == 'kg' ? 'selected' : '' }}>kg</option>
                                                        <option value="gram" {{ $barang2->satuan == 'gram' ? 'selected' : '' }}>gram</option>
                                                        <option value="mg" {{ $barang2->satuan == 'mg' ? 'selected' : '' }}>mg</option>
                                                        <option value="ton" {{ $barang2->satuan == 'ton' ? 'selected' : '' }}>ton</option>
                                                        <option value="liter" {{ $barang2->satuan == 'liter' ? 'selected' : '' }}>liter</option>
                                                        <option value="ml" {{ $barang2->satuan == 'ml' ? 'selected' : '' }}>ml</option>
                                                        <option value="cc" {{ $barang2->satuan == 'cc' ? 'selected' : '' }}>cc</option>
                                                        <option value="meter" {{ $barang2->satuan == 'meter' ? 'selected' : '' }}>meter</option>
                                                        <option value="cm" {{ $barang2->satuan == 'cm' ? 'selected' : '' }}>cm</option>
                                                        <option value="mm" {{ $barang2->satuan == 'mm' ? 'selected' : '' }}>mm</option>
                                                        <option value="m2" {{ $barang2->satuan == 'm2' ? 'selected' : '' }}>m2</option>
                                                        <option value="m3" {{ $barang2->satuan == 'm3' ? 'selected' : '' }}>m3</option>
                                                        <option value="yard" {{ $barang2->satuan == 'yard' ? 'selected' : '' }}>yard</option>
                                                        <option value="inch" {{ $barang2->satuan == 'inch' ? 'selected' : '' }}>inch</option>
                                                        <option value="feet" {{ $barang2->satuan == 'feet' ? 'selected' : '' }}>feet</option>
                                                        <option value="karung" {{ $barang2->satuan == 'karung' ? 'selected' : '' }}>karung</option>
                                                        <option value="ikat" {{ $barang2->satuan == 'ikat' ? 'selected' : '' }}>ikat</option>
                                                        <option value="lembar" {{ $barang2->satuan == 'lembar' ? 'selected' : '' }}>lembar</option>
                                                        <option value="batang" {{ $barang2->satuan == 'batang' ? 'selected' : '' }}>batang</option>
                                                        <option value="biji" {{ $barang2->satuan == 'biji' ? 'selected' : '' }}>biji</option>
                                                        <option value="ekor" {{ $barang2->satuan == 'ekor' ? 'selected' : '' }}>ekor</option>
                                                        <option value="galon" {{ $barang2->satuan == 'galon' ? 'selected' : '' }}>galon</option>
                                                        <option value="tray" {{ $barang2->satuan == 'tray' ? 'selected' : '' }}>tray</option>
                                                        <option value="pail" {{ $barang2->satuan == 'pail' ? 'selected' : '' }}>pail</option>
                                                        <option value="drum" {{ $barang2->satuan == 'drum' ? 'selected' : '' }}>drum</option>
                                                        <option value="bal" {{ $barang2->satuan == 'bal' ? 'selected' : '' }}>bal</option>
                                                    </select>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="fas fa-save me-1"></i>Update
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="modal fade" id="modalHapus{{ $barang2->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-sm">
                                    <form action="{{ route('barang.destroy', $barang2->id) }}" method="POST">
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
                        {{ $barang->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<script>
document.getElementById('kode').addEventListener('keydown', function(e) {

    if (e.key === 'Enter') {
        e.preventDefault();

        let kode = this.value;

        // panggil ajax/fetch di sini
        console.log(kode);

        // contoh fetch data
        /*
        fetch(`/cari?kode=${kode}`)
            .then(response => response.json())
            .then(data => {
                console.log(data);
            });
        */
    }

});
</script>
@endsection