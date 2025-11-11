@extends('layouts.master')
@section('tittle','pesanan')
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
                     <h3><i class="fas fa-eye"></i> Detail Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <div class="mb-3">
        <label class="form-label">User:</label>
        <p>{{ $pesanan->user->name }}</p>
    </div>
    <div class="mb-3">
        <label class="form-label">Produk:</label>
        <p>{{ $pesanan->produk->nama_produk }}</p>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah:</label>
        <p>{{ $pesanan->jumlah }}</p>
    </div>
    <a href="/pesanan" class="btn btn-secondary">Kembali</a>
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
