<?php
include "models/Siswa.php";

$siswa = new Siswa();
$totalSiswa = $siswa->count();

// contoh data tambahan (dummy, tanpa file baru)
$tanggal = date("d M Y");
$jam = date("H:i");

include "views/dashboard/index.php";
