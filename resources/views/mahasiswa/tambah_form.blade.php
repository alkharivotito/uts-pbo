@extends('master.master')

@section('content')
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Tambah Mahasiswa</h1>
            </div>
            <form class="user" action="/mahasiswa/tambah/data">
                <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="nim" name="nim"
                        placeholder="Nim (maksimal 8 karakter)" value="{{ old('nim') }}">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="nama" name="nama"
                        placeholder="Nama" value="{{ old('nama') }}">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="tempat_lahir" name="tempat_lahir"
                        placeholder="Tempat Lahir" value="{{ old('tempat_lahir') }}">
                </div>
                <div class="form-group">
                    <input type="date" class="form-control form-control-user" id="tgl_lahir" name="tgl_lahir"
                        placeholder="YYYY-MM-DD">
                </div>
                <div class="form-group">
                    <input type="number" class="form-control form-control-user" id="prodi_id" name="prodi_id"
                        placeholder="Id Prodi (angka, misal: 1)">
                </div>
                <div class="form-group">
                    <input type="number" class="form-control form-control-user" id="th_masuk" name="th_masuk"
                        placeholder="Tahun Masuk (angka, misal: 2024)">
                </div>
                <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                <hr>
                <a href="/mahasiswa/tambah" class="btn btn-secondary btn-user btn-block">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection