<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="index.php?menu=dashboard">Dashboard</a>
    <a href="index.php?menu=siswa" class="active">Data Siswa</a>
</div>

<div class="content">

    <div class="page-header">
        <div>
            <h1>Data Siswa</h1>
            <p>Manajemen data pendaftaran siswa</p>
        </div>
        <a href="index.php?menu=siswa&aksi=tambah" class="btn-primary">
            + Tambah Siswa
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($data) > 0) : ?>
                    <?php while ($r = mysqli_fetch_assoc($data)) : ?>
                        <tr>
                            <td><?= htmlspecialchars($r['nama']) ?></td>
                            <td><?= htmlspecialchars($r['nisn']) ?></td>
                            <td>
                                <span class="badge">
                                    <?= htmlspecialchars($r['jurusan']) ?>
                                </span>
                            </td>
                            <td class="action">
                                <a href="index.php?menu=siswa&aksi=edit&id=<?= $r['id'] ?>" class="edit">Edit</a>
                                <a href="index.php?menu=siswa&aksi=hapus&id=<?= $r['id'] ?>"
                                   class="delete"
                                   onclick="return confirm('Yakin hapus data ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:20px;">
                            Data siswa belum ada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
