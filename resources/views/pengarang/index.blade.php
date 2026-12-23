@extends('master.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Pengarang</h1>
    </div>

    <div class="col-xl-3 col-md-6 mb-4 pl-0">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Pengarang
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Pengarang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pengarang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengarang</th>
                            <th>Kebangsaan</th>
                            <th>Biodata</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($post as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->kebangsaan ?? '-' }}</td>
                                <td>{{ $p->biodata ?? '-' }}</td>
                                <td>
                                    <a href="javascript:void(0)" data-id="{{ $p->id }}"
                                        class="btn btn-success btn-sm editPengarang">
                                        <span class="text">Edit</span>
                                    </a>
                                    <a href="javascript:void(0)" data-id="{{ $p->id }}"
                                        class="btn btn-danger btn-sm deletePengarang">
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

    <!-- Form Modal Tambah & Edit Pengarang -->
    <div class="modal fade" id="pengarangModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Pengarang</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="ver" value="0">
                    <input type="hidden" id="pengarang_id" value="">
                    <input type="hidden" id="csrf" value="{{ csrf_token() }}">

                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="nama"
                            name="nama" placeholder="Nama Pengarang (Wajib)">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="kebangsaan"
                            name="kebangsaan" placeholder="Kebangsaan (Opsional)">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" id="biodata" name="biodata" rows="3"
                            placeholder="Biodata Singkat (Opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-user btn-block" id="simpan_pengarang">Save</button>
                    <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script type="text/javascript">
            $(document).ready(function() {
                function resetFormPengarang() {
                    $('#pengarang_id').val("");
                    $('#nama').val("");
                    $('#kebangsaan').val("");
                    $('#biodata').val("");
                    $('#ver').val("0");
                    $('.modal-title').html('Tambah Pengarang');
                    $('#simpan_pengarang').html('Save');
                }

                $('#muncul_modal').click(function() {
                    resetFormPengarang();
                    $('#pengarangModal').modal('show');
                });

                $('#pengarangModal').on('hidden.bs.modal', function() {
                    resetFormPengarang();
                });

                $('#simpan_pengarang').click(function() {
                    let id = $('#pengarang_id').val();
                    let nama = $('#nama').val().trim();
                    let kebangsaan = $('#kebangsaan').val().trim();
                    let biodata = $('#biodata').val().trim();
                    let ver = $('#ver').val();

                    if (nama == "") {
                        alert('Nama pengarang wajib diisi!');
                        return;
                    }

                    if (ver == "0") {
                        $.ajax({
                            url: "/pengarang/tambah",
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                nama: nama,
                                kebangsaan: kebangsaan,
                                biodata: biodata,
                            },
                            success: function(data) {
                                alert(data.success);
                                window.location = "/pengarang";
                            },
                            error: function(response) {
                                if (response.responseJSON && response.responseJSON.error) {
                                    alert(response.responseJSON.error[0]);
                                } else if (response.responseJSON && response.responseJSON.message) {
                                    alert(response.responseJSON.message);
                                } else {
                                    alert('Terjadi kesalahan saat menyimpan data.');
                                }
                            }
                        });
                    } else if (ver == "1") {
                        $.ajax({
                            url: "/pengarang/update/" + encodeURIComponent(id),
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                nama: nama,
                                kebangsaan: kebangsaan,
                                biodata: biodata,
                            },
                            success: function(data) {
                                alert(data.success);
                                window.location = "/pengarang";
                            },
                            error: function(response) {
                                if (response.responseJSON && response.responseJSON.message) {
                                    alert(response.responseJSON.message);
                                } else {
                                    alert('Gagal mengubah data pengarang!');
                                }
                            }
                        });
                    }
                });

                $('body').on('click', '.editPengarang', function() {
                    var id = $(this).data('id');
                    $.ajax({
                        url: "/pengarang/edit/" + encodeURIComponent(id),
                        type: "GET",
                        dataType: 'json',
                        success: function(data) {
                            if (data.data) {
                                $('#pengarangModal').modal('show');
                                $('#simpan_pengarang').html('Edit');
                                $('#ver').val("1");
                                $('.modal-title').html('Edit Pengarang');
                                $('#pengarang_id').val(data.data.id);
                                $('#nama').val(data.data.nama);
                                $('#kebangsaan').val(data.data.kebangsaan);
                                $('#biodata').val(data.data.biodata);
                            }
                        }
                    });
                });

                $('body').on('click', '.deletePengarang', function() {
                    var id = $(this).data('id');
                    if (confirm("Apakah Anda yakin ingin menghapus data pengarang ini?")) {
                        $.ajax({
                            type: "DELETE",
                            url: "/pengarang/delete/" + encodeURIComponent(id),
                            data: {
                                _token: $("#csrf").val(),
                            },
                            success: function(data) {
                                alert(data.success);
                                window.location = "/pengarang";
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