<?php
$menu = $_GET['menu'] ?? 'dashboard';

if ($menu == 'dashboard') {
    include "controllers/DashboardController.php";
} else {
    include "controllers/SiswaController.php";
}
