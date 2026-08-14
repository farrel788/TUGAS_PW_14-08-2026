<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 'admin') {
    $_SESSION['pesan'] = "Hanya admin yang dapat menghapus data!";
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");

$_SESSION['pesan'] = "Data berhasil dihapus!";
header("Location:index.php");
