<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetilPinjam extends Model
{
    use HasFactory;

    protected $table = 'detil_pinjams';
    protected $fillable = ['pinjam_id', 'kode_buku', 'jml_pinjam', 'status'];

    // Relasi ke tabel bukus
    public function tampil()
    {
        return $this->belongsTo(Buku::class, 'kode_buku', 'kode_buku');
    }

    // Relasi ke tabel pinjams
    public function balik_detil()
    {
        return $this->belongsTo(Pinjam::class, 'pinjam_id', 'id');
    }
}