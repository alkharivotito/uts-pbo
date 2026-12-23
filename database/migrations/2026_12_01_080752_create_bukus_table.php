<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->integer('kode_buku')->unique();
            $table->string('judul_buku');
            $table->integer('tahun_terbit');
            $table->integer('jumlah');
            $table->integer('pengarang_id');
            $table->integer('penerbit_id');
            $table->integer('rak_kode_rak');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
