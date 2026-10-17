<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM topik ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Topik dan Bidang Minat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Data Topik dan Bidang Minat</h1>

    <?php if (isset($_GET['pesan'])) : ?>
        <p style="text-align:center;"><b><?= htmlspecialchars($_GET['pesan']); ?></b></p>
    <?php endif; ?>

    <div class="form">
        <h2>Tambah topik</h2>

        <form action="proses-tambah.php" method="POST">

        <label><b>Nama Topik</b></label>
        <input type="text" name="nama_topik" placeholder="Masukkan nama topik" required>

        <label><b>bidang Ilmu</b></label>
        <select name="bidang_ilmu" required>
            <option value="">Pilih bidang ilmu</option>
            <option>Sistem Informasi</option>
            <option>Teknologi Informasi</option>
            <option>Informatika</option>
        </select>

        <label><b>Kata Kunci</b></label>
        <input type="text" name="kata_kunci" placeholder="Contoh: Database, AI" required>

        <label><b>Deskripsi Fokus</b></label>
        <textarea name="deskripsi" placeholder="Masukkan deskripsi" required></textarea>

        <button type="submit">Simpan</button>

        </form>
    </div>

    <h2>Daftar Topik</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Topik</th>
            <th>bidang Ilmu</th>
            <th>Kata Kunci</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        if ($result && mysqli_num_rows($result) > 0) :
            while ($row = mysqli_fetch_assoc($result)) :
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_topik']); ?></td>
            <td><?= htmlspecialchars($row['bidang_ilmu']); ?></td>
            <td><?= htmlspecialchars($row['kata_kunci']); ?></td>
            <td><?= htmlspecialchars($row['deskripsi']); ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'];?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus topik ini?')">Hapus</a>
            </td>
        </tr>
        <?php
            endwhile;
        else :
        ?>
        <tr>
            <td colspan="6" style="text-align:center;">Belum ada topik.</td>
        </tr>
        <?php endif; ?>
    </table>

</body>
</html>