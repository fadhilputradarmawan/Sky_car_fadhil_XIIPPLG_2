<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    protected $fillable = [
       'nama_produk',
       'harga',
        'stok',
        'deskripsi',
        'diskon',
        'gambar',
    ];

    /**
     * Hitung harga setelah diskon.
     * Diskon maksimal 99%, jika null atau 0 maka tidak ada diskon.
     */
    public function getDiscountedPrice()
    {
        if ($this->diskon && $this->diskon > 0 && $this->diskon <= 99) {
            return $this->harga - ($this->harga * $this->diskon / 100);
        }
        return $this->harga;
    }

    // Relationships
    public function pesanans()
    {
        return $this->hasMany(pesanan::class, 'id_produk');
    }

    public function detailTransaksis()
    {
        return $this->hasMany(detail_transaksi::class, 'id_produk');
    }
}
