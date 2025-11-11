@extends('layout.master')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="icon fas fa-check"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="icon fas fa-ban"></i> {{ session('error') }}
    </div>
@endif

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-utensils"></i> Data Makanan
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Makanan</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list"></i> Daftar Makanan
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('makanan.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Tambah Makanan
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="makananTable" class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" width="5%">
                                        <i class="fas fa-hashtag"></i> ID
                                    </th>
                                    <th width="35%">
                                        <i class="fas fa-tag"></i> Nama Makanan
                                    </th>
                                    <th class="text-right" width="20%">
                                        <i class="fas fa-money-bill-wave"></i> Harga
                                    </th>
                                    <th class="text-center" width="15%">
                                        <i class="fas fa-boxes"></i> Stok
                                    </th>
                                    <th class="text-center" width="25%">
                                        <i class="fas fa-cogs"></i> Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($makanan as $m)
                                    <tr>
                                        <td class="text-center">{{ $m->id }}</td>
                                        <td>
                                            <strong>{{ $m->nama_makanan }}</strong>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-success">Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($m->stok > 10)
                                                <span class="badge badge-success">{{ $m->stok }}</span>
                                            @elseif($m->stok > 0)
                                                <span class="badge badge-warning">{{ $m->stok }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ $m->stok }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('makanan.edit', $m->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('makanan.destroy', $m->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Belum ada data makanan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#makananTable').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "pageLength": 10,
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data yang tersedia",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        },
        "buttons": [
            {
                extend: 'copy',
                text: '<i class="fas fa-copy"></i> Copy',
                className: 'btn btn-secondary btn-sm'
            },
            {
                extend: 'csv',
                text: '<i class="fas fa-file-csv"></i> CSV',
                className: 'btn btn-info btn-sm'
            },
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm'
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> Print',
                className: 'btn btn-warning btn-sm'
            }
        ]
    }).buttons().container().appendTo('#makananTable_wrapper .col-md-6:eq(0)');
});
</script>
@endsection
