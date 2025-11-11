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
                     <h3><i class="fas fa-edit"></i> Edit Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <form action="/pesanan/{{ $pesanan->id }}/update" method="POST">
        @csrf
        <div class="mb-3">
            <label for="id_user" class="form-label">User</label>
            <select class="form-control" id="id_user" name="id_user" required>
                <option value="">Pilih User</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $pesanan->id_user == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="id_produk" class="form-label">Produk</label>
            <select class="form-control" id="id_produk" name="id_produk" required>
                <option value="">Pilih Produk</option>
                @foreach ($produks as $produk)
                    <option value="{{ $produk->id }}" {{ $pesanan->id_produk == $produk->id ? 'selected' : '' }}>{{ $produk->nama_produk }} (Stok: {{ $produk->stok }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" value="{{ $pesanan->jumlah }}" min="1" required>
            <div id="stok-warning" class="text-danger mt-1" style="display: none;"></div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<script>
document.getElementById('id_produk').addEventListener('change', function() {
    var produkId = this.value;
    var jumlahInput = document.getElementById('jumlah');
    var warningDiv = document.getElementById('stok-warning');

    if (produkId) {
        // Cari stok dari option yang dipilih
        var selectedOption = this.options[this.selectedIndex];
        var stokText = selectedOption.textContent.match(/Stok: (\d+)/);
        if (stokText) {
            var stok = parseInt(stokText[1]);
            jumlahInput.max = stok;
            jumlahInput.addEventListener('input', function() {
                var jumlah = parseInt(this.value);
                if (jumlah > stok) {
                    warningDiv.textContent = 'Jumlah melebihi stok tersedia (' + stok + ').';
                    warningDiv.style.display = 'block';
                } else {
                    warningDiv.style.display = 'none';
                }
            });
        }
    } else {
        jumlahInput.max = '';
        warningDiv.style.display = 'none';
    }
});

// Trigger change event on page load to set max for current selected produk
document.addEventListener('DOMContentLoaded', function() {
    var produkSelect = document.getElementById('id_produk');
    if (produkSelect.value) {
        produkSelect.dispatchEvent(new Event('change'));
    }
});
</script>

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
