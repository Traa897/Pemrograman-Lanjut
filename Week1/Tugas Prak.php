<?php
		
$nama_depan = "Patra";
$nama_belakang = "Ananda";
$angka_satu = 61;
$angka_dua = 10;

		echo "<h1>Halo, selamat datang " . $nama_depan . " " . $nama_belakang . "!</h1>";
		echo "<hr>";

		$hasil_tambah = $angka_satu + $angka_dua;
		echo "Hasil penjumlahan " . $angka_satu . " + " . $angka_dua . " adalah: " . $hasil_tambah;
		echo "<br>"; 

		$hasil_kurang = $angka_satu - $angka_dua;
		echo "Hasil pengurangan " . $angka_satu . " - " . $angka_dua . " adalah: " . $hasil_kurang;
?>