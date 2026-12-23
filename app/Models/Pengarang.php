<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengarang extends Model
{
    protected $table = 'pengarangs';
    protected $fillable = [
        'nama',
        'kebangsaan',
        'biodata',
    ];

    // relasi: satu pengarang bisa menulis banyak buku
    public function books(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}