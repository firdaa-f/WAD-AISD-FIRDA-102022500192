<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id          = $_POST['id'];
    $nama_topik  = $_POST['nama_topik'];
    $bidang_ilmu = $_POST['bidang_ilmu'];
    $kata_kunci  = $_POST['kata_kunci'];
    $deskripsi   = $_POST['deskripsi'];

    $stmt = mysqli_prepare($koneksi,
        "UPDATE topik SET nama_topik = ?, bidang_ilmu = ?, kata_kunci = ?, deskripsi = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nama_topik, $bidang_ilmu, $kata_kunci, $deskripsi, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=Topik berhasil diperbarui");
        
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
   
}
?>
