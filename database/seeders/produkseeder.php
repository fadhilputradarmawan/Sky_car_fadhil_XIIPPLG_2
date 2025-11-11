<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\produk;

class produkseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        produk::create([
            'nama_produk' => 'Nami Figure Lady One Piece The Grandline',
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Figure Nami dari One Piece, tema Grandline Lady.',
            'diskon' => 0,
            'gambar' => '1762762126_Nami Figure Lady One Piece The Grandline.jpg',
        ]);
    }
}
