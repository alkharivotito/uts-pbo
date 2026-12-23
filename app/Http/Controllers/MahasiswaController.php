<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $jumlah_buku = DB::table('bukus')->count();
        $jumlah_anggota = DB::table('mahasiswas')->count();

        return view('index' , [
            'jumlah_buku' => $jumlah_buku,
            'jumlah_anggota' => $jumlah_anggota,
        ]);
    }

    public function create(Request $request)
    {
        $post = DB::table('mahasiswas')->get();
        return view('mahasiswa.tambah', ['postingan' => $post]);
    }

    public function tambah_baru()
    {
        return view('mahasiswa.tambah_form');
    }

    public function store(Request $request)
    {
        $nim = trim($request->nim);
        $cekNim = DB::table('mahasiswas')->where('nim', $nim)->exists();

        if ($cekNim) {
            return redirect('/mahasiswa/tambah')->with('error', 'NIM sudah ada!');
        }

        DB::table('mahasiswas')->insert([
            'nim' => $nim,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);

        return redirect('/mahasiswa/tambah')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mhs = DB::table('mahasiswas')->where('nim', $id)->get();
        return view('mahasiswa.edit_form', ['mahasiswa' => $mhs]);
    }

    public function update(Request $request, $id)
    {
        DB::table('mahasiswas')->where('nim', $id)->update([
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);

        return redirect('/mahasiswa/tambah');
    }

    public function destroy($id)
    {
        DB::table('mahasiswas')->where('nim', $id)->delete();
        return redirect('/mahasiswa/tambah');
    }
}