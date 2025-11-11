@extends('layouts.master')
@section('title', 'Edit Detail Transaksi')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-header">
                <h3>Edit Detail Transaksi</h3>
            </div>
            <div class="card-body">
                <form action="/detail_transaksi/{{ $detail_transaksi->id }}/update" method="POST">
                    @csrf
                    @method('POST')
                    <div class="form-group">
                        <label for="id_transaksi">Transaksi</label>
                        <select name="id_transaksi" id="id_transaksi" class="form-control" required>
                            <option value="">Pilih Transaksi</option>
                            @foreach($transaksis as $transaksi)
                                <option value="{{ $transaksi->id }}" {{ $detail_transaksi->id_transaksi == $transaksi->id ? 'selected' : '' }}>
                                    {{ $transaksi->id }} - {{ $transaksi->user->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_produk">Produk</label>
                        <select name="id_produk" id="id_produk" class="form-control" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}" {{ $detail_transaksi->id_produk == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }} - Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1" value="{{ $detail_transaksi->jumlah }}">
                    </div>
                    <div class="form-group">
                        <label for="diskon">Diskon (%)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" min="0" max="100" step="0.01" value="{{ $detail_transaksi->diskon }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="/detail_transaksi" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
