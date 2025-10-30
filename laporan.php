<?php
include 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}


$data = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC");


$total_barang = 0;
$total_jenis = mysqli_num_rows($data);
$inventaris = [];

while ($row = mysqli_fetch_assoc($data)) {
    $total_barang += $row['jumlah'];
    $inventaris[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container container-wide">
    <header class="header">
        <h1>📊 Laporan Inventaris Sekolah</h1>
        <div class="user-info">
            <span>👋 Halo, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
            <span class="role-tag">Admin</span>
            <a href="logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </header>

    <main class="content">
        <div class="stats-box">
            <div class="stat-card">
                <div class="stat-number"><?= $total_jenis ?></div>
                <div class="stat-label">Jenis Barang</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_barang ?></div>
                <div class="stat-label">Total Barang</div>
            </div>
        </div>

        <h2 class="section-title">📋 Rincian Data Inventaris</h2>

        <table class="table-data">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
            <?php if ($inventaris): $no = 1; ?>
                <?php foreach ($inventaris as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align:center;color:#777;">Belum ada data inventaris.</td></tr>
            <?php endif; ?>
        </table>

        <div class="footer-actions">
            <a href="dashboard.php" class="btn">⬅ Kembali ke Dashboard</a>
        </div>
    </main>

    <footer class="footer">
        <p>© <?= date("Y") ?> Laporan Inventaris Sekolah | SMK Hidayah Semarang</p>
    </footer>
</div>
</body>
</html>
