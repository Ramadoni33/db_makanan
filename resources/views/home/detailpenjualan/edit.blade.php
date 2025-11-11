@extends('layout.master')

@section('content')
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Detail Penjualan</h4>
                        <form action="{{ route('detailpenjualan.update', $detailpenjualan->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="id_makanan">Makanan</label>
                                <select class="form-control @error('id_makanan') is-invalid @enderror" id="id_makanan" name="id_makanan" required>
                                    <option value="">Pilih Makanan</option>
                                    @foreach($makanans as $makanan)
                                        <option value="{{ $makanan->id_makanan }}" {{ old('id_makanan', $detailpenjualan->id_makanan) == $makanan->id_makanan ? 'selected' : '' }}>
                                            {{ $makanan->nama_makanan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_makanan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="jumlah">Jumlah</label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', $detailpenjualan->jumlah) }}" min="1" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="harga">Harga</label>
                                <input type="number" step="0.01" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $detailpenjualan->harga) }}" min="0" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="diskon">Diskon (%)</label>
                                <input type="number" step="0.01" class="form-control @error('diskon') is-invalid @enderror" id="diskon" name="diskon" value="{{ old('diskon', $detailpenjualan->diskon) }}" min="0" max="100">
                                @error('diskon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
