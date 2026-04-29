<?php
session_start();
include 'koneksi.php';

// cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// ambil favorit
$favorit = isset($_SESSION['favorit']) ? $_SESSION['favorit'] : [];

// background
$bg = file_exists("gambar/bg_index.jpg") ? "gambar/bg_index.jpg" : "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Favorit</title>

<style>
body {
    font-family: Arial;
    margin: 0;
}

/* overlay */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
}

/* HEADER */
header {
    position: relative;
    z-index: 2;
    background: linear-gradient(90deg, #00c8ff, #c9c9c9);
    padding: 10px 0;
}

.header-content {
    max-width: 900px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.header-content h2 {
    margin: 0;
    font-size: 20px;
}

.header-btn {
    padding: 6px 12px;
    background: rgba(255,255,255,0.3);
    border-radius: 6px;
    text-decoration: none;
    color: white;
    transition: 0.3s;
}

.header-btn:hover {
    background: rgba(255,255,255,0.6);
}

/* container */
.container {
    position: relative;
    z-index: 2;
    padding: 30px;
}

/* grid */
.produk {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

/* 🔥 CARD ANIMASI FULL */
.card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 15px;
    color: white;

    opacity: 0;
    transform: translateY(30px) scale(0.95);
    animation: muncul 0.5s ease forwards;

    transition: all 0.3s ease;
}

/* 🔥 HOVER FULL (INI YANG KAMU MAU) */
.card:hover {
    opacity: 1;
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.4),
                0 0 15px rgba(255,255,255,0.2);
}

/* gambar */
.gambar {
    width: 100%;
    aspect-ratio: 2/3;
    overflow: hidden;
    border-radius: 8px;
}

.gambar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* text */
.harga {
    color: #00ff99;
    font-weight: bold;
}

/* button */
.btn {
    display: inline-block;
    text-align: center;
    padding: 10px 15px;
    margin-top: 10px;
    background: rgba(255,255,255,0.3);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background: rgba(255,255,255,0.6);
    transform: scale(1.05);
}

/* EMPTY */
.kosong {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 60vh;
    color: white;
    text-align: center;
    animation: muncul 0.6s ease;
}

.kosong-icon {
    font-size: 60px;
    margin-bottom: 10px;
    animation: goyang 1.5s infinite;
}

/* 🔥 ANIMASI MASUK */
@keyframes muncul {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 0.85;
        transform: translateY(0) scale(1);
    }
}

/* goyang */
@keyframes goyang {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(-10deg); }
    50% { transform: rotate(10deg); }
    75% { transform: rotate(-10deg); }
    100% { transform: rotate(0deg); }
}
</style>

</head>

<body style="<?php echo $bg ? "background: url('$bg') no-repeat center center/cover;" : "background: linear-gradient(90deg,#1e3c72,#2a5298);"; ?>">

<header>
    <div class="header-content">
        <h2>❤️ Comic Favorit</h2>
        <a href="index.php" class="header-btn">Kembali</a>
    </div>
</header>

<div class="container">

<?php if (!empty($favorit)) { ?>

<div class="produk">

<?php
$delay = 0;
foreach ($favorit as $id) {

    $data = mysqli_query($conn, "SELECT * FROM komik WHERE id='$id'");
    $d = mysqli_fetch_array($data);

    if ($d) {
?>

<div class="card" style="animation-delay: <?php echo $delay; ?>s;">

    <div class="gambar">
        <img src="gambar/<?php echo $d['gambar']; ?>">
    </div>

    <h4><?php echo $d['judul']; ?></h4>
    <p><?php echo $d['genre']; ?></p>

    <p class="harga">Rp <?php echo number_format($d['harga']); ?></p>

    <a class="btn" href="beli.php?id=<?php echo $d['id']; ?>">🛒 Beli</a>

</div>

<?php
        $delay += 0.1;
    }
}
?>

</div>

<?php } else { ?>

<div class="kosong">
    <div class="kosong-icon">💔</div>
    <h3>Belum ada comic favorit</h3>
    <p>Klik tombol ❤️ di halaman utama untuk menambahkan favorit</p>
    <a href="index.php" class="btn">🔎 Cari Comic</a>
</div>

<?php } ?>

</div>

</body>
</html>