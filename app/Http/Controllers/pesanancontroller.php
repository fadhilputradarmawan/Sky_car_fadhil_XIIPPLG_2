<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pesanan;
use App\Models\User;
use App\Models\produk;

class pesanancontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanan = pesanan::with('user', 'produk')->get();
        return view('layouts.pesanan.index', compact('pesanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $produks = produk::all();
        return view('layouts.pesanan.tambah', compact('users', 'produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = produk::findOrFail($request->id_produk);

        // Cek apakah stok cukup
        if ($produk->stok < $request->jumlah) {
            return redirect()->back()->withErrors(['jumlah' => 'Stok produk tidak cukup. Stok tersedia: ' . $produk->stok]);
        }

        // Kurangi stok produk
        $produk->decrement('stok', $request->jumlah);

        pesanan::create($request->all());
        return redirect('/pesanan')->with('success', 'Pesanan berhasil ditambahkan dan stok produk dikurangi');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pesanan = pesanan::with('user', 'produk')->findOrFail($id);
        return view('layouts.pesanan.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pesanan = pesanan::findOrFail($id);
        $users = User::all();
        $produks = produk::all();
        return view('layouts.pesanan.edit', compact('pesanan', 'users', 'produks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $pesanan = pesanan::findOrFail($id);
        $produk = produk::findOrFail($request->id_produk);

        // Hitung selisih jumlah
        $selisih = $request->jumlah - $pesanan->jumlah;

        // Jika jumlah bertambah, cek stok cukup
        if ($selisih > 0 && $produk->stok < $selisih) {
            return redirect()->back()->withErrors(['jumlah' => 'Stok produk tidak cukup. Stok tersedia: ' . $produk->stok]);
        }

        // Update stok produk
        if ($selisih > 0) {
            $produk->decrement('stok', $selisih);
        } elseif ($selisih < 0) {
            $produk->increment('stok', abs($selisih));
        }

        $pesanan->update($request->all());
        return redirect('/pesanan')->with('success', 'Pesanan berhasil diupdate dan stok produk disesuaikan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pesanan = pesanan::findOrFail($id);
        $produk = $pesanan->produk;

        // Kembalikan stok produk
        $produk->increment('stok', $pesanan->jumlah);

        $pesanan->delete();
        return redirect('/pesanan')->with('success', 'Pesanan berhasil dihapus dan stok produk dikembalikan');
    }
}
