<?php
	$nama_lengkap = "Patra Ananda";
	$nim = "10241061";
	$jurusan = "Jurusan Teknik Elektro Informatika dan Bisnis";
	$tahun_lahir = 2006;
	$tahun_sekarang = 2025; // opsional: (int) date('Y')

	$umur = $tahun_sekarang - $tahun_lahir;

	echo "<h1>Biodata Saya</h1>";
	echo "<p>Nama: $nama_lengkap</p>";  
	echo "<p>NIM: $nim</p>";
	echo "<p>Jurusan: $jurusan</p>";
	echo "<p>Umur: $umur tahun</p>";
?>