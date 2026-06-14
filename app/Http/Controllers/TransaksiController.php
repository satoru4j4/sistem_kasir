<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\User;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\KaryawanController;

class TransaksiController extends Controller
{
    public function lihat($nota)
    {
    $transaksi = Transaksi::with(['details.barang'])->where('nota', $nota)->firstOrFail();
    
    return view('lihat', compact('transaksi'));
    }
    public function buatNota()
    {
        // membungkus data di dalam db dan menjaga konsistensi data
        return DB::transaction(function () {

            //ambil tanggal hari ini
            $today = Carbon::today();

            //ambil data transaksi hari ini
            //lockForUpdate mengunci baris data agar transaksi lain tidak bisa membaca sebelum selesai (menghindari bug)
            $last = Transaksi::whereDate('created_at', $today)->lockForUpdate()->latest()->first();

            //ambil data transaksi di atas, lalu ambil 3 digit angka terakhir, lalu di ubah ke integer
            $lastNumber = $last ? (int) substr($last->nota, -3) : 0;

            // tambah (+1) lalu format menajdi 3 digit
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

            //gabungkan kembali tanggal dengan nomor 
            return $today->format('Ymd') . '-' . $newNumber;
        });
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $data_transaksi = Transaksi::with(['ke_petugas', 'ke_barang', 'ke_belanja'])
            ->when($search, function ($query) use ($search) {
                $query->where('nota', 'like', "%{$search}%")
                    ->orWhere('tgl_jual', 'like', "%{$search}%")
                    ->orWhere('total_jual', 'like', "%{$search}%")
                    ->orWhereHas('ke_petugas', function ($q) use ($search) {
                        $q->where('nama_petugas', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi', compact('data_transaksi','search'));
    }
    
    public function menu_transaksi()
    {
        return view('menu_transaksi');
    }

    public function exportPdf($nota)
    {
        $transaksi = Transaksi::with(['details.barang', 'ke_petugas'])
                        ->where('nota', $nota)
                        ->firstOrFail();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan_detail_transaksi', compact('transaksi'))
                ->setPaper('a4', 'portrait');

        return $pdf->download('transaksi_'.$transaksi->nota.'.pdf');
    }

    public function exportPdfAll(Request $request)
    {
        $query = Transaksi::with('ke_petugas');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tgl_jual', [$request->dari, $request->sampai]);
        }

        $data_transaksi = $query->get();

        $periode = null;
        if ($request->filled('dari') && $request->filled('sampai')) {
            $periode = \Carbon\Carbon::parse($request->dari)->translatedFormat('d F Y')
                    . ' s/d ' .
                    \Carbon\Carbon::parse($request->sampai)->translatedFormat('d F Y');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan_transaksi', compact('data_transaksi', 'periode'))
                ->setPaper('a4', 'landscape');

        return $pdf->download('laporan_transaksi.pdf');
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
        $request->validate([
            'items' => 'required|array|min:1'
        ]);

        // simpan hasil transaction
        $result = DB::transaction(function () use ($request) {

            $kodeList = collect($request->items)->pluck('kode');

            $barangMap = Barang::whereIn('kode', $kodeList)->get()->keyBy('kode');

            $belanjaMap = Belanja::whereIn('kode', $kodeList) ->get() ->keyBy('kode');

            // buat nota unik   
            $nota = $this->buatNota();

            // simpan transaksi
            $transaksi = Transaksi::create([
                'nota' => $nota,
                'tgl_jual' => now(),
                'total_jual' => 0,
                'id_petugas' => auth()->id(),
            ]);

            $total = 0;

            $detailItems = [];

            foreach ($request->items as $item) {

                $kode = trim($item['kode']);

                $barang = $barangMap[$kode] ?? null;
                $belanja = $belanjaMap[$kode] ?? null;

                if (!$barang || !$belanja) {
                    return [
                        'success' => false,
                        'message' => 'Data tidak lengkap untuk kode: ' . $kode
                    ];
                }

                // stok dari belanja
                $stok = (int) $belanja->jumlah_belanja;

                $jumlah = (int) $item['jumlah'];

                if ($stok < $jumlah) {
                    return [
                        'success' => false,
                        'message' => 'Stok tidak cukup: ' . $barang->nama_barang .
                                    ' | stok: ' . $stok .
                                    ' | diminta: ' . $jumlah
                    ];
                }

                // harga dari belanja
                $harga = (int) $belanja->harga_jual;
                $hargaBeli = (int) $belanja->harga_beli;

                $subtotal = $harga * $jumlah;

                DetailTransaksi::create([
                    'nota' => $nota,
                    'kode' => $kode,
                    'jumlah' => $jumlah,
                    'harga_jual' => $harga,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal
                ]);

                // update stok di belanja
                $belanja->decrement('jumlah_belanja', $jumlah);

                $total += $subtotal;

                // response frontend
                $detailItems[] = [
                    'kode' => $kode,
                    'nama_barang' => $barang->nama_barang,
                    'jumlah' => $jumlah,
                    'satuan' => $barang->satuan,
                    'harga_jual' => $harga,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal
                ];
            }

            // update transaksi
            $transaksi->total_jual = $total;
            $transaksi->save();

            // return transaction result
            return [
                'success' => true,
                'nota' => $nota,
                'nama_petugas' => auth()->user()->nama_petugas,
                'total_jual' => $total,
                'data' => [
                    'detail' => $detailItems
                ]
            ];
        });

        // return json ke frontend
        return response()->json($result);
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
