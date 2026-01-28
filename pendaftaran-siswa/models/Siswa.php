<?php
include "config/database.php";

class Siswa {

    public function getAll() {
        global $conn;
        return mysqli_query($conn, "SELECT * FROM siswa");
    }

    public function count() {
        global $conn;
        $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM siswa");
        return mysqli_fetch_assoc($q)['total'];
    }

    public function tambah($nama, $nisn, $jurusan) {
        global $conn;
        mysqli_query($conn, "INSERT INTO siswa VALUES (NULL,'$nama','$nisn','$jurusan')");
    }

    public function getById($id) {
        global $conn;
        return mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
    }

    public function update($id, $nama, $nisn, $jurusan) {
        global $conn;
        mysqli_query($conn, "UPDATE siswa SET nama='$nama', nisn='$nisn', jurusan='$jurusan' WHERE id=$id");
    }

    public function hapus($id) {
        global $conn;
        mysqli_query($conn, "DELETE FROM siswa WHERE id=$id");
    }
}
