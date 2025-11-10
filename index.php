<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Boz</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<header class="navbar">
    <img src="img UTS\WhatsApp Image 2025-11-10 at 00.26.14_19758382.jpg" class="logo" alt="Logo">
</header>

<section class="hero">
    <h1>Welcome To Dealer Boz!</h1>
    <h3>“Ganti mobil tanpa pusing! Proses cepat, harga pas di hati!”</h3>

    <div class="filter-container">
        <button class="filter-btn active" data-filter="all">Tampilkan Semua</button>
        <button class="filter-btn" data-filter="Motor">Motor</button>
        <button class="filter-btn" data-filter="Mobil">Mobil</button>
    </div>
</section>

<section class="product-section">
<?php 
$products = [
    ["img UTS/Motor Sport.jpg","Motor Sport",120000000,"Motor",],
    ["img UTS/Motor Aerox.jpg","Motor Aerox",30000000,"Motor"],
    ["img UTS/Motor Scopy.jpg","Motor Scopy",15000000,"Motor"],
    ["img UTS/Mobil Sport.jpg","Mobil Sport",700000000,"Mobil"],
    ["img UTS/Mobil Sedan.jpg","Mobil Sedan",240000000,"Mobil"],
    ["img UTS/Mobil Kolbak.jpg","Mobil Kolbak",130000000,"Mobil"],
];

foreach($products as $p): ?>
<div class="card card-item" data-category="<?= $p[3] ?>">
    <img src="<?= $p[0] ?>" alt="" class="product-img">
    <h4><?= $p[1] ?></h4>
    <p><?= $p[3] ?></p>
    <p class="price">Rp <?= number_format($p[2],0,",",".") ?></p>
    <button class="add-cart">Tambah ke Keranjang</button>
</div>
<?php endforeach; ?>
</section>

<section class="cart-section">
    <h2>Keranjang Belanja</h2>
    <table class="cart-table">
        <tbody id="cart-body"></tbody>
    </table>
    <h3 id="cart-total">Total: Rp 0</h3>
</section>

<footer class="footer">
    &copy; Dealer Boz | UTS Pemograman Internet
</footer>

<script src="script.js"></script>
</body>
</html>