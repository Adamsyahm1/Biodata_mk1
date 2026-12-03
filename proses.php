
<?php

session_start();

// Membaca data daripada borang
$nama = $_POST['nama'];
$ic = $_POST['ic'];
$pendaftaran = $_POST['pendaftaran'];
$kursus = $_POST['kursus'];
$semester = $_POST['semester'];
$jantina = $_POST['jantina'];
$telefon = $_POST['telefon'];
$alamat = $_POST['alamat'];

// Menyimpan data dalam SESSION
$_SESSION['nama'] = $nama;
$_SESSION['ic'] = $ic;
$_SESSION['pendaftaran'] = $pendaftaran;
$_SESSION['kursus'] = $kursus;
$_SESSION['semester'] = $semester;
$_SESSION['jantina'] = $jantina;
$_SESSION['telefon'] = $telefon;
$_SESSION['alamat'] = $alamat;

// Pergi ke halaman papar.php
header("Location: papar.php");
exit();

?>
