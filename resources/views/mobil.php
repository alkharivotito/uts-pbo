<?php
class Mobil {
 // properti (atribut)
 public $merek;
 public $warna;
 private $kecepatan = 0; // contoh enkapsulasi (tetap private)
 // konstruktor: dipanggil saat objek dibuat
 public function __construct($merek, $warna) {
 $this->merek = $merek;
 $this->warna = $warna;
 }
 // method tanpa tipe data (tidak ada :void)
 public function maju($kmh) {
 $this->kecepatan = $kmh;
 }
 // method tanpa tipe data kembalian (:string)
 public function info() {
 return "Mobil: {$this->merek}, Warna: {$this->warna}, Kecepatan:{$this->kecepatan} km/h";
 }
}
// penggunaan (instansiasi)
$toyota = new Mobil("Toyota Avanza", "Putih");
$toyota->maju(60);
echo $toyota->info(); // Mobil: Toyota Avanza, Warna: Putih, Kecepatan: 60km/h
?>