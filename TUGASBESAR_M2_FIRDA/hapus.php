<?php
include 'koneksi.php';

$id =$_GET['id'] ?? null;

if ($id) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM topik WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=Topik berhasil dihapus");
      
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");

}
?>
