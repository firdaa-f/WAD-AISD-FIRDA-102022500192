<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM topik WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Topik</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Edit Topik</h1>

    <div class="form">
        <form action="proses-edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <label><b>Nama Topik</b></label>
            <input type="text" name="nama_topik" value="<?= htmlspecialchars($data['nama_topik']); ?>" required>

            <label><b>Bidang Ilmu</b></label>
            <select name="bidang_ilmu" required>
                <?php foreach ($daftar_bidang as $bidang) : ?>
                    <option value="<?= $bidang; ?>" <?= ($data['bidang_ilmu'] == $bidang) ? 'selected' : ''; ?>>
                        <?= $bidang; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label><b>Kata Kunci</b></label>
            <input type="text" name="kata_kunci" value="<?= htmlspecialchars($data['kata_kunci']); ?>" required>

            <label><b>Deskripsi Fokus</b></label>
            <textarea name="deskripsi" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="index.php">Batal</a>
        </form>
    </div>

</body>
</html>
