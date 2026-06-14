<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Belanja;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes;

    protected $table = 'barang';
    protected $fillable = [
        'kode',
        'nama_barang',
        'satuan',
    ];

    public function belanja()
    {
        return $this->hasMany(Belanja::class, 'kode','kode');
    }

    public function ke_transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'kode', 'kode');
    }
}
