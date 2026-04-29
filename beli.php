<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM komik WHERE id='$id'");
$d = mysqli_fetch_array($data);

$_SESSION['keranjang'][] = $d;

header("location:keranjang.php");
?>