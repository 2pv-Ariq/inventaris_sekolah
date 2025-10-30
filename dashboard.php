<?php
include 'config.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Inventaris Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">
    <header class="header">
        <h1>🏫 Sistem Inventaris Sekolah</h1>
        <div class="user-info">
            <span>👋 Halo, <strong><?= htmlspecialchars($user['username']) ?></strong></span>
            <span class="role-tag"><?= ucfirst($role) ?></span>
            <a href="logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </header>

    <main class="dashboard-content">
        <?php if ($role == 'admin'): ?>
            <div class="menu-grid">
                <a href="inventaris.php" class="menu-card">
                    <div class="icon">📦</div>
                    <div class="label">Kelola Inventaris</div>
                </a>

                <!-- <a href="users.php" class="menu-card">
                    <div class="icon">👥</div>
                    <div class="label">Kelola Pengguna</div>
                </a> -->

                <a href="laporan.php" class="menu-card">
                    <div class="icon">📊</div>
                    <div class="label">Laporan & Statistik</div>
                </a>
            </div>
        <?php else: ?>
            <div class="menu-grid">
                <a href="lihat_inventaris.php" class="menu-card">
                    <div class="icon">📋</div>
                    <div class="label">Lihat Inventaris Sekolah</div>
                </a>

                <a href="profil.php" class="menu-card">
                    <div class="icon">🙍‍♂️</div>
                    <div class="label">Profil Saya</div>
                </a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <p>© <?= date("Y") ?> Sistem Inventaris Sekolah | SMK Hidayah Semarang</p>
    </footer>
</div>

</body>
</html>
