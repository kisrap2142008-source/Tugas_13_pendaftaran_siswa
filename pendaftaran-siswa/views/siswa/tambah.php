<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="index.php?menu=dashboard">Dashboard</a>
    <a href="index.php?menu=siswa">Data Siswa</a>
</div>

<div class="content">
    <div class="card">
        <h2>Tambah Siswa</h2>
        <form method="post">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="nisn" placeholder="NISN" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
            <button>Simpan</button>
        </form>
    </div>
</div>

</body>
</html>
