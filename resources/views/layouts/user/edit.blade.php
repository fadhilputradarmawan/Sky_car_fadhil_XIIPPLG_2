@extends('layouts.master')
@section('tittle','user')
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
                        <h3>Halaman Edit Data Pembeli</h3>
                    </div>
                    <div class="card-body">
                        <div class="card-header">

    <a class="btn btn-warning" href="/user"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
</div>

<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/user/{{ $user->id }}/update" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Pembeli</label>
            <input
                type="text"
                class="form-control"
                name="name"
                id="name"
                value="{{ $user->name }}"
                aria-describedby="helpId"
                placeholder=""
                required>
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                name="email"
                id="email"
                value="{{ $user->email }}"
                aria-describedby="helpId"
                placeholder=""
                required>
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>


        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input
                type="text"
                class="form-control"
                name="alamat"
                id="alamat"
                value="{{ $user->alamat }}"
                aria-describedby="helpId"
                placeholder=""
                required>
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                name="password"
                id="password"
                aria-describedby="helpId"
                placeholder=""
                required
            />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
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



