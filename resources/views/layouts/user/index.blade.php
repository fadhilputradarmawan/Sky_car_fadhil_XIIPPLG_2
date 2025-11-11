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
                        <h3><i class="fas fa-users mr-2"></i> Data Pembeli</h3>
                        <a class="btn btn-primary" href="/user/tambah"><i class="fas fa-plus mr-1"></i>Tambah</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Alamat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->alamat }}</td>
                                        <td>
                                            <a class="btn btn-warning" href="/user/{{$user->id}}/show"><i class="fas fa-edit mr-1"></i>Edit</a>
                                            <a class="btn btn-danger" href="#"
                                                onclick="return confirmDelete('/user/{{$user->id}}/delete', event)"><i class="fas fa-trash mr-1"></i>Hapus</a>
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
