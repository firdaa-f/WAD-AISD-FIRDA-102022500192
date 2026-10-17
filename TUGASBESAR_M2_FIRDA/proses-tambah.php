<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_topik  = $_POST['nama_topik'];
    $bidang_ilmu = $_POST['bidang_ilmu'];
    $kata_kunci  = $_POST['kata_kunci'];
    $deskripsi   = $_POST['deskripsi'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO topik (nama_topik, bidang_ilmu, kata_kunci, deskripsi) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nama_topik, $bidang_ilmu, $kata_kunci, $deskripsi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=Topik berhasil ditambahkan");

    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
}
?>
