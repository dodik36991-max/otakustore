<?php
session_start();

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// tombol batal
if (isset($_GET['batal'])) {
    unset($_SESSION['keranjang']);
    header("Location: keranjang.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    position: relative;
}

body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
    z-index: 0;
}

.container {
    position: relative;
    z-index: 2;
    padding: 20px;
    color: white;
}

.produk {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 15px;
    color: white;

    opacity: 0.75;
    transform: scale(0.95);
    transition: 0.3s;
    animation: muncul 0.6s ease;
}

.card:hover {
    opacity: 1;
    transform: scale(1.05);
}

@keyframes muncul {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 0.75;
        transform: translateY(0);
    }
}

.gambar {
    width: 100%;
    aspect-ratio: 2 / 3;
    border-radius: 8px;
    overflow: hidden;
}

.gambar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.harga {
    color: #00ff99;
    font-weight: bold;
}

.total {
    margin-top: 20px;
    font-size: 22px;
    font-weight: bold;
    color: #00ff99;
}

/* 🔥 BUTTON ANIMASI KEREN (SAMA VIBE INDEX) */
.btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: rgba(255,255,255,0.15);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    margin-right: 10px;

    opacity: 0.85;
    transform: scale(0.95);
    transition: all 0.3s ease;

    box-shadow: 0 0 10px rgba(255,255,255,0.1);
}

/* hover animasi */
.btn:hover {
    opacity: 1;
    transform: scale(1.08);
    background: rgba(255,255,255,0.35);
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}
</style>

</head>

<body style="background: linear-gradient(90deg, #1e3c72, #2a5292);">

<div class="container">

<h2>🛒 Keranjang Kamu</h2>

<div class="produk">

<?php
if (!empty($_SESSION['keranjang'])) {

    foreach ($_SESSION['keranjang'] as $item) {

        echo "<div class='card'>";

        echo "<div class='gambar'>";
        echo "<img src='gambar/".$item['gambar']."' onerror=\"this.src='https://via.placeholder.com/150'\">";
        echo "</div>";

        echo "<h4>".$item['judul']."</h4>";
        echo "<p class='harga'>Rp ".number_format($item['harga'])."</p>";

        echo "</div>";

        $total += $item['harga'];
    }

} else {
    echo "<div class='card'>Keranjang masih kosong 😢</div>";
}
?>

</div>

<div class="total">
Total: Rp <?php echo number_format($total); ?>
</div>

<!-- BUTTON -->
<a class="btn" href="checkout.php">Checkout</a>
<a class="btn" href="index.php">🔍 Cari Buku</a>
<a class="btn" href="keranjang.php?batal=true" onclick="return confirm('Yakin mau kosongkan keranjang?')">❌ Batal</a>

</div>

</body>
</html>