<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 'admin') {
    $_SESSION['pesan'] = "Hanya admin yang dapat menambahkan data!";
    header("Location: index.php");
    exit;
}

include "koneksi.php";
if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    mysqli_query($conn, "INSERT INTO siswa VALUES('','$nis','$nama','$kelas')");
    $_SESSION['pesan'] = "Data berhasil ditambahkan!";
    header("Location:index.php");
    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Tambah Data</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>
<div class="container">

        <h2>Tambah Data</h2>

        <form method="POST">

            <div class="form-group">

                <label>NIS</label>

                <input type="text" name="nis">
            </div>

            <div class="form-group">

                <label>Nama</label>

                <input type="text" name="nama">
            </div>

            <div class="form-group">

                <label>Kelas</label>

                <input type="text" name="kelas">
            </div>

            <button name="simpan">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Simpan
            </button>
        </form>
    </div>
</body>

</html>