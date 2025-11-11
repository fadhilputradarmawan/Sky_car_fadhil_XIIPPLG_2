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
                     <h3><i class="fas fa-edit"></i> Edit Produk</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <form action="/produk/{{ $produk->id }}/update" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $produk->nama_produk }}" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="{{ $produk->harga }}" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="{{ $produk->stok }}" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" required>{{ $produk->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon (%)</label>
            <input type="number" class="form-control" id="diskon" name="diskon" value="{{ $produk->diskon }}" min="0" max="99" placeholder="Opsional, maks 99%">
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Produk</label>
            @if($produk->gambar)
                <div class="mb-2">
                    <img src="{{ asset('image/' . $produk->gambar) }}" alt="Gambar Produk" style="width: 200px; height: 200px; object-fit: cover;">
                    <p>Gambar saat ini</p>
                </div>
            @else
                <div class="mb-2">
                    <img src="{{ asset('image/nophoto.png') }}" alt="No Photo" style="width: 200px; height: 200px; object-fit: cover;">
                    <p>Belum ada gambar</p>
                </div>
            @endif
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small class="form-text text-muted">Pilih gambar baru jika ingin mengubah (format: JPEG, PNG, JPG, GIF, maksimal 2MB). Jika tidak diisi, gambar tetap sama.</small>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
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
