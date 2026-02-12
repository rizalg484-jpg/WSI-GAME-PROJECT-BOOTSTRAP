<?php
include "pagination.php";

// hapus data
if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    unset($_SESSION['transaksi'][$index]);
    $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);
    header("Location: belajar.php");
    exit;
}
?>

<div class="container mt-4 mb-5">
<div class="card shadow">
<div class="card-header bg-dark text-white">
    Riwayat Transaksi
</div>
<div class="card-body">

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Game</th>
    <th>ID</th>
    <th>Server</th>
    <th>Nominal</th>
    <th>Harga</th>
    <th>Metode</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
if (count($data_pagination) > 0) {
    foreach ($data_pagination as $i => $row) {
        $index_asli = $start + $i;
?>

<tr>
<td><?= $index_asli + 1 ?></td>
<td><?= $row['game'] ?></td>
<td><?= $row['user_id'] ?></td>
<td><?= $row['server'] ?></td>
<td><?= $row['nominal'] ?></td>
<td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
<td><?= $row['metode'] ?></td>
<td><?= $row['tanggal'] ?></td>
<td>
<a href="?hapus=<?= $index_asli ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin hapus transaksi?')">
   Hapus
</a>
</td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='9' class='text-center'>Belum ada transaksi</td></tr>";
}
?>

</tbody>
</table>

<!-- Pagination Button -->
<nav>
<ul class="pagination justify-content-center">

<?php if ($halaman_aktif > 1) { ?>
<li class="page-item">
<a class="page-link" href="?page=<?= $halaman_aktif-1 ?>">Previous</a>
</li>
<?php } ?>

<?php for ($i = 1; $i <= $total_halaman; $i++) { ?>
<li class="page-item <?= ($i == $halaman_aktif) ? 'active' : '' ?>">
<a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
</li>
<?php } ?>

<?php if ($halaman_aktif < $total_halaman) { ?>
<li class="page-item">
<a class="page-link" href="?page=<?= $halaman_aktif+1 ?>">Next</a>
</li>
<?php } ?>

</ul>
</nav>

</div>
</div>
</div>
