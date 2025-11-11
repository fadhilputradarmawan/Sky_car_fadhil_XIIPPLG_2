@extends('layouts.master')
@section('tittle','produk')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                     <h3>Detail Produk</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <div class="mb-3">
        <label for="nama_produk" class="form-label">Nama Produk</label>
        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $produk->nama_produk }}" readonly>
    </div>
    <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" class="form-control" id="harga" name="harga" value="{{ $produk->harga }}" readonly>
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" class="form-control" id="stok" name="stok" value="{{ $produk->stok }}" readonly>
    </div>
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" readonly>{{ $produk->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label for="diskon" class="form-label">Diskon (%)</label>
        <input type="number" class="form-control" id="diskon" name="diskon" value="{{ $produk->diskon }}" readonly>
    </div>
    <div class="mb-3">
        <label for="gambar" class="form-label">Gambar Produk</label>
        <div>
            @if($produk->gambar)
                <img src="{{ asset('image/' . $produk->gambar) }}" alt="Gambar Produk" style="width: 300px; height: 300px; object-fit: cover;">
            @else
                <img src="{{ asset('image/nophoto.png') }}" alt="No Photo" style="width: 300px; height: 300px; object-fit: cover;">
            @endif
        </div>
    </div>
    <a href="/produk" class="btn btn-secondary">Kembali</a>
    <a href="/produk/{{ $produk->id }}/edit" class="btn btn-warning">Edit</a>
    <a href="/produk/{{ $produk->id }}/delete" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
</div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

            </div>
        </div>
    </div>
</div>

@endsection
