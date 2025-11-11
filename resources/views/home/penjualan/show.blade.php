@extends('layout.master')

@section('content')
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Detail Penjualan</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th>ID Penjualan</th>
                                    <td>{{ $penjualan->id }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $penjualan->tanggal->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Bayar</th>
                                    <td>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Diskon</th>
                                    <td>{{ $penjualan->diskon }}%</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>{{ $penjualan->created_at->format('d-m-Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Diupdate Pada</th>
                                    <td>{{ $penjualan->updated_at->format('d-m-Y H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
