@extends('admin.main')
@section('content')
    <div id="layoutSidenav">
        @include('admin.slidenav')
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Tambah Varian</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Tambah Varian</li>
                    </ol>

                    <div class="row">
                        <div class="col-12">
                            <h2>Tambah Data Varian Jamu</h2>
                        </div>
                        <form action="{{ route('admin.add_varian') }}" method="post">
                            @csrf
                            <div class="col-3">
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Varian</label>
                                        <input type="text" class="form-control" name="varian"
                                            placeholder="Enter varian">
                                        @error('varian')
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
