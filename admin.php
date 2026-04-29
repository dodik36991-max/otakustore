<?php
session_start();
include 'koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// SIMPAN DATA
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $harga = $_POST['harga'];
    $genre = $_POST['genre'];
    $deskripsi = $_POST['deskripsi'];

    $namaFile = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($namaFile != '') {
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if ($ext == 'jpg' || $ext == 'jpeg') {
            move_uploaded_file($tmp, "gambar/" . $namaFile);
        } else {
            echo "HARUS FILE JPG!";
            exit;
        }
    } else {
        $namaFile = "default.jpg";
    }

    mysqli_query($conn, "INSERT INTO komik VALUES(NULL,'$judul','$harga','$genre','$deskripsi','$namaFile')");
    header("Location: admin.php");
}

// UPDATE DATA
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $harga = $_POST['harga'];
    $genre = $_POST['genre'];
    $deskripsi = $_POST['deskripsi'];

    $namaFile = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($namaFile != '') {
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if ($ext == 'jpg' || $ext == 'jpeg') {
            move_uploaded_file($tmp, "gambar/" . $namaFile);

            mysqli_query($conn, "UPDATE komik SET 
                judul='$judul',
                harga='$harga',
                genre='$genre',
                deskripsi='$deskripsi',
                gambar='$namaFile'
                WHERE id='$id'
            ");
        } else {
            echo "HARUS FILE JPG!";
            exit;
        }
    } else {
        mysqli_query($conn, "UPDATE komik SET 
            judul='$judul',
            harga='$harga',
            genre='$genre',
            deskripsi='$deskripsi'
            WHERE id='$id'
        ");
    }

    header("Location: admin.php");
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM komik WHERE id='$id'");
    header("Location: admin.php");
}

// AMBIL DATA EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM komik WHERE id='$id'"));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Komik</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(90deg,#1e3c72,#2a5298);
    color: white;
    margin: 0;
}

.container { padding: 30px; }

.form-box {
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 5px 0 15px;
    border-radius: 5px;
    border: none;
}

.btn {
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.simpan { background: #28a745; color: white; }
.update { background: orange; color: black; }

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
}

th, td {
    padding: 10px;
}

img {
    border-radius: 5px;
}
</style>

</head>
<body>

<div class="container">

<h2>⚙️ Admin Komik</h2>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    Judul:
    <input type="text" name="judul" required value="<?= $edit['judul'] ?? '' ?>">

    Harga:
    <input type="number" name="harga" required value="<?= $edit['harga'] ?? '' ?>">

    Genre:
    <input type="text" name="genre" required value="<?= $edit['genre'] ?? '' ?>">

    Deskripsi:
    <textarea name="deskripsi"><?= $edit['deskripsi'] ?? '' ?></textarea>

    Gambar (JPG saja):
    <input type="file" name="gambar">

    <br>
    <img src="gambar/<?= $edit['gambar'] ?? 'default.jpg' ?>" width="100">

    <br><br>

    <?php if ($edit) { ?>
        <button name="update" class="btn update">Update</button>
    <?php } else { ?>
        <button name="simpan" class="btn simpan">Simpan</button>
    <?php } ?>

</form>

</div>

<table>
<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Judul</th>
    <th>Harga</th>
    <th>Genre</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM komik");

while ($d = mysqli_fetch_array($data)) {
?>

<tr>
    <td><?= $no++ ?></td>
    <td><img src="gambar/<?= $d['gambar'] ?>" width="60"></td>
    <td><?= $d['judul'] ?></td>
    <td>Rp <?= number_format($d['harga']) ?></td>
    <td><?= $d['genre'] ?></td>
    <td>
        <a href="?edit=<?= $d['id'] ?>">Edit</a>
        <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a href="index.php" style="color:white;">⬅ Kembali</a>

</div>

</body>
</html>