<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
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
        <h2>Edit Siswa</h2>
        <form method="post">
            <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
            <input type="text" name="nisn" value="<?= $row['nisn'] ?>" required>
            <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" required>
            <button>Update</button>
        </form>
    </div>
</div>

</body>
</html>
