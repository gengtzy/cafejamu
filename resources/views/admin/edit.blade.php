@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit User</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Edit User</li>
                    </ol>

                    <div class="row">
                        <div class="col-12">
                            <h2>Edit Data Admin User</h2>
                        </div>
                        <form action="{{ route('admin.adminuser.update',['id'=> $data->id]) }}" method="post">
                            @csrf
                            @method('put')
                            <div class="col-3">
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Email</label>
                                        <input type="text" class="form-control" id="judul" name="email"
                                            placeholder="Enter Email" value="{{ $data->email }}">
                                        @error('email')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="penulis" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="penulis" name="nama"
                                            placeholder="Enter Nama" value="{{ $data->name }}">
                                        @error('nama')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="penerbit" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="penerbit" name="password"
                                            placeholder="Enter Password">
                                        @error('password')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary">Edit</button>
                            </div>
                        </form>
                    </div>
            </main>
        </div>
    </div>
@endsection
