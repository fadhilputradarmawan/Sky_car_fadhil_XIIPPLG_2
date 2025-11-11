@extends('layouts.master')
@section('tittle','transaksi')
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
                     <h3>Detail Transaksi</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <div class="mb-3">
        <label for="id_user" class="form-label">Pembeli</label>
        <input type="text" class="form-control" id="id_user" name="id_user" value="{{ $transaksi->user->name ?? 'N/A' }}" readonly>
    </div>
    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $transaksi->tanggal }}" readonly>
    </div>
    <div class="mb-3">
        <label for="total_harga" class="form-label">Total Harga</label>
        <input type="number" class="form-control" id="total_harga" name="total_harga" value="{{ $transaksi->total_harga }}" readonly>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <input type="text" class="form-control" id="status" name="status" value="{{ $transaksi->status }}" readonly>
    </div>
    <div class="mb-3">
        <label for="diskon" class="form-label">Diskon (%)</label>
        <input type="number" class="form-control" id="diskon" name="diskon" value="{{ $transaksi->diskon }}" readonly>
    </div>
    <div class="mb-3">
        <label for="harga_diskon" class="form-label">Harga Setelah Diskon</label>
        <input type="text" class="form-control" id="harga_diskon" value="Rp {{ number_format($transaksi->getDiscountedPrice(), 0, ',', '.') }}" readonly>
    </div>
    <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    <a href="/transaksi/{{ $transaksi->id }}/edit" class="btn btn-warning">Edit</a>
    <a href="/transaksi/{{ $transaksi->id }}/delete" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">Hapus</a>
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
