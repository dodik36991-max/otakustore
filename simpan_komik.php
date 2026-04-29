<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $harga = $_POST['harga'];
    $genre = $_POST['genre'];
    $deskripsi = $_POST['deskripsi'];

    $query = mysqli_query($conn, "INSERT INTO komik (judul, harga, genre, deskripsi) 
                                 VALUES ('$judul','$harga','$genre','$deskripsi')");

    if ($query) {
        echo "Data berhasil disimpan!";
        echo "<br><a href='index.php'>Kembali</a>";
    } else {
        echo "Gagal menyimpan!";
    }
}
?>