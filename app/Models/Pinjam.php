<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    use HasFactory;

    protected $table = 'pinjams';
    protected $fillable = ['tanggal_pinjam', 'tanggal_kembali', 'nim', 'pegawai_id'];

    public function detil()
    {
        return $this->belongsToMany(Buku::class, 'detil_pinjams', 'pinjam_id', 'kode_buku', 'id', 'kode_buku')
            ->withPivot('id', 'jml_pinjam', 'status')
            ->withTimestamps();
    }

    // relasi ke tabel mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}