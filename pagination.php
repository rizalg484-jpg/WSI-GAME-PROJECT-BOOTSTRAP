<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}

$data = $_SESSION['transaksi'];

$limit = 5; // jumlah data per halaman
$total_data = count($data);
$total_halaman = ceil($total_data / $limit);

$halaman_aktif = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($halaman_aktif < 1) $halaman_aktif = 1;
if ($halaman_aktif > $total_halaman) $halaman_aktif = $total_halaman;

$start = ($halaman_aktif - 1) * $limit;

// ambil data sesuai halaman
$data_pagination = array_slice($data, $start, $limit);
?>
