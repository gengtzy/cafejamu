@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Menu Jamu</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Menu Jamu</li>
                    </ol>

                    <div class="col-12">
                        <a href="{{ route('admin.createmenu') }}" class="btn btn-primary mb-3">Tambah Data</a>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Menu Jamu
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Gambar</th>
                                            <th>Nama</th>
                                            <th>Deskripsi</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $data)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><img class="shadow p-3 mb-5 bg-body rounded"
                                                        src="{{ asset('home/img-menu/' . $data->gambar) }}"
                                                        alt="" width="150" height="170"></td>
                                                <td>{{ $data->nama }}</td>
                                                <td>{{ $data->deskripsi }}</td>
                                                <td>{{ $data->kategori }}</td>
                                                <td>{{ $data->harga }}</td>
                                                <td>
                                                    <a href="{{ route('admin.editmenu', ['id' => $data->id]) }}"
                                                        class="btn btn-primary"><i class="fas fa-pen"></i>Edit</a>
                                                    <a href="" class="btn btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#modal-hapus{{ $data->id }}"><i
                                                            class="fas fa-trash-alt"></i>Hapus</a>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="modal-hapus{{ $data->id }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Konfirmasi
                                                                Hapus Data
                                                            </h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah kamu yakin ingin menghapus data promo
                                                            <b>{{ $data->nama }}</b>?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{ route('admin.deletemenu', ['id' => $data->id]) }}"
                                                                method="post">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Ya, Hapus
                                                                    Data</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
