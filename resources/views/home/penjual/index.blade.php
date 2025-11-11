@extends('layout.master')
@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Penjual</a></li>
                        <li class="breadcrumb-item active">DataPenjual</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Data Penjual</h3>
                        <a href="{{ route('penjual.create') }}" class="btn btn-success float-right">Tambah Penjual</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Diskon</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penjual as $p)
                                    <tr>
                                        <td>{{ $p->id }}</td>
                                        <td>{{ $p->name ?? 'N/A' }}</td>
                                        <td>{{ $p->username ?? 'N/A' }}</td>
                                        <td>{{ $p->email ?? 'N/A' }}</td>
                                        <td>{{ $p->diskon ?? 'N/A' }}</td>
                                        <td>{{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') : 'N/A' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-primary edit-btn"
                                                    data-toggle="modal"
                                                    data-target="#editModal"
                                                    data-id="{{ $p->id }}"
                                                    data-name="{{ $p->name }}"
                                                    data-username="{{ $p->username }}"
                                                    data-email="{{ $p->email }}"
                                                    data-diskon="{{ $p->diskon }}"
                                                    data-tanggal="{{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->format('Y-m-d') : '' }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('penjual.destroy', $p->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Hapus</button>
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
    </section>

    <!-- Modal Edit Penjual -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="fas fa-edit"></i> Edit Penjual
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name">
                                        <i class="fas fa-user"></i> Nama <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="edit_name" name="name" placeholder="Masukkan nama penjual" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_username">
                                        <i class="fas fa-at"></i> Username <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="edit_username" name="username" placeholder="Masukkan username" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_email">
                                        <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="edit_email" name="email" placeholder="Masukkan email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_diskon">
                                        <i class="fas fa-percent"></i> Diskon (%)
                                    </label>
                                    <input type="number" class="form-control" id="edit_diskon" name="diskon" step="0.01" min="0" max="100" placeholder="0.00">
                                    <small class="form-text text-muted">Diskon dalam persen (0-100)</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_tanggal">
                                        <i class="fas fa-calendar-alt"></i> Tanggal
                                    </label>
                                    <input type="date" class="form-control" id="edit_tanggal" name="tanggal">
                                    <small class="form-text text-muted">Tanggal terkait penjual</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Penjual
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

<script>
$(document).ready(function() {
    $('.edit-btn').on('click', function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var username = $(this).data('username');
        var email = $(this).data('email');
        var diskon = $(this).data('diskon');
        var tanggal = $(this).data('tanggal');

        // Set form action URL
        $('#editForm').attr('action', '{{ url("penjual") }}/' + id);

        // Fill form fields
        $('#edit_name').val(name);
        $('#edit_username').val(username);
        $('#edit_email').val(email);
        $('#edit_diskon').val(diskon);
        $('#edit_tanggal').val(tanggal);
    });
});
</script>
