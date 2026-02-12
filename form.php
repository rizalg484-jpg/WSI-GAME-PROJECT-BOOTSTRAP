<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}

if (isset($_POST['submit'])) {

    $game   = $_POST['game'];
    $user   = $_POST['user_id'];
    $server = $_POST['server'];
    $nominal= $_POST['nominal'];
    $metode = $_POST['metode'];

    $hargaList = [
        "86 Diamonds" => 20000,
        "172 Diamonds" => 40000,
        "257 Diamonds" => 60000
    ];

    $harga = $hargaList[$nominal];

    $data = [
        "game" => $game,
        "user_id" => $user,
        "server" => $server,
        "nominal" => $nominal,
        "harga" => $harga,
        "metode" => $metode,
        "tanggal" => date("d-m-Y H:i")
    ];

    $_SESSION['transaksi'][] = $data;
}
?>

<div class="container mt-4">
<div class="card shadow">
<div class="card-header bg-primary text-white">
    Form Top Up Game
</div>
<div class="card-body">

<form method="POST">

<div class="mb-3">
<label class="form-label">Pilih Game</label>
<select name="game" class="form-select" required>
    <option>Mobile Legends</option>
    <option>Free Fire</option>
    <option>PUBG Mobile</option>
</select>
</div>

<div class="mb-3">
<label>ID Game</label>
<input type="text" name="user_id" class="form-control" required>
</div>

<div class="mb-3">
<label>Server</label>
<input type="text" name="server" class="form-control" required>
</div>

<div class="mb-3">
<label>Nominal</label>
<select name="nominal" class="form-select">
    <option>86 Diamonds</option>
    <option>172 Diamonds</option>
    <option>257 Diamonds</option>
</select>
</div>

<div class="mb-3">
<label>Metode Pembayaran</label>
<select name="metode" class="form-select">
    <option>DANA</option>
    <option>OVO</option>
    <option>GoPay</option>
    <option>Transfer Bank</option>
</select>
</div>

<button type="submit" name="submit" class="btn btn-success w-100">
    Top Up Sekarang
</button>

</form>
</div>
</div>
</div>
