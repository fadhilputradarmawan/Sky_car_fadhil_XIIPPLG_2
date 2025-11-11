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
                     <h3><i class="fas fa-plus"></i> Tambah Transaksi</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
    <form action="/transaksi/simpan" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="id_user" class="form-label">Pembeli</label>
            <select class="form-control" id="id_user" name="id_user" required>
                <option value="">Pilih Pembeli</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" min="1900-01-01" max="2099-12-31" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status" required>
                <option value="">Pilih Status</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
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
