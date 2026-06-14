<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $barang = Barang::when($search, function ($query) use ($search) {
                $query->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('barang', compact('barang','search'));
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
        DB::transaction(function () use ($request) {
        $request->validate([
            'kode' =>'required|unique:barang,kode|min:1',
            'nama_barang' =>'required|string|min:1',
        ]);
        $tambahbarang = new Barang();
        $tambahbarang->kode= $request->kode;
        $tambahbarang->nama_barang=$request->nama_barang;
        $tambahbarang->satuan=$request->satuan;
        $tambahbarang->save();
        
        });
        return redirect('/barang')->with('success','Barang Telah Ditambahkan');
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
        DB::transaction(function () use ($request,$id) {
        $updatebarang=Barang::findOrFail($id);
        $request->validate([
            'nama_barang' =>'required|string|min:1',
        ]);
        $updatebarang->satuan=$request->satuan;
        $updatebarang->nama_barang=$request->nama_barang;
        $updatebarang->save();

        });
        return redirect('/barang')->with('success','Barang Telah Diupdate');    
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hapusbarang=Barang::findOrFail($id);
        $hapusbarang->delete();

        return redirect('/barang')->with('success','Barang Telah Dihapus');
    }
}
