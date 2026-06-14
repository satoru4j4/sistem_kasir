<div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-0">

    <div class="text-center py-4 border-bottom">
        <img src="{{ asset('logotoko.png') }}" alt="Logo Toko" width="70 " class="mb-2">
        <h6 class="fw-bold mb-0">Kasir Toko</h6>
        <small class="text-muted">Kasir Panel</small> <br>
        @if(auth()->check())
            <span class="fw-bold text-muted">{{ auth()->user()->nama_petugas }}</span>
        @else
            <span class="fw-bold text-muted">Guest</span>
        @endif
    </div>

    <ul class="nav flex-column mt-3 px-3">

        <li class="nav-item mb-2">
            <a href="{{ url('/') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-gauge me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ url('/menu_transaksi') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/menu-transaksi*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-money-bill-wave me-2"></i>
                Transaksi
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ url('/transaksi') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/transaksi*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-eye me-2"></i>
                Detail Transaksi
            </a>
        </li>

        @if(auth()->user()->isAdmin())
        <li class="nav-item mb-2">
            <a href="{{ url('/petugas') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/petugas*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-user-gear me-2"></i>
                Daftar Petugas
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ url('/barang') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/barang*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-boxes me-2"></i>
                Data Barang
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ url('/belanja') }}"
                class="nav-link text-white fw-semibold{{ request()->is('/belanja*') ? 'active bg-secondary rounded' : '' }}">
                <i class="fas fa-dolly me-2"></i>
                Data Pembelian
            </a>
        </li>
        @endif

        <li class="nav-item mb-2">
            <a href="{{ url('/logout') }}" class="nav-link text-white">
                <i class="fa-solid fa-right-from-bracket me-2"></i>
                logout
            </a>
        </li>

    </ul>

</div>
