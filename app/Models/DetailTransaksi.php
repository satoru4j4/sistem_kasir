<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\User;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    protected $fillable = [
        'nota',
        'kode',
        'jumlah',
        'harga_beli',
        'harga_jual',
        'subtotal'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'nota', 'nota');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode', 'kode');
    }
}
