@extends('layout.master')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-edit"></i> Edit Makanan
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('makanan.index') }}">Makanan</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-utensils"></i> Form Edit Makanan
                        </h3>
                    </div>
                    <form action="{{ route('makanan.update', $makanan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_makanan">
                                            <i class="fas fa-tag"></i> Nama Makanan <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('nama_makanan') is-invalid @enderror" id="nama_makanan" name="nama_makanan" placeholder="Masukkan nama makanan" value="{{ old('nama_makanan', $makanan->nama_makanan) }}" required>
                                        @error('nama_makanan')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="harga">
                                            <i class="fas fa-money-bill-wave"></i> Harga (Rp) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" step="0.01" min="0" placeholder="0.00" value="{{ old('harga', $makanan->harga) }}" required>
                                        @error('harga')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stok">
                                            <i class="fas fa-boxes"></i> Stok <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" min="0" placeholder="0" value="{{ old('stok', $makanan->stok) }}" required>
                                        @error('stok')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('makanan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
