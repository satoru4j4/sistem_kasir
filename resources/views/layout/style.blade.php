<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Kasir')</title>

    <link rel="stylesheet" href="{{ asset('select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sweetalert2.min.css') }}">

    <!-- CSRF Laravel -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">

    <style>
        .body-login {
            background-color: #0f0f0f;
            height: 100vh;
        }

        .login-card {
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(255,255,255,0.05);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: black;
        }

        .btn-dark {
            background-color: black;
            border: none;
        }

        .btn-dark:hover {
            background-color: #333;
        }

        table td, table th {
            white-space: normal !important;
            word-wrap: break-word;
            vertical-align: middle;
        }

        .table-belanja td {
            max-width: 150px; /* batas lebar biar turun ke bawah */
        }

        .table th {
            white-space: nowrap;
        }
    </style>

    <script src="{{ asset('jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('sweetalert2.min.js') }}"></script>
    <script src="{{ asset('chart.min.js') }}"></script>
</head>

<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <small>&copy; {{ date('Y') }} Kasir | Created by Satoru From RPL SMK BHINUS</small>
    </footer>

<script>

$(document).ready(function () {
    // Inisialisasi select2 setiap kali modal ditampilkan
    $(document).on('shown.bs.modal', '.modal', function () {
        var modal = $(this);

        modal.find('.select-satuan').each(function () {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: "Pilih Satuan",
                    width: '100%',
                    dropdownParent: modal
                });
            }
        });

        modal.find('.select-kode').each(function () {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: "Cari Kode Barang",
                    width: '100%',
                    dropdownParent: modal,
                    allowClear: true
                });
            }
        });
    });

    // Bersihkan select2 saat modal ditutup, biar gak konflik pas dibuka lagi
    $(document).on('hidden.bs.modal', '.modal', function () {
        var modal = $(this);
        modal.find('.select-satuan, .select-kode').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
    });
});

</script>
</body>
</html>