@extends('layout.style')
@section('title','Data Petugas')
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
                    <h2 class="fw-bold mb-0">Data Petugas</h2>
                    <small class="text-muted">Halaman pengelola akun Petugas</small>
                </div>

                <button class="btn btn-primary shadow-sm"data-bs-toggle="modal"data-bs-target="#modalTambah">
                    <i class="fas fa-user-plus me-2"></i>Tambah Petugas
                </button>
            </div>

            <div class="modal fade" id="modalTambah" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog">
                    <form action="{{ route('petugas.store') }}" method="POST">
                        @csrf
                        @method('POST')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-user-plus me-2"></i>Tambah Petugas
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Petugas</label>
                                    <input type="text" name="nama_petugas" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="Jenis_kelamin" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="laki-laki">Laki-Laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Level Akun</label>
                                    <select class="form-select" name="level" required>
                                        <option value="">-- Pilih Jenis Level --</option>
                                        <option value="admin">Admin</option>
                                        <option value="kasir">Kasir</option>
                                    </select>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan
                                </button>
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Nama Petugas</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Rekrut</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Level Akun</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($petugas as $pet)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pet->username }}</td>
                                    <td>{{ $pet->nama_petugas }}</td>
                                    <td>{{ $pet->alamat }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pet->tgl_rekrut)->translatedFormat('d F Y') }}</td>
                                    <td>{{ $pet->Jenis_kelamin }}</td>
                                    <td>{{ $pet->level }}</td>
                                    <td class="text-center">

                                        <button class="btn btn-sm btn-warning me-1"data-bs-toggle="modal"data-bs-target="#modalEdit{{ $pet->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal"data-bs-target="#modalHapus{{ $pet->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </td>
                                </tr>

                            <div class="modal fade" id="modalEdit{{ $pet->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog">
                                    <form action="{{ route('petugas.update', $pet->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-edit me-2"></i>Edit Petugas
                                                </h5>
                                                <button type="button" class="btn-close"data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" name="username" class="form-control" value="{{ $pet->username }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Nama Petugas</label>
                                                    <input type="text" name="nama_petugas" class="form-control" value="{{ $pet->nama_petugas }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Password Baru</label>
                                                    <input type="password" name="password" class="form-control" >
                                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Konfirmasi Password</label>
                                                    <input type="password" name="password_confirmation" class="form-control" >
                                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                                                </div>


                                                <div class="mb-3">
                                                    <label class="form-label">Alamat</label>
                                                    <input type="text" name="alamat" class="form-control" value="{{ $pet->alamat }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Kelamin</label>
                                                    <select class="form-select" name="Jenis_kelamin">
                                                        <option value="laki-laki" {{ $pet->Jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                                                        <option value="perempuan" {{ $pet->Jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Level Akun</label>
                                                    <select class="form-select" name="level">
                                                        <option value="admin" {{ $pet->level == 'admin' ? 'selected' : '' }}>Admin</option>
                                                        <option value="kasir" {{ $pet->level == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="fas fa-save me-1"></i>Update
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="modal fade" id="modalHapus{{ $pet->id }}" tabindex="-1"  data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-sm">
                                    <form action="{{ route('petugas.destroy', $pet->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">
                                            <div class="modal-body text-center p-4">
                                                <i class="fas fa-exclamation-triangle text-danger fs-1 mb-3"></i>
                                                <p class="mb-3">Yakin ingin menghapus akun ini?</p>

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm"
                                                    data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                                @endforeach
                            </tbody>
                        </table>
                        {{ $petugas->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection