<?php

// buat perulangan menampilkan angka 1 sampai 31

for($i = 1; $i <= 31; $i++) {
    echo "Angka: $i<br>";
    if ($i == 23) {
        echo "Ini adalah tanggal lahir saya!<br>";
    }elseif ($i == 9) {
        echo "Ini adalah bulan lahir saya!<br>";
    }elseif ($i == 4) {
         echo "Ini adalah angka favorit saya!<br>";
    }
}