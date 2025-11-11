<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\detail_transaksi;
use App\Models\transaksi;
use App\Models\produk;

class detail_trasaksicontroller extends Controller
{
    /**
     * Display a listing of the resource as a bill.
     */
    public function index()
    {
        $detail_transaksi = detail_transaksi::with('transaksi', 'produk')->get();
        return view('layouts.detail_transakasi.index', compact('detail_transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksis = transaksi::all();
        $produks = produk::all();
        return view('layouts.detail_transakasi.tambah', compact('transaksis', 'produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksis,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:100',
        ]);

        $produk = produk::find($request->id_produk);
        $subtotal = $produk->harga * $request->jumlah;
        if ($request->diskon) {
            $subtotal -= ($subtotal * $request->diskon / 100);
        }

        detail_transaksi::create([
            'id_transaksi' => $request->id_transaksi,
            'id_produk' => $request->id_produk,
            'jumlah' => $request->jumlah,
            'subtotal' => $subtotal,
            'diskon' => $request->diskon ?? 0,
        ]);

        return redirect('/detail_transaksi')->with('success', 'Detail transaksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detail_transaksi = detail_transaksi::with('transaksi', 'produk')->findOrFail($id);
        return view('layouts.detail_transakasi.show', compact('detail_transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detail_transaksi = detail_transaksi::findOrFail($id);
        $transaksis = transaksi::all();
        $produks = produk::all();
        return view('layouts.detail_transakasi.edit', compact('detail_transaksi', 'transaksis', 'produks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksis,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:100',
        ]);

        $detail_transaksi = detail_transaksi::findOrFail($id);
        $produk = produk::find($request->id_produk);
        $subtotal = $produk->harga * $request->jumlah;
        if ($request->diskon) {
            $subtotal -= ($subtotal * $request->diskon / 100);
        }

        $detail_transaksi->update([
            'id_transaksi' => $request->id_transaksi,
            'id_produk' => $request->id_produk,
            'jumlah' => $request->jumlah,
            'subtotal' => $subtotal,
            'diskon' => $request->diskon ?? 0,
        ]);

        return redirect('/detail_transaksi')->with('success', 'Detail transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail_transaksi = detail_transaksi::findOrFail($id);
        $detail_transaksi->delete();
        return redirect('/detail_transaksi')->with('success', 'Detail transaksi berhasil dihapus.');
    }
}
