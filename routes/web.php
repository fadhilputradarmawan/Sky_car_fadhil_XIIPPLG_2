<?php
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\produkcontroller;
use App\Http\Controllers\pesanancontroller;
use App\Http\Controllers\transaksicontroller;
use App\Http\Controllers\detail_trasaksicontroller;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\logincontroller;
use Illuminate\Support\Facades\Route;

// Login routes
Route::get('/login', [logincontroller::class, 'showLogin'])->name('login');
Route::post('/login', [logincontroller::class, 'actionLogin']);
Route::get('/logout', [logincontroller::class, 'actionlogout']);

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [dashboardcontroller::class, 'index']);

    Route::get('/user', [usercontroller::class, 'index']);
    Route::get('/user/tambah', [usercontroller::class, 'create']);
    Route::post('/user/simpan', [usercontroller::class, 'store']);
    Route::get('/user/{id}/show', [usercontroller::class, 'show']);
    Route::post('/user/{id}/update', [usercontroller::class, 'update']);
    Route::get('/user/{id}/delete', [usercontroller::class, 'destroy']);

    Route::get('/produk', [produkcontroller::class, 'index']);
    Route::get('/produk/tambah', [produkcontroller::class, 'create']);
    Route::post('/produk/simpan', [produkcontroller::class, 'store']);
    Route::get('/produk/{id}/show', [produkcontroller::class, 'show']);
    Route::get('/produk/{id}/edit', [produkcontroller::class, 'edit']);
    Route::post('/produk/{id}/update', [produkcontroller::class, 'update']);
    Route::get('/produk/{id}/delete', [produkcontroller::class, 'destroy']);

    Route::get('/pesanan', [pesanancontroller::class, 'index']);
    Route::get('/pesanan/tambah', [pesanancontroller::class, 'create']);
    Route::post('/pesanan/simpan', [pesanancontroller::class, 'store']);
    Route::get('/pesanan/{id}/show', [pesanancontroller::class, 'show']);
    Route::get('/pesanan/{id}/edit', [pesanancontroller::class, 'edit']);
    Route::post('/pesanan/{id}/update', [pesanancontroller::class, 'update']);
    Route::get('/pesanan/{id}/delete', [pesanancontroller::class, 'destroy']);

    Route::get('/transaksi', [transaksicontroller::class, 'index']);
    Route::get('/transaksi/tambah', [transaksicontroller::class, 'create']);
    Route::post('/transaksi/simpan', [transaksicontroller::class, 'store']);
    Route::get('/transaksi/{id}/show', [transaksicontroller::class, 'show']);
    Route::get('/transaksi/{id}/edit', [transaksicontroller::class, 'edit']);
    Route::post('/transaksi/{id}/update', [transaksicontroller::class, 'update']);
    Route::get('/transaksi/{id}/delete', [transaksicontroller::class, 'destroy']);

    Route::get('/detail_transaksi', [detail_trasaksicontroller::class, 'index']);
    Route::get('/detail_transaksi/tambah', [detail_trasaksicontroller::class, 'create']);
    Route::post('/detail_transaksi/simpan', [detail_trasaksicontroller::class, 'store']);
    Route::get('/detail_transaksi/{id}/show', [detail_trasaksicontroller::class, 'show']);
    Route::post('/detail_transaksi/{id}/update', [detail_trasaksicontroller::class, 'update']);
    Route::get('/detail_transaksi/{id}/delete', [detail_trasaksicontroller::class, 'destroy']);

});
