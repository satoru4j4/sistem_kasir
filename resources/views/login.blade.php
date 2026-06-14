@extends('layout.style')
@section('title','Login')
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

@if(session('false'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: "{{ session('false') }}"
});
</script>
@endif

<div class="container-fluid">
    <div class="row g-0">
        <div class="body-login d-flex justify-content-center align-items-center">

            <div class="card login-card p-4" style="width: 350px;">

                <div class="text-center mb-4">
                    <i class="fas fa-cash-register fa-2x mb-2"></i>
                    <h4 class="fw-bold">Karyawan Login</h4>
                </div>

                <form method="POST" action="{{ url('/proseslogin') }}">
                    @csrf
                    @method('POST')

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="fas fa-right-to-bracket me-1"></i> Login
                    </button>
                </form>

            </div>

        </div>

    </div>
@endsection