<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container container-small">
    <header class="header">
        <h1>👤 Profil Pengguna</h1>
        <div class="user-info">
            <span>Halo, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
            <span class="role-tag"><?= ucfirst($_SESSION['user']['role']) ?></span>
            <a href="logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </header>

    <main class="content">
        <div class="profile-card">
            <div class="profile-avatar">
                <div class="avatar-circle"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
            </div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($user['username']) ?></h2>
                <p><strong>Role:</strong> <?= ucfirst($user['role']) ?></p>
                <p><strong>ID User:</strong> <?= htmlspecialchars($user['id']) ?></p>
                <!-- <p><strong>Tanggal Bergabung:</strong> <?= htmlspecialchars($user['created_at'] ?? '-') ?></p> -->
            </div>
        </div>

        <div class="footer-actions">
            <a href="dashboard.php" class="btn">⬅ Kembali ke Dashboard</a>
        </div>
    </main>

    <footer class="footer">
        <p>© <?= date("Y") ?> Sistem Inventaris Sekolah</p>
    </footer>
</div>
</body>
</html>
