@extends('layouts.master')
@section('title', 'Detail Transaksi - Bill')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-header">
                <h3>Detail Transaksi - Bill</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($detail_transaksi->count() > 0)
                    @php
                        $grouped = $detail_transaksi->groupBy('id_transaksi');
                    @endphp

                    @foreach($grouped as $id_transaksi => $details)
                        <div class="bill-container mb-5" style="border: 2px solid #ddd; padding: 20px; border-radius: 10px;">
                            <div class="bill-header text-center mb-4">
                                <h4>Sky Car</h4>
                                <p><strong>ID Transaksi:</strong> {{ $id_transaksi }}</p>
                                <p><strong>Tanggal:</strong> {{ $details->first()->transaksi->tanggal ?? 'N/A' }}</p>
                                <p><strong>Pembeli:</strong> {{ $details->first()->transaksi->user->name ?? 'N/A' }}</p>
                            </div>

                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Diskon (%)</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach($details as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->produk->nama_produk }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                                            <td>{{ $item->diskon }}%</td>
                                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="/detail_transaksi/{{ $item->id }}/show" class="btn btn-info btn-sm">Lihat</a>
                                                <a href="/detail_transaksi/{{ $item->id }}/delete" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
                                            </td>
                                        </tr>
                                        @php $total += $item->subtotal; @endphp
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-right">Total:</th>
                                        <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class="bill-footer text-center mt-3">
                                <p>Terima kasih atas pembelian Anda!</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">Belum ada detail transaksi.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

<style>
@media print {
    .btn, .card-header, .pc-container, .pc-content, .pc-sidebar, .pc-header, .pc-footer, .loader-bg, .navbar-wrapper, .m-header, .navbar-content, .pc-navbar, .pc-item, .pc-link, .pc-micon, .pc-mtext, .pc-arrow, .pc-caption, .pc-submenu, .pc-hasmenu, .b-brand, .img-fluid, .logo-lg, .alert, .card-body, .card {
        display: none !important;
    }
    .bill-container {
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        page-break-inside: avoid;
    }
    body {
        font-size: 12px;
        margin: 0;
        padding: 0;
    }
    .bill-header h4 {
        margin-bottom: 10px;
    }
    .table {
        margin-bottom: 10px;
    }
    .bill-footer p {
        margin: 0;
    }
    .bill-footer {
        page-break-inside: avoid;
    }
}
</style>
