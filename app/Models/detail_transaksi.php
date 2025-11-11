<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detail_transaksi extends Model
{
    protected $fillable = [
       'id_transaksi',
       'id_produk',
        'jumlah',
        'subtotal',
        'diskon',
    ];

    // Relationships
    public function transaksi()
    {
        return $this->belongsTo(transaksi::class, 'id_transaksi');
    }

    public function produk()
    {
        return $this->belongsTo(produk::class, 'id_produk');
    }
}
