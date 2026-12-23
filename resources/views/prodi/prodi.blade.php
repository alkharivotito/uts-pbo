@extends('master.master')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Program Studi</h1>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" id="muncul_modal">
                        Tambah Prodi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Program Studi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Prodi</th>
                            <th>Nama Prodi</th>
                            <th>Singkatan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prodi as $p)
                            <tr>
                                <td>{{ $p->kode_prodi }}</td>
                                <td>{{ $p->nama_prodi }}</td>
                                <td>{{ $p->singkatan }}</td>
                                <td>
                                    <a href="javascript:void(0)" data-id="{{ $p->kode_prodi }}"
                                        class="btn btn-success btn-sm editCustomer">
                                        <span class="icon text-white-50"></i></span>
                                        <span class="text">Edit</span>
                                    </a>
                                    <a href="javascript:void(0)" data-id="{{ $p->kode_prodi }}"
                                        class="btn btn-danger btn-sm deleteCustomer">
                                        <span class="icon text-white-50"></i></span>
                                        <span class="text">Hapus</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Modal Tambah & Edit (Desain Baru) -->
    <div class="modal fade" id="addTodoModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Prodi</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" name="ver" id="ver" value="0">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                                <input type="text" class="form-control form-control-user" id="kode_prodi"
                                    name="kode_prodi" placeholder="Kode Prodi">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="nama_prodi"
                                    name="nama_prodi" placeholder="Nama Prodi">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="singkatan"
                                    name="singkatan" placeholder="Singkatan">
                            </div>
                            <span id="taskError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-user btn-block" id="tambah_prodi">Save</button>
                    <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('page-script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#muncul_modal').click(function() {
                $('#addTodoModal').modal('show');
                $('#ver').val("0");
                $('.modal-title').html('Tambah Prodi');
                $('#tambah_prodi').html('Save');
                $('#kode_prodi').val("").prop('readonly', false);
                $('#nama_prodi').val("");
                $('#singkatan').val("");
            });

            $('#tambah_prodi').click(function() {
                let kode_prodi = $('#kode_prodi').val();
                let nama_prodi = $('#nama_prodi').val();
                let singkatan = $('#singkatan').val();
                let ver = $('#ver').val();

                if (kode_prodi != "" && nama_prodi != "" && singkatan != "" && ver == "0") {
                    $.ajax({
                        url: "/prodi/tambah",
                        type: "POST",
                        data: {
                            _token: $("#csrf").val(),
                            kode_prodi: kode_prodi,
                            nama_prodi: nama_prodi,
                            singkatan: singkatan,
                        },
                        success: function(data) {
                            if (data)
                                alert('Sukses');
                            window.location = "/prodi";
                        },
                        error: function(response) {
                            let data = response.responseJSON.error;
                            $.each(data, function(key, value) {
                                alert(value);
                            });
                            $('#kode_prodi').val("");
                            $('#nama_prodi').val("");
                            $('#singkatan').val("");
                        }
                    });
                } else if (kode_prodi != "" && nama_prodi != "" && singkatan != "" && ver == "1") {
                    $.ajax({
                        url: "/prodi/edit-prodi",
                        type: "POST",
                        data: {
                            _token: $("#csrf").val(),
                            kode_prodi: kode_prodi,
                            nama_prodi: nama_prodi,
                            singkatan: singkatan,
                        },
                        success: function(data) {
                            if (data)
                                alert('Sukses');
                            window.location = "/prodi";
                        }
                    });
                } else {
                    alert('Lengkapi isian data !');
                }
            });

            $('body').on('click', '.editCustomer', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: "/edit/" + id,
                    type: "GET",
                    dataType: 'json',
                    success: function(data) {
                        $('#addTodoModal').modal('show');
                        $('#tambah_prodi').html('Edit');
                        $('#ver').val("1");
                        $('.modal-title').html('Edit Prodi');
                        $('#kode_prodi').val(data.data.kode_prodi).prop('readonly', true);
                        $('#nama_prodi').val(data.data.nama_prodi);
                        $('#singkatan').val(data.data.singkatan);
                    }
                });
            });

            $('body').on('click', '.deleteCustomer', function() {
                var id = $(this).data('id');
                if (confirm("Are You sure want to delete !")) {
                    $.ajax({
                        type: "DELETE",
                        url: "/delete/" + id,
                        data: {
                            _token: $("#csrf").val(),
                        },
                        success: function(data) {
                            window.location = "/prodi";
                        },
                        error: function(data) {
                            console.log('Error:', data);
                        }
                    });
                }
            });
        });
    </script>
@endpush
@endsection