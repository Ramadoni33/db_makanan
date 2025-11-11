@extends('layout.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h3>Struk Pembelian</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h4>Warung Makanan</h4>
                        <p>Jl. Contoh No. 123, Kota ABC</p>
                        <p>Telp: (021) 12345678</p>
                        <hr>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Tanggal:</strong>
                        </div>
                        <div class="col-6 text-right">
                            {{ $detailpenjualan->penjualan->tanggal->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Nama Makanan:</strong>
                        </div>
                        <div class="col-6 text-right">
                            {{ $detailpenjualan->penjualan->barang->nama_makanan }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Jumlah:</strong>
                        </div>
                        <div class="col-6 text-right">
                            {{ $detailpenjualan->jumlah }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Harga Satuan:</strong>
                        </div>
                        <div class="col-6 text-right">
                            Rp {{ number_format($detailpenjualan->harga, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Diskon:</strong>
                        </div>
                        <div class="col-6 text-right">
                            {{ $detailpenjualan->diskon }}%
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-6">
                            <strong>Total:</strong>
                        </div>
                        <div class="col-6 text-right">
                            <strong>Rp {{ number_format($detailpenjualan->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p>Terima Kasih Atas Kunjungan Anda!</p>
                        <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
