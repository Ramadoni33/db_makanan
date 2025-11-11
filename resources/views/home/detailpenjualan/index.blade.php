@extends('layout.master')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Daftar Detail Penjualan</h4>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID Detail Penjualan</th>
                                        <th>Nama Makanan</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Diskon (%)</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($detailpenjualans as $detailpenjualan)
                                    <tr>
                                        <td>{{ $detailpenjualan->id }}</td>
                                        <td>{{ $detailpenjualan->makanan->nama_makanan ?? 'N/A' }}</td>
                                        <td>{{ $detailpenjualan->jumlah }}</td>
                                        <td>Rp {{ number_format($detailpenjualan->harga, 0, ',', '.') }}</td>
                                        <td>{{ $detailpenjualan->diskon }}%</td>
                                        <td>Rp {{ number_format($detailpenjualan->total, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('detailpenjualan.struk', $detailpenjualan->id) }}" class="btn btn-info btn-sm">Struk</a>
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
