@extends('layout.master')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Daftar Penjualan</h4>
                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">Tambah Penjualan</a>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID Penjualan</th>
                                        <th>Tanggal</th>
                                        <th>Nama Makanan</th>
                                        <th>Bayar</th>
                                        <th>Diskon</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penjualans as $penjualan)
                                    <tr>
                                        <td>{{ $penjualan->id }}</td>
                                        <td>{{ $penjualan->tanggal->format('d-m-Y') }}</td>
                                        <td>{{ $penjualan->barang ? $penjualan->barang->nama_makanan : 'N/A' }}</td>
                                        <td>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
                                        <td>{{ $penjualan->diskon }}%</td>
                                        <td>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('penjualan.bayar', $penjualan->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Bayar</button>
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
