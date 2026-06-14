<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\User;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TransaksiController;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Statistik dasar (sudah ada)
        $totalbarang   = Barang::count();
        $totalbelanja  = Belanja::count();
        $totalpetugas  = User::count();
        $totaltransaksi = Transaksi::count();

        // Grafik pembelian per hari
        $grafik = DB::table('transaksi')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_jual) as total')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get();

        $tanggal = $grafik->pluck('tanggal')->toArray();
        $total   = $grafik->pluck('total')->toArray();

        $totalPendapatan = DB::table('transaksi')->sum('total_jual');
        $totalTransaksi  = DB::table('transaksi')->count();
        $totalProduk     = DB::table('barang')->count();

        // RINGKASAN HARI INI 
        $omzetHariIni = Transaksi::whereDate('created_at', today())->sum('total_jual');
        $transaksiHariIni = Transaksi::whereDate('created_at', today())->count();

        // RINGKASAN BULAN INI 
        $omzetBulanIni = Transaksi::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->sum('total_jual');

        $transaksiBulanIni = Transaksi::whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->count();

        // BARANG TERLARIS (Top 5 bulan ini) 
        $barangTerlaris = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.nota', '=', 'transaksi.nota')
            ->join('barang', 'detail_transaksi.kode', '=', 'barang.kode')
            ->whereMonth('transaksi.created_at', now()->month)
            ->whereYear('transaksi.created_at', now()->year)
            ->select(
                'barang.nama_barang',
                'barang.satuan',
                DB::raw('SUM(detail_transaksi.jumlah) as total_terjual')
            )
            ->groupBy('barang.nama_barang', 'barang.satuan')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // STOK MENIPIS (kurang dari 10)
        $stokMenipis = Belanja::where('jumlah_belanja', '<', 10)
                                ->orderBy('jumlah_belanja', 'ASC')
                                ->limit(5)
                                ->get();

         // Cek apakah notifikasi sudah ditampilkan hari ini
        $tampilkanNotifStok = false;
        if ($stokMenipis->isNotEmpty()) {
            $lastShown = session('notif_stok_last_shown');
            
            if (!$lastShown || $lastShown !== now()->format('Y-m-d')) {
                $tampilkanNotifStok = true;
                session(['notif_stok_last_shown' => now()->format('Y-m-d')]);
            }
        }

        // LABA / RUGI BULAN INI
        // Total pendapatan bulan ini
        $pendapatanBulanIni = $omzetBulanIni;

        // Total modal bulan ini -> jumlah terjual x rata-rata harga beli
        $modalBulanIni = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.nota', '=', 'transaksi.nota')
            ->whereMonth('transaksi.created_at', now()->month)
            ->whereYear('transaksi.created_at', now()->year)
            ->select(DB::raw('SUM(detail_transaksi.jumlah * detail_transaksi.harga_beli) as total_modal'))
            ->value('total_modal') ?? 0;

        $labaBulanIni = $pendapatanBulanIni - $modalBulanIni;

        return view('dashboard', compact(
            'tanggal', 'total', 'totalPendapatan',
            'totalTransaksi', 'totalProduk',
            'totalbarang', 'totalbelanja', 'totalpetugas', 'totaltransaksi',
            'omzetHariIni', 'transaksiHariIni',
            'omzetBulanIni', 'transaksiBulanIni',
            'barangTerlaris', 'stokMenipis', 'tampilkanNotifStok',
            'pendapatanBulanIni', 'modalBulanIni', 'labaBulanIni'
        ));
    }

    public function backupDatabase()
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = env('DB_DATABASE');
        $key = 'Tables_in_' . $dbName;

        $sql = "-- Backup Database: {$dbName}\n";
        $sql .= "-- Tanggal: " . now()->format('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$key;

            // Struktur tabel
            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
            $createSql = $createTable->{'Create Table'};

            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createSql . ";\n\n";

            // Isi data
            $rows = DB::table($tableName)->get();

            if ($rows->isNotEmpty()) {
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns = array_keys($rowArray);
                    $values = array_map(function ($value) {
                        if ($value === null) return 'NULL';
                        return "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], $value) . "'";
                    }, array_values($rowArray));

                    $sql .= "INSERT INTO `{$tableName}` (`" . implode('`,`', $columns) . "`) VALUES (" . implode(',', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'backup_' . $dbName . '_' . now()->format('Y-m-d_His') . '.sql';

        return response($sql, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
