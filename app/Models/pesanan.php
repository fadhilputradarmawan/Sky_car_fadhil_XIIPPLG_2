<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pesanan extends Model
{
     protected $fillable = [
    'id_user',
    'id_produk',
    'jumlah',
    'id_transaksi',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function produk()
    {
        return $this->belongsTo(produk::class, 'id_produk');
    }

    public function transaksi()
    {
        return $this->belongsTo(transaksi::class, 'id_transaksi');
    }
}
