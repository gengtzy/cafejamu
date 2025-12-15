@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 mb-4">
                    <h1 class="mt-4">Tambah Menu</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Tambah Menu</li>
                    </ol>

                    <div class="row">
                        <div class="col-12">
                            <h2>Tambah Data Menu Jamu</h2>
                        </div>
                        <form action="{{ route('admin.add_menu') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="col-3">
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <img class="shadow p-3 mb-5 bg-body rounded" id="previewImage" src=""
                                            alt="" width="150" height="170">
                                        <br>
                                        <label for="formFile" class="form-label">Gambar Promo</label>
                                        <input class="form-control" type="file" id="formFile" name="gambar"
                                            placeholder="Enter gambar" onchange="previewFile()">
                                        @error('gambar')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Menu</label>
                                        <input type="text" class="form-control" name="menu"
                                            placeholder="Enter nama menu">
                                        @error('menu')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <input type="text" class="form-control" name="deskripsi"
                                            placeholder="Enter deskripsi">
                                        @error('deskripsi')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="text" class="form-control" name="harga" placeholder="Enter harga">
                                        @error('harga')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Menu</label>
                                        <br>
                                        <select class="form-select form-label form-select-lg mb-3"
                                            aria-label=".form-select-lg example" name="kategori" required>
                                            <option>Pilih Kategori Menu</option>

                                            @foreach ($varian as $varian)
                                                <option value="{{ $varian->nama_varian }}">{{ $varian->nama_varian }}
                                                </option>
                                            @endforeach

                                        </select>
                                        @error('kategori')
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
