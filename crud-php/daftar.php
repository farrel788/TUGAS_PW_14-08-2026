<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$error = "";

if (isset($_POST['daftar'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username == "" || $password == "" || $konfirmasi == "") {
        $error = "Semua kolom harus diisi!";
    } elseif (strlen($password) < 5) {
        $error = "Password minimal 5 karakter!";
    } elseif ($password != $konfirmasi) {
        $error = "Password dan konfirmasi tidak sama!";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah dipakai, gunakan username lain!";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            mysqli_query($conn, "INSERT INTO admin (username, password, level) VALUES ('$username', '$hash', 'user')");
            $_SESSION['pesan'] = "Akun berhasil dibuat, silakan login!";
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="login-box<?= $error != "" ? ' shake' : ''; ?>">
        <h2>Daftar Akun</h2>
        <?php if ($error != "") { ?>
            <p class="pesan"><?= $error; ?></p>
        <?php } ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username">
            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 5 karakter">
            <label>Konfirmasi Password</label>
            <input type="password" name="konfirmasi" placeholder="Ulangi password">
            <button class="btn-login" name="daftar">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <line x1="19" y1="8" x2="19" y2="14"></line>
                    <line x1="22" y1="11" x2="16" y2="11"></line>
                </svg>
                Daftar
            </button>
        </form>
        <p class="link-daftar">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>

</html>