<?php
include 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$message = "";
$editMode = false;
$editData = null;


if (isset($_POST['add'])) {
    $nama = trim($_POST['nama']);
    $jumlah = (int) $_POST['jumlah'];
    $ket = trim($_POST['keterangan']);

    if ($nama && $jumlah > 0) {
        $insert = mysqli_query($conn, "INSERT INTO inventaris (nama_barang, jumlah, keterangan) 
                                       VALUES ('$nama','$jumlah','$ket')");
        $message = $insert ? "✅ Barang berhasil ditambahkan!" : "❌ Gagal menambahkan barang.";
    } else {
        $message = "⚠️ Nama barang dan jumlah wajib diisi!";
    }
}


if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM inventaris WHERE id=$editId");
    if (mysqli_num_rows($res) > 0) {
        $editMode = true;
        $editData = mysqli_fetch_assoc($res);
    } else {
        $message = "❌ Data tidak ditemukan.";
    }
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $jumlah = (int) $_POST['jumlah'];
    $ket = trim($_POST['keterangan']);

    if ($nama && $jumlah > 0) {
        $update = mysqli_query($conn, "UPDATE inventaris SET 
                                       nama_barang='$nama',
                                       jumlah='$jumlah',
                                       keterangan='$ket' WHERE id=$id");
        $message = $update ? "✅ Data berhasil diperbarui!" : "❌ Gagal memperbarui data.";
    } else {
        $message = "⚠️ Nama barang dan jumlah wajib diisi!";
    }
    $editMode = false;
}


if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM inventaris WHERE id=$id");
    $message = "🗑️ Data berhasil dihapus.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Inventaris Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container container-wide">
    <h2>📦 Kelola Inventaris Sekolah</h2>

    <?php if ($message): ?>
        <div class="msg <?= (strpos($message, '❌') !== false) ? 'error' : '' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
    

   
    <form method="post" class="form-box">
        <?php if ($editMode): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($editData['nama_barang']) ?>" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="<?= htmlspecialchars($editData['jumlah']) ?>" required>

            <label>Keterangan</label>
            <input type="text" name="keterangan" value="<?= htmlspecialchars($editData['keterangan']) ?>">

            <button type="submit" name="update" class="btn-save">💾 Simpan Perubahan</button>
            <a href="inventaris.php" class="btn cancel">Batal</a>
        <?php else: ?>
            <label>Nama Barang</label>
            <input type="text" name="nama" placeholder="Contoh: Laptop ASUS" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" placeholder="Contoh: 10" required>

            <label>Keterangan</label>
            <input type="text" name="keterangan" placeholder="Opsional">

            <button type="submit" name="add" class="btn-add">+ Tambah Barang</button>
        <?php endif; ?>
    </form>

  
    <table class="table-data">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC");
        $no = 1;
        if (mysqli_num_rows($res) > 0):
            while ($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['jumlah']) ?></td>
                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="actions">
                        <a href="?edit=<?= $row['id'] ?>" class="edit">✏️ Edit</a>
                        <a href="?hapus=<?= $row['id'] ?>" class="delete"
                           onclick="return confirm('Yakin ingin menghapus <?= $row['nama_barang'] ?>?')">🗑️ Hapus</a>
                    </td>
                </tr>
            <?php endwhile;
        else: ?>
            <tr><td colspan="5" style="text-align:center;color:#777;">Belum ada data inventaris.</td></tr>
        <?php endif; ?>
    </table>

    <div class="footer">
        <a href="dashboard.php" class="btn">⬅ Kembali</a>
    </div>
</div>
</body>
</html>
