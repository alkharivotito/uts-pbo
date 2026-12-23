@extends('master.master')

@section('content') 
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Mahasiswa</h1>
    </div>

    <div class="mb-4">
        <a class="btn btn-primary btn-sm" href="/mahasiswa/tambah/form">Tambah Mahasiswa Baru</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Mahasiswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nim</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Tahun Masuk</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($postingan as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p->nim }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->prodi_id }}</td>
                                <td>{{ $p->tempat_lahir }}</td>
                                <td>{{ $p->tgl_lahir }}</td>
                                <td>{{ $p->th_masuk }}</td>
                                <td>
                                    <a href="/mahasiswa/edit/{{ $p->nim }}" class="btn btn-success btn-sm">
                                        <span class="icon text-white-50"></span>
                                        <span class="text">Edit</span>
                                    </a>
                                    <a href="/mahasiswa/hapus/{{ $p->nim }}" class="btn btn-danger btn-sm">
                                        <span class="icon text-white-50"></span>
                                        <span class="text">Hapus</span>
                                    </a>
                                    <span id="taskError" class="alert-message"></span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif

@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@endsection