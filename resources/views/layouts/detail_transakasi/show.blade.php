@extends('layouts.master')
@section('title', 'Detail Transaksi')
@section('content')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var logoImg = document.querySelector('.logo-lg');
    if (logoImg) {
        logoImg.src = '{{ asset('assets/images/logo-dark.svg') }}';
    }
});
</script>
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-header">
                <h3>Detail Transaksi</h3>
            </div>
            <div class="card-body">
                        <p><strong>ID Transaksi:</strong> {{ $detail_transaksi->id_transaksi }}</p>
                        <p><strong>Tanggal:</strong> {{ $detail_transaksi->transaksi->tanggal ?? 'N/A' }}</p>
                        <p><strong>Pembeli:</strong> {{ $detail_transaksi->transaksi->user->name ?? 'N/A' }}</p>
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Diskon (%)</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $detail_transaksi->produk->nama_produk }}</td>
                                <td>{{ $detail_transaksi->jumlah }}</td>
                                <td>Rp {{ number_format($detail_transaksi->produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $detail_transaksi->diskon }}%</td>
                                <td>Rp {{ number_format($detail_transaksi->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="bill-footer text-center mt-3">
                        <p>Terima kasih atas pembelian Anda!</p>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#printModal">Cetak Struk</button>
                        <a href="/detail_transaksi" class="btn btn-primary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Preview Struk -->
<div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printModalLabel">Preview Struk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                        <p><strong>ID Transaksi:</strong> {{ $detail_transaksi->id_transaksi }}</p>
                        <p><strong>Tanggal:</strong> {{ $detail_transaksi->transaksi->tanggal ?? 'N/A' }}</p>
                        <p><strong>Pembeli:</strong> {{ $detail_transaksi->transaksi->user->name ?? 'N/A' }}</p>
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Diskon (%)</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $detail_transaksi->produk->nama_produk }}</td>
                                <td>{{ $detail_transaksi->jumlah }}</td>
                                <td>Rp {{ number_format($detail_transaksi->produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $detail_transaksi->diskon }}%</td>
                                <td>Rp {{ number_format($detail_transaksi->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="bill-footer text-center mt-3">
                        <p>Terima kasih atas pembelian Anda!</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" onclick="printStruk()">Cetak</button>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
function printStruk() {
    var printContents = document.querySelector('.bill-container-print').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload(); // Reload to restore the page
}
</script>

<style>
@media print {
    .btn, .card-header, .pc-container, .pc-content, .pc-sidebar, .pc-header, .pc-footer, .loader-bg, .modal, .modal-backdrop {
        display: none !important;
    }
    .bill-container-print {
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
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
}
</style>
