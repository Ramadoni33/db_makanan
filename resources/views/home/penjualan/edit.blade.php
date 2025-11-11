@extends('layout.master')

@section('content')
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Penjualan</h4>
                        <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $penjualan->tanggal->format('Y-m-d')) }}" required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="bayar">Bayar</label>
                                <input type="number" step="0.01" class="form-control @error('bayar') is-invalid @enderror" id="bayar" name="bayar" value="{{ old('bayar', $penjualan->bayar) }}" required>
                                @error('bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="diskon">Diskon (%)</label>
                                <input type="number" step="0.01" min="0" max="100" class="form-control @error('diskon') is-invalid @enderror" id="diskon" name="diskon" value="{{ old('diskon', $penjualan->diskon) }}">
                                @error('diskon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="id_makanan">Nama Makanan</label>
                                <select class="form-control @error('id_makanan') is-invalid @enderror" id="id_makanan" name="id_makanan" required>
                                    <option value="">Pilih Makanan</option>
                                    @foreach($barangs as $barang)
                                        <option value="{{ $barang->id_makanan }}" {{ old('id_makanan', $penjualan->id_makanan) == $barang->id_makanan ? 'selected' : '' }}>
                                            {{ $barang->nama_makanan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_makanan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
