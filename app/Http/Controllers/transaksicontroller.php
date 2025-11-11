<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use App\Models\User;
use App\Models\pesanan;
use App\Models\detail_transaksi;

class transaksicontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = transaksi::with('user')->get();
        return view('layouts.transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('layouts.transaksi.tambah', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'tanggal' => 'required|date|after:1900-01-01|before:2100-01-01',
            'status' => 'required|string',
        ]);

        // Ambil pesanan yang belum ada transaksi untuk user ini
        $pesananBelumTransaksi = pesanan::where('id_user', $request->id_user)
            ->whereNull('id_transaksi')
            ->with('produk')
            ->get();

        if ($pesananBelumTransaksi->isEmpty()) {
            return redirect()->back()->withErrors(['id_user' => 'Tidak ada pesanan yang belum ada transaksi untuk user ini.']);
        }

        // Hitung total harga dari pesanan
        $total_harga = 0;
        foreach ($pesananBelumTransaksi as $pesanan) {
            $hargaProduk = $pesanan->produk->getDiscountedPrice();
            $total_harga += $hargaProduk * $pesanan->jumlah;
        }

        // Hitung diskon otomatis berdasarkan total harga
        $diskon = 0;
        if ($total_harga >= 1000000) {
            $diskon = 10; // Diskon 10% untuk total >= 1jt
        } elseif ($total_harga >= 500000) {
            $diskon = 5; // Diskon 5% untuk total >= 500rb
        }

        // Buat transaksi
        $transaksi = transaksi::create([
            'id_user' => $request->id_user,
            'tanggal' => $request->tanggal,
            'total_harga' => $total_harga,
            'status' => $request->status,
            'diskon' => $diskon,
        ]);

        // Assign transaksi ke pesanan
        foreach ($pesananBelumTransaksi as $pesanan) {
            $pesanan->update(['id_transaksi' => $transaksi->id]);

            // Buat detail_transaksi otomatis
            $hargaProduk = $pesanan->produk->getDiscountedPrice();
            $subtotal = $hargaProduk * $pesanan->jumlah;

            detail_transaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_produk' => $pesanan->id_produk,
                'jumlah' => $pesanan->jumlah,
                'subtotal' => $subtotal,
                'diskon' => $pesanan->produk->diskon ?? 0,
            ]);
        }

        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan dan pesanan telah di-assign');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = transaksi::with('user')->findOrFail($id);
        return view('layouts.transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = transaksi::findOrFail($id);
        $users = User::all();
        return view('layouts.transaksi.edit', compact('transaksi', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'tanggal' => 'required|date|after:1900-01-01|before:2100-01-01',
            'status' => 'required|string',
        ]);

        $transaksi = transaksi::findOrFail($id);

        // Jika user berubah, cek pesanan baru
        if ($transaksi->id_user != $request->id_user) {
            // Hapus detail_transaksi lama
            detail_transaksi::where('id_transaksi', $transaksi->id)->delete();

            // Reset pesanan lama
            pesanan::where('id_transaksi', $transaksi->id)->update(['id_transaksi' => null]);

            // Ambil pesanan baru yang belum ada transaksi
            $pesananBelumTransaksi = pesanan::where('id_user', $request->id_user)
                ->whereNull('id_transaksi')
                ->with('produk')
                ->get();

            if ($pesananBelumTransaksi->isEmpty()) {
                return redirect()->back()->withErrors(['id_user' => 'Tidak ada pesanan yang belum ada transaksi untuk user ini.']);
            }

            // Hitung total harga baru
            $total_harga = 0;
            foreach ($pesananBelumTransaksi as $pesanan) {
                $hargaProduk = $pesanan->produk->getDiscountedPrice();
                $total_harga += $hargaProduk * $pesanan->jumlah;
            }

            // Hitung diskon otomatis berdasarkan total harga
            $diskon = 0;
            if ($total_harga >= 1000000) {
                $diskon = 10; // Diskon 10% untuk total >= 1jt
            } elseif ($total_harga >= 500000) {
                $diskon = 5; // Diskon 5% untuk total >= 500rb
            }

            // Update transaksi
            $transaksi->update([
                'id_user' => $request->id_user,
                'tanggal' => $request->tanggal,
                'total_harga' => $total_harga,
                'status' => $request->status,
                'diskon' => $diskon,
            ]);

            // Assign transaksi ke pesanan baru
            foreach ($pesananBelumTransaksi as $pesanan) {
                $pesanan->update(['id_transaksi' => $transaksi->id]);

                // Buat detail_transaksi otomatis
                $hargaProduk = $pesanan->produk->getDiscountedPrice();
                $subtotal = $hargaProduk * $pesanan->jumlah;

                detail_transaksi::create([
                    'id_transaksi' => $transaksi->id,
                    'id_produk' => $pesanan->id_produk,
                    'jumlah' => $pesanan->jumlah,
                    'subtotal' => $subtotal,
                    'diskon' => $pesanan->produk->diskon ?? 0,
                ]);
            }
        } else {
            // Jika user sama, hanya update field lain
            $transaksi->update([
                'tanggal' => $request->tanggal,
                'status' => $request->status,
            ]);
        }

        return redirect('/transaksi')->with('success', 'Transaksi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = transaksi::findOrFail($id);

        // Hapus detail_transaksi terkait
        detail_transaksi::where('id_transaksi', $transaksi->id)->delete();

        // Reset id_transaksi pada pesanan terkait
        pesanan::where('id_transaksi', $transaksi->id)->update(['id_transaksi' => null]);

        // Hapus transaksi
        $transaksi->delete();

        return redirect('/transaksi')->with('success', 'Transaksi berhasil dihapus');
    }
}
