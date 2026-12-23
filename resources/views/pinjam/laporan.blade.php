@extends('master.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Peminjaman Buku</h1>
        <a href="/peminjaman" class="btn btn-primary btn-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Peminjaman
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi Peminjaman</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Tanggal Pinjam & Kembali</th>
                            <th>Detail Buku yang Dipinjam</th>
                            <th width="12%">Jumlah</th>
                            <th width="16%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($peminjaman as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p->nim }}</td>
                                <td>{{ $p->mahasiswa->nama ?? 'Data Mahasiswa Tidak Ditemukan' }}</td>
                                <td>
                                    <small class="text-muted">Pinjam:</small> {{ $p->tanggal_pinjam }}<br>
                                    <small class="text-muted">Kembali:</small> {{ $p->tanggal_kembali }}
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($p->detil as $buku)
                                            <li class="mb-1">
                                                <strong>{{ $buku->judul_buku }}</strong> (Kode: {{ $buku->kode_buku }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($p->detil as $buku)
                                            <li class="mb-1">
                                                {{ $buku->pivot->jml_pinjam }} buku
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($p->detil as $buku)
                                            @php
                                                $tglDikembalikan = $buku->pivot->updated_at
                                                    ? \Carbon\Carbon::parse($buku->pivot->updated_at)->format('Y-m-d')
                                                    : date('Y-m-d');
                                            @endphp
                                            <li class="mb-1">
                                                @if ($buku->pivot->status == 1)
                                                    <span class="badge badge-warning">Dipinjam</span>
                                                @else
                                                    @if ($tglDikembalikan > $p->tanggal_kembali)
                                                        <span class="badge badge-danger">Dikembalikan Terlambat</span>
                                                    @else
                                                        <span class="badge badge-success">Kembali</span>
                                                    @endif
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection