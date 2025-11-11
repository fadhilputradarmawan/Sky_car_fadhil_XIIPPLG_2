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
                        <h3> Data transaksi</h3>
                        <a class="btn btn-primary" href="/transaksi/tambah"><i class="fas fa-plus mr-1"> </i>Tambah</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pembeli</th>
                                    <th>tanggal</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                    <th>Diskon (%)</th>
                                    <th>Harga Diskon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><i class="fas fa-user"></i> {{ $item->user->name ?? 'N/A' }}</td>
                                        <td>{{ $item->tanggal }}</td>
                                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>{{ $item->diskon ?? 0 }}%</td>
                                        <td>Rp {{ number_format($item->getDiscountedPrice(), 0, ',', '.') }}</td>
                                        <td>
                                            <a class="btn btn-info" href="/transaksi/{{ $item->id }}/show"><i class="fas fa-eye mr-1"></i>Show</a>
                                            <a class="btn btn-warning" href="/transaksi/{{ $item->id }}/edit"><i class="fas fa-edit mr-1"></i>Edit</a>
                                              <a class="btn btn-danger" href="/transaksi/{{ $item->id }}/delete"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')"><i class="fas fa-trash mr-1"></i>Hapus</a>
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
