<?php
// File: /index.php (Dashboard)

// Ubah path require untuk header dan footer karena file ini ada di root
// File: /templates/header.php
// Mulai session di setiap halaman yang dilindungi
session_start();

// Cek apakah pengguna sudah login atau belum
// Jika belum, arahkan ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Koperasi</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="app-container">
        <nav class="sidebar">
            <h2>Koperasi XYZ</h2>
            <ul>
                <li><a href="index.php">📊 Dashboard</a></li>
                <li><a href="anggota_crud/index.php">👥 Manajemen Anggota</a></li>
                <li><a href="simpanan_crud/index.php">💰 Manajemen Simpanan</a></li>
                <li><a href="pinjaman_crud/index.php">💸 Manajemen Pinjaman</a></li>
                <li><a href="kasir_crud/index.php">👤 Manajemen Kasir</a></li>
                <li><a href="auth/logout.php">🔑 Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <h1>Selamat Datang di Sistem Koperasi</h1>
            <p>Silakan pilih menu di samping untuk mulai mengelola data.</p>
        </main>
    </div>
</body>

</html>