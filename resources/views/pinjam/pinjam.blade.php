@extends('master.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Peminjaman Buku</h1>
    </div>

    <form class="user" action="/peminjaman/tambah" method="POST">
        @csrf
        <input type="hidden" id="csrf" value="{{ csrf_token() }}">

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        Cari Mahasiswa
                        <input type="text" class="form-control form-control-user" id="carimhs" name="carimhs"
                            placeholder="Ketik nama mahasiswa...." autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        NIM
                        <input type="text" class="form-control form-control-user" id="nim" name="nim"
                            placeholder="NIM" readonly required>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        Status Peminjaman
                        <div class="text-white-50 small">Tepat Waktu / Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4" id="buku_form">
            <div class="card-header py-3">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            Cari Buku
                            <input type="text" class="form-control form-control-user" id="caribuku"
                                placeholder="Ketik judul buku...." autocomplete="off">
                        </div>
                        <div class="form-group">
                            Kode Buku
                            <input type="text" class="form-control form-control-user" id="kode_buku"
                                placeholder="Kode Buku" readonly>
                        </div>
                        <div class="form-group">
                            Tanggal Pinjam
                            <input type="date" class="form-control form-control-user" id="tanggal_pinjam"
                                name="tanggal_pinjam" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group">
                            Pegawai ID
                            <input type="text" class="form-control form-control-user" id="pegawai_id"
                                name="pegawai_id" value="1">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            Jumlah Peminjaman
                            <input type="number" class="form-control form-control-user" id="jumlah_pinjam"
                                placeholder="Jumlah dipinjam" min="1">
                        </div>
                        <div class="form-group">
                            Stok Tersedia
                            <input type="number" class="form-control form-control-user" id="jumlah"
                                placeholder="Stok Buku" readonly>
                        </div>
                        <div class="form-group">
                            Tanggal Kembali
                            <input type="date" class="form-control form-control-user" id="tanggal_kembali"
                                name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+6 day')) }}"
                                min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-info" id="tambah_tabel">
                    Tambah Keranjang
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelPinjam" class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="7%">No</th>
                                <th width="25%">Nama Buku</th>
                                <th width="12%">Kode Buku</th>
                                <th width="11%">Stok Buku</th>
                                <th width="13%">Jumlah Dipinjam</th>
                                <th width="10%">Sisa</th>
                                <th width="10%">Status</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="template">
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3">
                    Pinjam
                </button>
            </div>
        </div>
    </form>

    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    @push('page-script')
        <script type="text/javascript">
            $(document).ready(function() {
                let form_buku = document.getElementById('buku_form');
                form_buku.style.visibility = 'hidden';

                // Batasi tanggal kembali minimal sama dengan tanggal pinjam saat tanggal pinjam diubah
                $('#tanggal_pinjam').on('change', function() {
                    let tglPinjam = $(this).val();
                    $('#tanggal_kembali').attr('min', tglPinjam);

                    if ($('#tanggal_kembali').val() < tglPinjam) {
                        $('#tanggal_kembali').val(tglPinjam);
                    }
                });

                // Validasi akhir saat tombol Pinjam (submit) ditekan
                $('form.user').on('submit', function(e) {
                    let tglPinjam = $('#tanggal_pinjam').val();
                    let tglKembali = $('#tanggal_kembali').val();

                    if (tglKembali < tglPinjam) {
                        alert('Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!');
                        e.preventDefault();
                        return false;
                    }
                });

                $("#carimhs").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: "{{ route('peminjam.cari') }}",
                            type: 'POST',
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

                $("#caribuku").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: "{{ route('peminjam.buku') }}",
                            type: 'POST',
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
                        $('#caribuku').val(ui.item.label);
                        $('#kode_buku').val(ui.item.value);
                        $('#jumlah').val(ui.item.jumlah);
                        return false;
                    }
                });

                var row = 1;
                $('#tambah_tabel').click(function() {
                    let buku = $("#caribuku").val();
                    let kode_buku = $("#kode_buku").val();
                    let stok = parseInt($("#jumlah").val());
                    let jml_pinjam = parseInt($("#jumlah_pinjam").val());

                    if (!kode_buku || !jml_pinjam || jml_pinjam <= 0) {
                        alert('Pilih buku dan isi jumlah peminjaman terlebih dahulu!');
                        return;
                    }

                    if (jml_pinjam > stok) {
                        alert('Stok buku tidak mencukupi!');
                        return;
                    }

                    let sisa = stok - jml_pinjam;

                    $('#template').append(
                        '<tr>' +
                        '<td><input type="text" class="form-control" name="nomor[]" value="' + row + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="nama_buku[]" value="' + buku + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="kode_buku[]" value="' + kode_buku + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="stok_buku[]" value="' + stok + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="jml_pinjam[]" value="' + jml_pinjam + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="sisa[]" value="' + sisa + '" readonly></td>' +
                        '<td><input type="text" class="form-control" name="status[]" value="1" readonly></td>' +
                        '<td><button type="button" class="btn btn-danger btn-sm btn-hapus">Hapus</button></td>' +
                        '</tr>'
                    );
                    row++;

                    $("#kode_buku").val("");
                    $("#caribuku").val("");
                    $("#jumlah_pinjam").val("");
                    $("#jumlah").val("");
                });

                $(document).on('click', '.btn-hapus', function() {
                    $(this).closest('tr').remove();

                    row = 1;
                    $('#template tr').each(function() {
                        $(this).find('td:first input').val(row);
                        row++;
                    });
                });
            });
        </script>
    @endpush
@endsection