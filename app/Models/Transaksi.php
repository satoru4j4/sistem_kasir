<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\User;
use App\Models\DetailTransaksi;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nota',
        'tgl_jual',
        'total_jual',
        'id_petugas',
    ];

    public function ke_barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function ke_belanja()
    {
        return $this->belongsTo(Belanja::class);
    }

    public function ke_petugas()
    {
        return $this->belongsTo(User::class,'id_petugas');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'nota', 'nota');
    }
}
