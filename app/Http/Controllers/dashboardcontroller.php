<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\produk;
use App\Models\transaksi;
use App\Models\pesanan;
use App\Models\detail_transaksi;

class dashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data untuk dashboard
        $totalUsers = User::count();
        $totalProducts = produk::count();
        $totalTransactions = transaksi::count();
        $totalOrders = pesanan::count();

        // Total penjualan (sum dari total_harga transaksi yang completed)
        $totalSales = transaksi::where('status', 'completed')->sum('total_harga');

        // Total produk terjual (sum dari jumlah di detail_transaksi)
        $totalProductsSold = detail_transaksi::sum('jumlah');

        // Data pendapatan bulanan untuk chart (12 bulan terakhir)
        $monthlyRevenue = transaksi::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_harga) as revenue')
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT),
                    'revenue' => $item->revenue
                ];
            });

        // Data pendapatan harian untuk chart visitor (30 hari terakhir)
        $dailyRevenue = transaksi::selectRaw('DATE(created_at) as date, SUM(total_harga) as revenue')
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'revenue' => $item->revenue
                ];
            });

        // Data pendapatan mingguan untuk chart visitor (12 minggu terakhir)
        $weeklyRevenue = transaksi::selectRaw('YEAR(created_at) as year, WEEK(created_at) as week, SUM(total_harga) as revenue')
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subWeeks(12))
            ->groupBy('year', 'week')
            ->orderBy('year', 'asc')
            ->orderBy('week', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'week' => 'Week ' . $item->week . ' ' . $item->year,
                    'revenue' => $item->revenue
                ];
            });

        // Transaksi terbaru (5 terakhir)
        $recentTransactions = transaksi::with(['user', 'detailTransaksis.produk'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Pesanan terbaru (5 terakhir)
        $recentOrders = pesanan::with(['user', 'produk'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('home.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalTransactions',
            'totalOrders',
            'totalSales',
            'totalProductsSold',
            'monthlyRevenue',
            'dailyRevenue',
            'weeklyRevenue',
            'recentTransactions',
            'recentOrders'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
