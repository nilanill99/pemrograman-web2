<?php
// contoh variabel pada php
$nama = "Nila";
$nilai = 100;

if($nilai >= 80 && $nilai <=100) {
    $pesan = "Selamat $nama, Nilai anda adalah A.";
} elseif($nilai >= 70 && $nilai < 80) {
    $pesan = "Selamat $nama, Nilai Anda Adalah B.";
} elseif($nilai >= 60 && $nilai < 70) {
    $pesan = "Selamat $nama, Nilai Anda Adalah C.";
} elseif($nilai >= 50 && $nilai < 60) {
    $pesan = "Selamat $nama, Nilai Anda Adalah D.";
} else {
    $pesan = "<b>(-) Error</b><br> Nilai Anda tidak valid.";
}
echo "$pesan";