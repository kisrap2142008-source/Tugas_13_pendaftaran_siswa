<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="index.php?menu=dashboard" class="active">Dashboard</a>
    <a href="index.php?menu=siswa">Data Siswa</a>
</div>

<div class="content">

    <div class="dashboard-hero">
        <div>
            <h1>Selamat Datang 👋</h1>
            <p>Sistem Pendaftaran Siswa</p>
            <span><?= $tanggal ?> • <?= $jam ?></span>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dash-card blue">
            <div>
                <h3>Total Siswa</h3>
                <h1><?= $totalSiswa ?></h1>
                <span>Data terdaftar</span>
            </div>
        </div>

        <div class="dash-card green">
            <div>
                <h3>Status Sistem</h3>
                <h1>AKTIF</h1>
                <span>Semua normal</span>
            </div>
        </div>

        <div class="dash-card dark">
            <div>
                <h3>Admin</h3>
                <h1>Online</h1>
                <span>Siap digunakan</span>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>📊 Ringkasan Sistem</h2>
        <p>Sistem digunakan untuk pengelolaan data siswa secara digital dan profesional.</p>
    </div>

</div>
</body>
</html>
