<?php
include 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'siswa') {
    header("Location: dashboard.php");
    exit;
}

// Pencarian
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = trim($_GET['cari']);
    $query = mysqli_query($conn, "SELECT * FROM inventaris WHERE nama_barang LIKE '%$keyword%' OR keterangan LIKE '%$keyword%' ORDER BY id DESC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lihat Inventaris Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container container-wide">
    <header class="header">
        <h1>📋 Lihat Inventaris Sekolah</h1>
        <div class="user-info">
            <span>👋 Halo, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
            <span class="role-tag">Siswa</span>
            <a href="logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </header>

    <main class="content">
        <form method="get" class="search-box">
            <input type="text" name="cari" placeholder="🔍 Cari nama barang atau keterangan..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn">Cari</button>
            <?php if ($keyword != ""): ?>
                <a href="lihat_inventaris.php" class="btn-reset">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrapper">
            <table class="table-data">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
                <?php
                if (mysqli_num_rows($query) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>" . htmlspecialchars($row['nama_barang']) . "</td>
                                <td>" . htmlspecialchars($row['jumlah']) . "</td>
                                <td>" . htmlspecialchars($row['keterangan']) . "</td>
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;color:#777;'>Tidak ada data ditemukan.</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="footer-actions">
            <a href="dashboard.php" class="btn">⬅ Kembali ke Dashboard</a>
        </div>
    </main>

    <footer class="footer">
        <p>© <?= date("Y") ?> Sistem Inventaris Sekolah | Siswa</p>
    </footer>
</div>
</body>
</html>
