@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Tambah User</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Tambah User</li>
                    </ol>

                    <div class="row">
                        <div class="col-12">
                            <h2>Tambah Data Admin User</h2>
                        </div>
                        <form action="{{ route('admin.adminuser.store') }}" method="post">
                            @csrf
                            <div class="col-3">
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Email</label>
                                        <input type="text" class="form-control" id="judul" name="email"
                                            placeholder="Enter Email">
                                        @error('email')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="penulis" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="penulis" name="nama"
                                            placeholder="Enter Nama">
                                        @error('nama')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="penerbit" class="form-label">Password</label>
                                        <input type="text" class="form-control" id="penerbit" name="password"
                                            placeholder="Enter Password">
                                        @error('password')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                </form>
                            </div>
                        </form>
                    </div>
            </main>
        </div>
    </div>
@endsection
