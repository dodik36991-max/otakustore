<?php 
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $_SESSION['role'] ?? 'pembeli';

// SESSION FAVORIT
if (!isset($_SESSION['favorit'])) {
    $_SESSION['favorit'] = [];
}

// TAMBAH / HAPUS FAVORIT
if (isset($_GET['fav'])) {
    $id = (int) $_GET['fav'];

    if (!in_array($id, $_SESSION['favorit'])) {
        $_SESSION['favorit'][] = $id;
    } else {
        $_SESSION['favorit'] = array_diff($_SESSION['favorit'], [$id]);
    }

    header("Location: index.php");
    exit;
}

// SEARCH
$cari = isset($_GET['cari']) ? $_GET['cari'] : "";

// background
$bg = file_exists("gambar/bg_index.jpg") ? "gambar/bg_index.jpg" : "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Toko Comic</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    position: relative;
    overflow-y: auto; /* 🔥 biar bisa scroll */
}

/* OVERLAY */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
    z-index: 0;
}

/* HEADER */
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

.logo {
    font-size: 22px;
    font-weight: bold;
}

.menu {
    display: flex;
    align-items: center;
    gap: 15px;
}

.menu a, .user {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.menu a {
    padding: 6px 10px;
    border-radius: 5px;
}

.menu a:hover {
    background: rgba(255,255,255,0.2);
}

.cart { background: #28a745; }
.admin { background: rgb(89, 255, 230); color: black; }
.logout { background: #dc3545; }

/* CONTAINER */
.container {
    position: relative;
    z-index: 2;
    padding: 20px;
}

/* 🔥 TOMBOL TAMBAH KOMIK (KIRI ATAS) */
.tambah-komik {
    margin-bottom: 15px;
}

.tambah-komik a {
    display: inline-block;
    padding: 10px 15px;
    background: #7affe2;
    color: black;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.tambah-komik a:hover {
    background: #65fcff;
}

/* 🔍 SEARCH BOX */
.search-box {
    display: flex;
    justify-content: center;
    margin-bottom: 25px;
    animation: muncul 0.6s ease;
}

.search-box form {
    display: flex;
    width: 420px;
    background: rgba(255,255,255,0.15);
    border-radius: 30px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    transition: 0.3s;
}

.search-box form:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(255,255,255,0.5);
}

.search-box input {
    flex: 1;
    padding: 10px;
    border: none;
    outline: none;
    background: transparent;
    color: white;
}

.search-box input::placeholder {
    color: #ddd;
}

.search-box button {
    padding: 10px 15px;
    border: none;
    background: rgba(255,255,255,0.3);
    color: white;
    cursor: pointer;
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
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}

@keyframes muncul {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 0.75; transform: translateY(0); }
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

.genre { font-size: 13px; }

.deskripsi {
    font-size: 12px;
    height: 40px;
    overflow: hidden;
}

.harga {
    color: #00ff99;
    font-weight: bold;
}

.btn {
    display: block;
    text-align: center;
    padding: 10px;
    margin-top: 8px;
    background: rgba(255,255,255,0.3);
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

.btn:hover {
    background: rgba(255,255,255,0.6);
}

.fav-btn { background: rgba(255, 0, 0, 0.3); }
.fav-btn.aktif { background: red; }
</style>

</head>

<!-- 🔥 FIX BACKGROUND -->
<body style="<?php echo $bg ? "background: url('$bg') no-repeat center center fixed; background-size: cover;" : "background: linear-gradient(90deg, #1e3c72, #2a5298);"; ?>">

<header>
    <div class="navbar">
        <div class="logo">📚 Toko Comic</div>

        <div class="menu">
            <span class="user">👤 <?php echo $user; ?></span>

            <a href="keranjang.php" class="cart">🛒 Keranjang</a>
            <a href="favorit.php">❤️ Favorit</a>

            <?php if ($role == 'admin') { ?>
                <a href="admin.php" class="admin">⚙️ Admin</a>
            <?php } ?>

            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</header>

<div class="container">

<?php if ($role == 'admin') { ?>
<div class="tambah-komik">
    <a href="admin.php">➕ Tambah Comic</a>
</div>
<?php } ?>

<div class="search-box">
    <form method="GET">
        <input type="text" name="cari" placeholder="Cari comic..." value="<?php echo $cari; ?>">
        <button type="submit">🔍</button>
    </form>
</div>

<div class="produk">
<?php
$data = $cari != "" 
    ? mysqli_query($conn, "SELECT * FROM komik WHERE judul LIKE '%$cari%' OR genre LIKE '%$cari%'")
    : mysqli_query($conn, "SELECT * FROM komik");

while ($d = mysqli_fetch_array($data)) {
    $isFav = in_array($d['id'], $_SESSION['favorit']);
?>

<div class="card">

    <div class="gambar">
        <img src="gambar/<?php echo $d['gambar']; ?>">
    </div>

    <h4><?php echo $d['judul']; ?></h4>
    <p class="genre"><?php echo $d['genre']; ?></p>

    <p class="deskripsi">
        <?php echo $d['deskripsi'] ?? 'Deskripsi belum tersedia'; ?>
    </p>

    <p class="harga">Rp <?php echo number_format($d['harga']); ?></p>

    <a class="btn" href="beli.php?id=<?php echo $d['id']; ?>">🛒 Beli</a>

    <a class="btn fav-btn <?php echo $isFav ? 'aktif' : ''; ?>" 
       href="?fav=<?php echo $d['id']; ?>">
       <?php echo $isFav ? '❤️ Sudah Favorit' : '🤍 Tambah Favorit'; ?>
    </a>

    <?php if ($role == 'admin') { ?>
        <a class="btn" href="admin.php?edit=<?php echo $d['id']; ?>" style="background:orange;">✏️ Edit</a>
        <a class="btn" href="admin.php?hapus=<?php echo $d['id']; ?>" 
           onclick="return confirm('Yakin mau hapus?')" 
           style="background:red;">🗑️ Hapus</a>
    <?php } ?>

</div>

<?php } ?>
</div>

</div>

</body>
</html>