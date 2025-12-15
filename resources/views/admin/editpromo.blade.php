@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit Promo</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Edit promo</li>
                    </ol>

                    <div class="row">
                        <div class="col-12 mb-2">
                            <h2>Edit Data Promo Jamu</h2>   
                        </div>
                        <form action="{{ route('admin.updatepromo',['id'=> $data->id]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="col-3">
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <img class="shadow p-3 mb-5 bg-body rounded" id="previewImage" src="{{ asset('home/img-promo/' . $data->gambar) }}" alt=""
                                            width="150" height="170">
                                        <br>
                                        <label for="formFile" class="form-label">Gambar Promo</label>
                                        <input class="form-control" type="file" id="formFile" name="gambar"
                                            placeholder="Enter gambar" onchange="previewFile()">
                                        @error('gambar')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Promo</label>
                                        <input type="text" class="form-control" name="promo"
                                            placeholder="Enter nama promo" value="{{ $data->nama_promo }}">
                                        @error('promo')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary">Edit</button>
                                </form>
                            </div>
                        </form>
                    </div>
            </main>
        </div>
    </div>
@endsection
