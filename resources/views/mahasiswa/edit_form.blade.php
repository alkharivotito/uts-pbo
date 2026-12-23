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
                <h1 class="h4 text-gray-900 mb-4">Edit Mahasiswa</h1>
            </div>
            @foreach($mahasiswa as $s)
            <form class="user" action="/mahasiswa/update/{{ $s->nim }}">
                <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="nim" name="nim"
                        placeholder="Nim" value="{{ $s->nim }}" readonly>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="nama" name="nama"
                        placeholder="Nama" value="{{ $s->nama }}">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control form-control-user" id="tempat_lahir" name="tempat_lahir"
                        placeholder="Tempat Lahir" value="{{ $s->tempat_lahir }}">
                </div>
                <div class="form-group">
                    <input type="date" class="form-control form-control-user" id="tgl_lahir" name="tgl_lahir"
                        value="{{ $s->tgl_lahir }}">
                </div>
                <div class="form-group">
                    <input type="number" class="form-control form-control-user" id="prodi_id" name="prodi_id"
                        placeholder="Id Prodi" value="{{ $s->prodi_id }}">
                </div>
                <div class="form-group">
                    <input type="number" class="form-control form-control-user" id="th_masuk" name="th_masuk"
                        placeholder="Tahun Masuk" value="{{ $s->th_masuk }}">
                </div>
                <button type="submit" class="btn btn-primary btn-user btn-block">Update</button>
                <hr>
                <a href="/mahasiswa/tambah" class="btn btn-secondary btn-user btn-block">
                    Kembali
                </a>
            </form>
            @endforeach
        </div>
    </div>
</div>
@endsection