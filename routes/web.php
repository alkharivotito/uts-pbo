<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PengarangController;
use App\Http\Controllers\PeminjamanController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/mobil', function () {
    return view('mobil');
});

Route::get('/mhs', function () {
    return view('contoh.tampilan');
});

Route::get('/mhs', function () {
    return view('contoh.home');
});

Route::get('/mhs/show', function () {
    return view('contoh.tampil_data');
});

Route::get('/mhs/about', function () {
    return view('contoh.about');
});

Route::get('/josjis', function () {
    return view('master.master');
});

Route::get('/mahasiswa', [MahasiswaController::class,'index']) -> name('mhs');

Route::get('/mhs/show', [\App\Http\Controllers\CobaController:: class,'index']);

//route untuk mahasiswa
Route::get('/', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);
Route::get('/mahasiswa/tambah/form', [MahasiswaController::class, 'tambah_baru']);
Route::get('/mahasiswa/tambah/data', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{nim}', [MahasiswaController::class, 'edit']);
Route::get('/mahasiswa/update/{nim}', [MahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{nim}', [MahasiswaController::class, 'destroy']);

//route untuk prodi
Route::get('/prodi', [ProdiController::class, 'index']);
Route::post('/prodi/tambah', [ProdiController::class, 'store']);
Route::get('/edit/{kode_prodi}', [ProdiController::class, 'edit'])->name('edit-prodi');
Route::post('/prodi/edit-prodi', [ProdiController::class, 'update'])->name('edit-proses');
Route::delete('/delete/{kode_prodi}', [ProdiController::class, 'destroy'])->name('delete');

//route untuk buku
Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku/tambah', [BukuController::class, 'store']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('edit-buku');
Route::post('/buku/edit-buku', [BukuController::class, 'update'])->name('edit-buku-proses');
Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy'])->name('delete-buku');

// Route untuk Pengarang (Eloquent ORM)
Route::get('/pengarang', [PengarangController::class, 'index'])->name('pengarang.index');
Route::post('/pengarang/tambah', [PengarangController::class, 'store'])->name('pengarang.store');
Route::get('/pengarang/edit/{id}', [PengarangController::class, 'edit'])->name('pengarang.edit');
Route::post('/pengarang/update/{pengarang}', [PengarangController::class, 'update'])->name('pengarang.update');
Route::delete('/pengarang/delete/{pengarang}', [PengarangController::class, 'destroy'])->name('pengarang.destroy');

// Route untuk Peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman/autocomplete', [PeminjamanController::class, 'aksiAutoComplete'])->name('peminjam.cari');
Route::post('/peminjaman/buku/autocomplete', [PeminjamanController::class, 'getDataBuku'])->name('peminjam.buku');
Route::post('/peminjaman/tambah', [PeminjamanController::class, 'store'])->name('peminjam.tambah');
Route::get('/daftar-peminjaman', [PeminjamanController::class, 'laporan'])->name('peminjaman.laporan');

// Route untuk Pengembalian
Route::get('/kembali', [PeminjamanController::class, 'indexKembali'])->name('peminjam.kembali.index');
Route::get('/kembali/{nim}', [PeminjamanController::class, 'show'])->name('kembali.nim');
Route::post('/kembali/tambah', [PeminjamanController::class, 'showKembali'])->name('kembali.tambah');