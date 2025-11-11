<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
     protected $fillable = [
       'id_user',
       'tanggal',
        'total_harga',
        'status',
        'diskon',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function pesanans()
    {
        return $this->hasMany(pesanan::class, 'id_transaksi');
    }

    public function detailTransaksis()
    {
        return $this->hasMany(detail_transaksi::class, 'id_transaksi');
    }

    /**
     * Hitung total harga setelah diskon.
     * Diskon maksimal 99%, jika null atau 0 maka tidak ada diskon.
     */
    public function getDiscountedPrice()
    {
        if ($this->diskon && $this->diskon > 0 && $this->diskon <= 99) {
            return $this->total_harga - ($this->total_harga * $this->diskon / 100);
        }
        return $this->total_harga;
    }
}
