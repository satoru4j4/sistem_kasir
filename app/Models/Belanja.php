<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use App\Models\Transaksi;

class Belanja extends Model
{
    protected $table = 'belanja';
    protected $fillable = [
        'kode',
        'tgl_stok',
        'jumlah_belanja',
        'harga_beli',
        'total_belanja',
        'harga_jual',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class,'kode','kode');
    }

    public function ke_transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}   