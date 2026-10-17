<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_tugas_akhir";
$port = 3306;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$daftar_bidang = ["Sistem Informasi", "Teknologi Informasi", "Informatika"];
?>
