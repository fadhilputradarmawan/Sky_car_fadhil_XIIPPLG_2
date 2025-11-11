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
                        <h3> Data Produk</h3>
                        <a class="btn btn-primary" href="/produk/tambah"><i class="fas fa-plus mr-1"> </i>Tambah</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Deskripsi</th>
                                    <th>Diskon (%)</th>
                                    <th>Harga Diskon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($item->gambar)
                                                <img src="{{ asset('image/' . $item->gambar) }}" alt="Gambar Produk" style="width: 75%; max-width:75px height: auto; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('image/nophoto.png') }}" alt="No Photo" style="width:75%; height: max-width:75px auto; object-fit: cover;">
                                            @endif
                                        </td>
                                        <td>{{ $item->nama_produk }}</td>
                                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td>{{ $item->stok }}</td>
                                        <td>{{ $item->deskripsi }}</td>
                                        <td>{{ $item->diskon ?? 0 }}%</td>
                                        <td>Rp {{ number_format($item->getDiscountedPrice(), 0, ',', '.') }}</td>
                                        <td>
                                            <a class="btn btn-warning" href="/produk/{{ $item->id }}/edit"><i class="fas fa-edit mr-1"></i>Edit</a>
                                              <a class="btn btn-danger" href="#"
                                                onclick="return confirmDelete('/produk/{{$item->id}}/delete', event)"><i class="fas fa-trash mr-1"></i>Hapus</a>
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
