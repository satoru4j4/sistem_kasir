<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Belanja;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf; 


class BelanjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $kode = Barang::select('kode','nama_barang')->get();

        $belanja = Belanja::with('barang')
            ->when($search, function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('tgl_stok', 'like', "%{$search}%")
                    ->orWhere('jumlah_belanja', 'like', "%{$search}%")
                    ->orWhere('harga_beli', 'like', "%{$search}%")
                    ->orWhere('total_belanja', 'like', "%{$search}%")
                    ->orWhere('harga_jual', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($q) use ($search) {
                        $q->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('satuan', 'like', "%{$search}%");
                    });
            })
            ->paginate(10)
            ->withQueryString();

        return view('belanja', compact('belanja','kode','search'));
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
        //mengamankan data agar tidak mudah bug
        $request->validate([
            'kode' => 'required|exists:barang,kode|unique:belanja,kode',
            'jumlah_belanja' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:1',
            'total_belanja' => 'required|numeric|min:1',
            'harga_jual' => 'required|numeric|min:1',
        ]);
        $tambahbelanja=new Belanja();
        $tambahbelanja->kode=$request->kode;
        $tambahbelanja->tgl_stok=$request->tgl_stok;
        $tambahbelanja->jumlah_belanja=$request->jumlah_belanja;
        $tambahbelanja->harga_beli=$request->harga_beli;
        $tambahbelanja->total_belanja=$request->total_belanja;
        $tambahbelanja->harga_jual=$request->harga_jual;
        $tambahbelanja->save();

        return redirect('/belanja')->with('success','Data Belanja Barang telah ditambahkan');
    }

    public function cari(Request $request)
    {
        $caribarang = Belanja::with('barang')->where('kode', $request->kode)->first();

        if (!$caribarang) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $caribarang
        ]);
    }

    public function exportPdf(Request $request)
    {
        $query = Belanja::with('barang');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tgl_stok', [$request->dari, $request->sampai]);
        }

        $belanja = $query->get();

        $periode = null;
        if ($request->filled('dari') && $request->filled('sampai')) {
            $periode = \Carbon\Carbon::parse($request->dari)->translatedFormat('d F Y')
                    . ' s/d ' .
                    \Carbon\Carbon::parse($request->sampai)->translatedFormat('d F Y');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan_belanja', compact('belanja', 'periode'))
                ->setPaper('a4', 'landscape');

        return $pdf->download('laporan_belanja.pdf');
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
        $updatebelanja=Belanja::findOrFail($id);
        $request->validate([
            'jumlah_belanja' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:1',
            'total_belanja' => 'required|numeric|min:1',
            'harga_jual' => 'required|numeric|min:1',
        ]);
        $updatebelanja->tgl_stok=$request->tgl_stok;
        $updatebelanja->jumlah_belanja=$request->jumlah_belanja;
        $updatebelanja->harga_beli=$request->harga_beli;
        $updatebelanja->total_belanja=$request->total_belanja;
        $updatebelanja->harga_jual=$request->harga_jual;
        $updatebelanja->save();

        return redirect('/belanja')->with('success','Data Belanja Barang telah di Perbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hapusbelanja=Belanja::findOrFail($id);
        $hapusbelanja->delete();

        return redirect('/belanja')->with('success','Data Belanja Telah di Hapus');
    }
}
