<?php
$hasil = "";

// CEK BILANGAN
if (isset($_POST['cek'])) {

    $nilai = $_POST['nilai'];

    // Bilangan Prima
    if ($nilai > 1) {
        $prima = true;

        for ($i = 2; $i <= $nilai / 2; $i++) {
            if ($nilai % $i == 0) {
                $prima = false;
                break;
            }
        }

        if ($prima) {
            $hasil .= "Termasuk Bilangan Prima";
        } else {
            $hasil .= "Bukan Bilangan Prima";
        }
    } else {
        $hasil .= "Bukan Bilangan Prima";
    }
}
?>

<h2>Form Pengecekan Bilangan</h2>

<form method="POST">

Masukkan Bilangan : <br>
<input type="number" name="nilai" required><br><br>

<button type="submit" name="cek">Cek</button>
<button type="reset">Ulang</button>

</form>

<hr>

<h3>Hasil :</h3>
<?= $hasil ?>
