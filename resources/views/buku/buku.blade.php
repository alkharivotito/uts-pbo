@extends('master.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Buku</h1>
    </div>

    <div class="col-xl-3 col-md-6 mb-4 pl-0">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Buku
                </button>
            </div>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Buku</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Tahun Terbit</th>
                            <th>Jumlah</th>
                            <th>ID Pengarang</th>
                            <th>ID Penerbit</th>
                            <th>Kode Rak</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku as $b)
                            <tr>
                                <td>{{ $b->kode_buku }}</td>
                                <td>{{ $b->judul_buku }}</td>
                                <td>{{ $b->tahun_terbit }}</td>
                                <td>{{ $b->jumlah }}</td>
                                <td>{{ $b->pengarang_id }}</td>
                                <td>{{ $b->penerbit_id }}</td>
                                <td>{{ $b->rak_kode_rak }}</td>
                                <td>
                                    <a href="javascript:void(0)" data-id="{{ $b->id }}"
                                        class="btn btn-success btn-sm editBuku">
                                        <span class="icon text-white-50"></span>
                                        <span class="text">Edit</span>
                                    </a>

                                    <a href="javascript:void(0)" data-id="{{ $b->id }}"
                                        class="btn btn-danger btn-sm deleteBuku">
                                        <span class="icon text-white-50"></span>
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

    <!---ini adalah untuk form modal-->
    <div class="modal fade" id="addBukuModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Buku</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" name="ver" id="ver" value="0">
                        <input type="hidden" name="buku_id" id="buku_id" value="">
                        <input type="hidden" name="_token" id="csrf" value="{{ csrf_token() }}">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="kode_buku"
                                    name="kode_buku" placeholder="Kode Buku (angka)">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="judul_buku"
                                    name="judul_buku" placeholder="Judul Buku">
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="tahun_terbit"
                                    name="tahun_terbit" placeholder="Tahun Terbit">
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="jumlah"
                                    name="jumlah" placeholder="Jumlah">
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="pengarang_id"
                                    name="pengarang_id" placeholder="ID Pengarang">
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="penerbit_id"
                                    name="penerbit_id" placeholder="ID Penerbit">
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control form-control-user" id="rak_kode_rak"
                                    name="rak_kode_rak" placeholder="Kode Rak">
                            </div>
                            <span id="taskError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-user btn-block" id="simpan_buku">Save</button>
                    <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script type="text/javascript">
            $(document).ready(function() {
                function resetFormBuku() {
                    $('#buku_id').val("");
                    $('#kode_buku').val("");
                    $('#judul_buku').val("");
                    $('#tahun_terbit').val("");
                    $('#jumlah').val("");
                    $('#pengarang_id').val("");
                    $('#penerbit_id').val("");
                    $('#rak_kode_rak').val("");
                    $('#ver').val("0");
                    $('.modal-title').html('Tambah Buku');
                    $('#simpan_buku').html('Save');
                }

                $('#muncul_modal').click(function() {
                    resetFormBuku();
                    $('#addBukuModal').modal('show');
                });

                $('#addBukuModal').on('hidden.bs.modal', function() {
                    resetFormBuku();
                });

                $('#simpan_buku').click(function() {
                    let id = $('#buku_id').val();
                    let kode_buku = $('#kode_buku').val().trim();
                    let judul_buku = $('#judul_buku').val().trim();
                    let tahun_terbit = $('#tahun_terbit').val().trim();
                    let jumlah = $('#jumlah').val().trim();
                    let pengarang_id = $('#pengarang_id').val().trim();
                    let penerbit_id = $('#penerbit_id').val().trim();
                    let rak_kode_rak = $('#rak_kode_rak').val().trim();
                    let ver = $('#ver').val();

                    if (
                        kode_buku == "" || judul_buku == "" || tahun_terbit == "" ||
                        jumlah == "" || pengarang_id == "" || penerbit_id == "" || rak_kode_rak == ""
                    ) {
                        alert('Lengkapi isian data !');
                        return;
                    }

                    if (ver == "0") {
                        $.ajax({
                            url: "/buku/tambah",
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                kode_buku: kode_buku,
                                judul_buku: judul_buku,
                                tahun_terbit: tahun_terbit,
                                jumlah: jumlah,
                                pengarang_id: pengarang_id,
                                penerbit_id: penerbit_id,
                                rak_kode_rak: rak_kode_rak,
                            },
                            success: function(data) {
                                if (data) {
                                    alert('Sukses');
                                }
                                window.location = "/buku";
                            },
                            error: function(response) {
                                let errors = response.responseJSON && response.responseJSON.error ?
                                    response.responseJSON.error : ['Terjadi kesalahan saat menyimpan data.'];
                                $.each(errors, function(key, value) {
                                    alert(value);
                                });
                            }
                        });
                    } else if (ver == "1") {
                        $.ajax({
                            url: "/buku/edit-buku",
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                id: id,
                                kode_buku: kode_buku,
                                judul_buku: judul_buku,
                                tahun_terbit: tahun_terbit,
                                jumlah: jumlah,
                                pengarang_id: pengarang_id,
                                penerbit_id: penerbit_id,
                                rak_kode_rak: rak_kode_rak,
                            },
                            success: function(data) {
                                if (data) {
                                    alert('Sukses');
                                }
                                window.location = "/buku";
                            },
                            error: function(response) {
                                let errors = response.responseJSON && response.responseJSON.error ?
                                    response.responseJSON.error : ['Gagal mengubah data!'];
                                $.each(errors, function(key, value) {
                                    alert(value);
                                });
                            }
                        });
                    }
                });

                // ini untuk edit show
                $('body').on('click', '.editBuku', function() {
                    var id = $(this).data('id');

                    $.ajax({
                        url: "/buku/edit/" + encodeURIComponent(id),
                        type: "GET",
                        dataType: 'json',
                        success: function(data) {
                            if (data.data) {
                                $('#addBukuModal').modal('show');
                                $('#simpan_buku').html('Edit');
                                $('#ver').val("1");
                                $('.modal-title').html('Edit Buku');
                                $('#buku_id').val(data.data.id);
                                $('#kode_buku').val(data.data.kode_buku).prop('readonly', true);
                                $('#judul_buku').val(data.data.judul_buku);
                                $('#tahun_terbit').val(data.data.tahun_terbit);
                                $('#jumlah').val(data.data.jumlah);
                                $('#pengarang_id').val(data.data.pengarang_id);
                                $('#penerbit_id').val(data.data.penerbit_id);
                                $('#rak_kode_rak').val(data.data.rak_kode_rak);
                            }
                        },
                        error: function(data) {
                            console.log('Error:', data);
                        }
                    });
                });

                // untuk proses delete
                $('body').on('click', '.deleteBuku', function() {
                    var id = $(this).data('id');

                    if (confirm("Apakah Anda yakin ingin menghapus data buku ini?")) {
                        $.ajax({
                            type: "DELETE",
                            url: "/buku/delete/" + encodeURIComponent(id),
                            headers: {
                                'X-CSRF-TOKEN': $("#csrf").val()
                            },
                            data: {
                                _token: $("#csrf").val(),
                            },
                            success: function(data) {
                                alert('Data buku berhasil dihapus');
                                window.location = "/buku";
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