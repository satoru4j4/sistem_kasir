@extends('layout.style')
@section('title','Menu Transaksi')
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
                    <h2 class="fw-bold mb-0">Menu Transaksi Pembelian</h2>
                </div>
            </div>

        <div class="container py-4">
            <div class="card shadow-sm border-0">

                <div class="card-body">
                    <!-- INPUT BARCODE -->
                    <div class="row g-2 mb-4">
                        <div class="col-md-9">
                            <input type="text" id="kode" class="form-control" placeholder="Scan Kode Barang" autofocus>
                            <script>
                            document.getElementById("kode").addEventListener("keydown", function(e) {
                                if (e.key === "Enter") {
                                    handleScan()
                                }
                            })
                            </script>
                        </div>

                        <div class="col-md-3 d-grid">
                            <button class="btn btn-primary" onclick="handleScan()">Scan</button>
                        </div>
                    </div>

                    <!-- TABLE Keranjang -->
                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th width="90">Jumlah</th>
                                    <th width="90">Satuan</th>
                                    <th width="150">Harga</th>
                                    <th width="150">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody id="table">
                                <!-- Data dari JS -->
                            </tbody>

                        </table>

                    </div>

                    <!-- TOTAL -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h4 class="mb-0">
                            Total :<span class="fw-bold text-primary"> 
                                Rp <span id="total">0</span>
                            </span>
                        </h4>

                        <!-- BUTTON CONFIRM -->
                        <button class="btn btn-success px-4" onclick="confirmTransaksi(this)">
                            Confirm Transaksi
                        </button>
                    </div>

                </div>
            </div>

        </div>

        </div>
    </div>
</div>

<script>
    let keranjang = []

    function rupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka)
    }

    //ambil data dengan scan, kirim ke fungsi scan kode
    function handleScan() {

    // ambil nilai dari input HTML
    let kode = document.getElementById("kode").value

    // kirim ke fungsi utama
    scanBarang(kode)

    // kosongkan input setelah scan
    document.getElementById("kode").value = ""
    }

    async function scanBarang(kode) {

        // validasi input kosong
        if (!kode.trim()) {
            alert("Kode barang kosong")
            return
        }

        try {

            let token = document.querySelector('meta[name="csrf-token"]').content

            const baseUrl = document.querySelector('meta[name="base-url"]').content

            let res = await fetch(`${baseUrl}/cari_barang`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ kode })
            })

            let text = await res.text()
            console.log(text)
            let result = JSON.parse(text)


            if (!res.ok || !result.success) {
                alert(result.message || "Barang tidak ditemukan")
                return
            }

            // masukkan ke cart
            tambahKeCart(result.data)

        } catch (error) {
            console.log(error)
            alert("Terjadi kesalahan server (scan barang)")
        }
    }

        function tambahKeCart(barang) {
        // validasi data masuk
        if (!barang || !barang.kode) {
            alert("Data barang tidak valid")
            return
        }

        //cari barang di keranjang berdasarkan kode. find() = mencari 1 data pertama yang cocok
        let item = keranjang.find(i => i.kode === barang.kode)

        if (item) {
            //jika barang sudah ada hanya tambah jumlah
            item.jumlah += 1
        } else {
            //jika barang belum ada tambahkan sebagai item baru
            keranjang.push({
                kode: barang.kode,
                nama_barang: barang.barang ? barang.barang.nama_barang : 'Nama tidak ada',
                harga_jual: barang.harga_jual,
                satuan: barang.barang ? barang.barang.satuan : 'Satuan tidak ada',
                jumlah: 1
            })
        }
        // update tampilan
        tampilkanCart()
        }


        function tampilkanCart() {

        let table = document.getElementById("table")
        table.innerHTML = ""   // reset isi tabel

        let total = 0

        //forEach = loop semua item di cart
        keranjang.forEach((item, index) => {

            // hitung subtotal
            let subtotal = item.jumlah * item.harga_jual

            // tambah ke total
            total += subtotal

            // tampilkan ke tabel
            table.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.kode}</td>
                    <td>${item.nama_barang}</td>
                    <td>${item.jumlah}</td>
                    <td>${item.satuan}</td>
                    <td>
                        Rp ${rupiah(item.harga_jual)}
                    </td>
                    <td>
                        Rp ${rupiah(subtotal)}
                    </td>
                </tr>
            `
        })

        // tampilkan total ke HTML
        document.getElementById("total").innerText = rupiah(total)
        }

    async function confirmTransaksi(button) {

        // validasi cart kosong
        if (keranjang.length === 0) {
            alert("Keranjang masih kosong")
            return
        }

        // disable tombol
        button.disabled = true
        button.innerText = "Processing..."

        try {

            // ambil csrf token
            const tokenElement = document.querySelector('meta[name="csrf-token"]')

            if (!tokenElement) {
                alert("CSRF Token tidak ditemukan")
                return
            }

            // ambil base url
            const baseUrlElement = document.querySelector('meta[name="base-url"]')

            if (!baseUrlElement) {
                alert("Base URL tidak ditemukan")
                return
            }

            const token = tokenElement.content
            const baseUrl = baseUrlElement.content

            // request transaksi
            const response = await fetch(`${baseUrl}/transaksi`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    items: keranjang
                })
            })

            // ambil response text
            const text = await response.text()

            // debug backend
            console.log(text)

            // validasi response kosong
            if (!text.trim()) {
                alert("Response backend kosong")
                return
            }

            let result

            try {

                result = JSON.parse(text)

            } catch (e) {

                console.error(e)
                alert("Response backend bukan JSON")
                return

            }

            // transaksi berhasil
            if (response.ok && result.success) {

                // print nota
                buatNota(result)

                // reset keranjang
                keranjang = []

                // refresh cart
                tampilkanCart()

                alert("Transaksi berhasil")

            } else {

                alert(result.message || "Transaksi gagal")

            }

        } catch (error) {

            console.error(error)
            alert("Terjadi kesalahan server")

        } finally {

            // aktifkan tombol lagi
            button.disabled = false
            button.innerText = "Confirm Transaksi"

        }
    }
        function buatNota(result) {
        let win = window.open('', '', 'width=400,height=600')
        if (!win) {
            alert("Popup diblok browser")
            return
        }
        // html nota
        let html = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Nota</title>
            <style>
                @page {
                    size: 80mm auto;  /* ganti 58mm jika printer 58mm */
                    margin: 0;
                }
                body{
                    font-family: monospace;
                    width: 80mm;      /* samakan dengan @page size */
                    margin: 0;
                    padding: 5px;
                    font-size: 12px;
                }
                .center{ text-align: center; }
                .line{ border-top: 1px dashed black; margin: 6px 0; }
                .item{ margin-bottom: 6px; }
                .between{ display: flex; justify-content: space-between; }
                .total{ font-size: 14px; font-weight: bold; }
                .footer{ text-align: center; margin-top: 10px; font-size: 11px; }
            </style>
        </head>

        <body>

            <div class="center">
                <h2 style="margin:0;">TOKO KASIR</h2>

                <small>
                    Petugas : ${result.nama_petugas}
                </small>

                <br><br>

                <small>
                    Nota : ${result.nota}
                </small>

                <br>

                <small>
                    ${new Date().toLocaleString()}
                </small>
            </div>

            <div class="line"></div>
        `
        // total nota
        let total = 0

        // loop detail transaksi
        result.data.detail.forEach(item => {

            total += item.subtotal

            html += `
                <div class="item">

                    <div>
                        <strong>${item.nama_barang}</strong>
                    </div>

                    <div class="between">
                        <span>
                            ${item.jumlah} ${item.satuan} x Rp ${rupiah(item.harga_jual)}
                        </span>

                        <span>
                            Rp ${rupiah(item.subtotal)}
                        </span>
                    </div>

                </div>
            `
        })

        // total akhir
        html += `
            <div class="line"></div>

            <div class="between total">
                <span>Total</span>
                <span>Rp ${rupiah(total)}</span>
            </div>

            <div class="line"></div>

            <div class="footer">
                Terima Kasih <br>
                Selamat Berbelanja
            </div>

        </body>
        </html>
        `
        // tulis html ke window
        win.document.write(html)
        win.document.close()  // pastikan dokumen selesai ditulis

        win.onload = function() {
            win.focus()
            win.print()
        }

        // tutup window setelah print selesai/dibatalkan
        win.onafterprint = function() {
            win.close()
        }
    }   
</script>
@endsection