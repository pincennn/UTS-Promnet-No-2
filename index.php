<?php 
$products = [
    ["img/ayam.jpg","Ayam",15000,"makanan"],
    ["img/burger.webp","Burger",13000,"makanan"],
    ["img/kentang.jpeg","Kentang",12000,"makanan"],
    ["img/es kopi.jpg","Es Kopi",10000,"minuman"],
    ["img/es teh.webp","Es Teh",5000,"minuman"],
    ["img/es jeruk.png","Es Jeruk",7000,"minuman"],
    ["img/aqua.jpg","Air Mineral",5000,"minuman"],
    ["img/es krim.webp","Es Krim",12000,"desert"],
    ["img/cake.jpg","Cake",13000,"desert"],
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Promnet No 2</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Knewave&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

</head>
<body>

<header class="navbar">
    <img src="img/logo fried chicken.png" class="logo" alt="Logo">
    <div class="header-title">
        Cun Fried Chicken
    </div>
</header>

<section class="hero">
    <h1>Selamat Datang di Cun Fried Chicken</h1>
    <h3>Ayam Apa yang Bikin Senyum? Ayam Cun!</h3>

    <div class="filter-container">
        <button class="filter-btn active" data-filter="all">Tampilkan Semua</button>
        <button class="filter-btn" data-filter="makanan">Makanan</button>
        <button class="filter-btn" data-filter="minuman">Minuman</button>
        <button class="filter-btn" data-filter="Desert">Dessert</button>
    </div>
</section>

<section class="product-section">
<?php foreach($products as $p): ?>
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
    &copy; Cun Fried Chicken No 1 | UTS Pemograman Internet
</footer>

<script src="script.js"></script>
</body>
</html>