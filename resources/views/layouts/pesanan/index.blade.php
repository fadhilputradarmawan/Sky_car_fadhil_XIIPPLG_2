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
                        <h3><i class="fa-solid fa-basket-shopping"></i> Data Pesanan</h3>
                        <a class="btn btn-primary" href="/pesanan/tambah"><i class="fas fa-plus mr-1"></i>Tambah</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name Pembeli</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanan as $pesanan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pesanan->user->name }}</td>
                                        <td>{{ $pesanan->produk->nama_produk }}</td>
                                        <td>{{ $pesanan->jumlah }}</td>
                                        <td>
                                            <a class="btn btn-info" href="/pesanan/{{$pesanan->id}}/show"><i class="fas fa-eye mr-1"></i>Show</a>
                                            <a class="btn btn-warning" href="/pesanan/{{$pesanan->id}}/edit"><i class="fas fa-edit mr-1"></i>Edit</a>
                                            <a class="btn btn-danger" href="#"
                                                onclick="return confirmDelete('/pesanan/{{$pesanan->id}}/delete', event)"><i class="fas fa-trash mr-1"></i>Hapus</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
