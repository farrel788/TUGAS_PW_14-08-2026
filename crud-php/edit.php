<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 'admin') {
    $_SESSION['pesan'] = "Hanya admin yang dapat mengubah data!";
    header("Location: index.php");
    exit;
}

include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_array($data);
if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    mysqli_query($conn, "UPDATE siswa SET
nis='$nis',
nama='$nama',
kelas='$kelas'
WHERE id='$id'");
    $_SESSION['pesan'] = "Data berhasil diubah!";
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="container">
        <h2>Edit Data</h2>
        <form method="POST">
            <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" value="<?= $row['nis']; ?>">
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $row['nama']; ?>">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" value="<?= $row['kelas']; ?>">
            </div>
            <button name="update">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Update
            </button>
        </form>
    </div>
</body>

</html>