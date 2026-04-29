<?php
session_start();
include 'koneksi.php';

// ambil user
$user = isset($_SESSION['user']) ? $_SESSION['user'] : '';

// jumlah keranjang
$jumlah = isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0;

// background
$bg = file_exists("gambar/bg_index.jpg") ? "gambar/bg_index.jpg" : "";

// hitung total
$total = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total += $item['harga'];
    }
}

// proses checkout
if (isset($_POST['submit'])) {
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $telepon  = $_POST['telepon'];
    $metode   = $_POST['metode'];
    $catatan  = $_POST['catatan'];

    // 🔥 SUDAH DIPERBAIKI DI SINI
    mysqli_query($conn, "INSERT INTO transaksi 
    (user, nama, alamat, hp, metode, catatan, total) 
    VALUES 
    ('$user','$nama','$alamat','$telepon','$metode','$catatan','$total')");

    unset($_SESSION['keranjang']);

    echo "<script>alert('Pesanan berhasil! 🎉'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    position: relative;
}

/* overlay */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
    z-index: 0;
}

/* header */
header {
    position: relative;
    z-index: 2;
    background: linear-gradient(90deg, #00c8ff, #c9c9c9);
    padding: 15px 30px;
    color: white;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.menu {
    display: flex;
    gap: 15px;
    align-items: center;
}

/* keranjang */
.cart {
    position: relative;
    background: rgba(40,167,69,0.8);
    padding: 6px 12px;
    border-radius: 8px;
    transition: 0.3s;
}

.cart span {
    position: absolute;
    top: -8px;
    right: -8px;
    background: red;
    font-size: 11px;
    padding: 3px 6px;
    border-radius: 50%;
}

.cart:hover {
    transform: scale(1.1) rotate(-2deg);
    box-shadow: 0 0 20px rgba(40,255,120,0.8);
}

/* container */
.container {
    position: relative;
    z-index: 2;
    padding: 30px;
    display: flex;
    justify-content: center;
}

/* card */
.card {
    width: 420px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px;
    color: white;

    opacity: 0.75;
    transform: scale(0.95);
    transition: 0.3s;
    animation: muncul 0.6s ease;
}

.card:hover {
    opacity: 1;
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(255,255,255,0.5);
}

/* animasi */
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

/* input */
input, textarea, select {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* focus */
input:focus, textarea:focus, select:focus {
    box-shadow: 0 0 10px rgba(255,255,255,0.6);
}

/* total */
.total {
    margin-top: 15px;
    color: #00ff99;
    font-weight: bold;
    font-size: 18px;
}

/* button */
.btn {
    display: block;
    text-align: center;
    padding: 10px;
    margin-top: 10px;
    background: rgba(255,255,255,0.3);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: rgba(255,255,255,0.6);
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(255,255,255,0.4);
}
</style>

</head>

<body style="<?php echo $bg ? "background: url('$bg') no-repeat center center/cover;" : "background: linear-gradient(90deg, #1e3c72, #2a5298);"; ?>">

<header>
    <div class="navbar">
        <div>💳 Checkout</div>

        <div class="menu">
            <span>👤 <?php echo $user; ?></span>

            <a href="keranjang.php" class="cart">
                🛒
                <span><?php echo $jumlah; ?></span>
            </a>
        </div>
    </div>
</header>

<div class="container">

<div class="card">

<h2>🧾 Data Pembeli</h2>

<form method="POST">

<label>Nama Lengkap</label>
<input type="text" name="nama" required>

<label>Alamat Lengkap</label>
<textarea name="alamat" required></textarea>

<label>No HP</label>
<input type="text" name="telepon" required>

<label>Metode Pembayaran</label>
<select name="metode" required>
    <option value="">-- Pilih --</option>
    <option>Transfer Bank</option>
    <option>COD (Bayar di Tempat)</option>
    <option>E-Wallet</option>
</select>

<label>Catatan (Opsional)</label>
<textarea name="catatan" placeholder="Contoh: kirim cepat ya"></textarea>

<div class="total">
Total: Rp <?php echo number_format($total); ?>
</div>

<button class="btn" name="submit">💰 Bayar Sekarang</button>

<a class="btn" href="keranjang.php">Kembali</a>

</form>

</div>

</div>

</body>
</html>