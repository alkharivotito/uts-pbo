@extends('master.master')

@section('content')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <form class="user" action="/kembali/tambah" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        Cari Mahasiswa
                        <input type="text" class="form-control form-control-user" id="carimhs" name="carimhs"
                            placeholder="Cari Mahasiswa...." aria-label="Search" aria-describedby="basic-addon2">
                        <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        NIM
                        <input type="text" class="form-control form-control-user" id="nim" name="nim"
                            placeholder="Nim" value="" readonly>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card bg-success text-white shadow mb-3">
                    <div class="card-body">
                        Status Peminjaman
                        <div class="text-white-50 small" id="status_info">Tepat Waktu/Tidak</div>
                    </div>
                </div>
                <button type="button" class="btn btn-success" id="tambah">
                    Tampil Peminjaman
                </button>
            </div>
        </div>

        <div class="card shadow mb-4" id="buku_form">
            <div class="table-responsive">
                <table id="tabelPinjam" name="tabelPinjam" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>ID</th>
                            <th>Kode Buku</th>
                            <th>Nama Buku</th>
                            <th>Jumlah dipinjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Terlambat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="template">
                    </tbody>
                </table>
            </div>
            <div class="card-body">
                <button type="submit" class="btn btn-success">
                    Kembalikan
                </button>
            </div>
        </div>
    </form>

    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            let form_buku = document.getElementById('buku_form');
            form_buku.style.visibility = 'hidden';

            $("#carimhs").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ route('peminjam.cari') }}",
                        type: 'post',
                        dataType: "json",
                        data: {
                            _token: $("#csrf").val(),
                            search: request.term
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                select: function(event, ui) {
                    $('#carimhs').val(ui.item.label);
                    $('#nim').val(ui.item.value);
                    form_buku.style.visibility = 'visible';
                    return false;
                }
            });

            var row = 1;
            $('#tambah').click(function() {
                var nim = $('#nim').val();
                if (nim === '') {
                    alert('Silakan pilih mahasiswa terlebih dahulu!');
                    return;
                }

                // Kosongkan tabel terlebih dahulu agar tidak menumpuk jika tombol diklik 2x
                $('#template').empty();
                row = 1;

                $.ajax({
                    url: "/kembali/" + nim,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.length === 0) {
                            alert('Mahasiswa ini tidak memiliki tanggungan peminjaman buku.');
                            return;
                        }

                        response.map(function(element) {
                            var miliday = 24 * 60 * 60 * 1000;
                            let tgl_kembali = new Date(element.balik_detil.tanggal_kembali);
                            var tgl_sekarang = new Date();
                            let informasi = "";
                            var telat = Math.round((tgl_sekarang.getTime() - tgl_kembali.getTime()) / miliday);

                            if (telat > 0) {
                                informasi = "Terlambat " + telat + " Hari";
                            } else {
                                informasi = "Terlambat 0 Hari";
                            }

                            $('#template').append(
                                '<tr>' +
                                '<td><input type="text" class="form-control form-control-user" name="row[]" value="' + row + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" name="id[]" value="' + element.id + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" name="kode_buku[]" value="' + element.kode_buku + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" name="judul[]" value="' + element.tampil.judul_buku + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" name="jml_pinjam[]" value="' + element.jml_pinjam + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" name="tanggal_pinjam[]" value="' + element.balik_detil.tanggal_pinjam + '" readonly></td>' +
                                '<td><input type="text" class="form-control form-control-user" style="color:black" name="telat[]" value="' + informasi + '" readonly></td>' +
                                '<td class="text-center align-middle"><input type="checkbox" name="kembali[]" value="' + row + '"></td>' +
                                '</tr>'
                            );
                            row++;
                        });
                    },
                    error: function(data) {
                        console.log('Error:', data);
                    }
                });
            });
        });
    </script>
@endsection