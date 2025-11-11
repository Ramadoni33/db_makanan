@extends('layout.master')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Daftar Barang</h4>
                        <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">Tambah Barang</a>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID Makanan</th>
                                        <th>Nama Makanan</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($barangs as $barang)
                                    <tr>
                                        <td>{{ $barang->id_makanan }}</td>
                                        <td>{{ $barang->nama_makanan }}</td>
                                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                        <td>{{ $barang->stok }}</td>
                                        <td>
                                            <a href="{{ route('barang.show', $barang->id_makanan) }}" class="btn btn-info btn-sm">Lihat</a>
                                            <a href="{{ route('barang.edit', $barang->id_makanan) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('barang.destroy', $barang->id_makanan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
