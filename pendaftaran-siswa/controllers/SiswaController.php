<?php
include "models/Siswa.php";

$siswa = new Siswa();
$aksi = $_GET['aksi'] ?? 'index';

if ($aksi == 'index') {
    $data = $siswa->getAll();
    include "views/siswa/index.php";
}

elseif ($aksi == 'tambah') {
    if ($_POST) {
        $siswa->tambah($_POST['nama'], $_POST['nisn'], $_POST['jurusan']);
        header("Location: index.php?menu=siswa");
    }
    include "views/siswa/tambah.php";
}

elseif ($aksi == 'edit') {
    $id = $_GET['id'];
    if ($_POST) {
        $siswa->update($id, $_POST['nama'], $_POST['nisn'], $_POST['jurusan']);
        header("Location: index.php?menu=siswa");
    }
    $row = mysqli_fetch_assoc($siswa->getById($id));
    include "views/siswa/edit.php";
}

elseif ($aksi == 'hapus') {
    $siswa->hapus($_GET['id']);
    header("Location: index.php?menu=siswa");
}
