<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Home - Top Up Game</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.hero {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    padding: 80px 0;
}
</style>

</head>
<body>

<?php include "navbar.php"; ?>

<!-- HERO -->
<section class="hero text-center">
<div class="container">
    <h1 class="display-4 fw-bold">Top Up Game Cepat & Aman 🎮</h1>
    <p class="lead">Mobile Legends • Free Fire • PUBG Mobile</p>
    <a href="belajar.php" class="btn btn-warning btn-lg mt-3">
        Mulai Top Up Sekarang
    </a>
</div>
</section>

<!-- FITUR -->
<div class="container mt-5">
<div class="row text-center">

<div class="col-md-4 mb-3">
<div class="card shadow">
<div class="card-body">
<h5>⚡ Proses Cepat</h5>
<p>Top up langsung masuk dalam hitungan detik.</p>
</div>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card shadow">
<div class="card-body">
<h5>🔒 Aman & Terpercaya</h5>
<p>Data transaksi aman dan terlindungi.</p>
</div>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card shadow">
<div class="card-body">
<h5>💰 Harga Terjangkau</h5>
<p>Harga bersaing dan banyak promo menarik.</p>
</div>
</div>
</div>

</div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
© 2026 Top Up Game
</footer>

</body>
</html>
