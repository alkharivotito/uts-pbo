<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'kode_buku';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kode_buku', 'judul_buku', 'pengarang_id', 'jumlah'];
}