<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$error = "";
$pesan = isset($_SESSION['pesan']) ? $_SESSION['pesan'] : "";
unset($_SESSION['pesan']);

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $row = mysqli_fetch_array($query);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['level'] = $row['level'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>

<body>
<?php if ($pesan != "") { ?>
        <div class="toast" id="toast"><?= $pesan; ?><span class="toast-bar"></span></div>
    <?php } ?>
    <div class="login-box<?= $error != "" ? ' shake' : ''; ?>">
        <h2>Login Admin</h2>
        <?php if ($error != "") { ?>
            <p class="pesan"><?= $error; ?></p>
        <?php } ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password">
            <button class="btn-login" name="login">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
                Login
            </button>
        </form>
        <p class="link-daftar">Belum punya akun? <a href="daftar.php">Daftar</a></p>
    </div>
</body>

</html>