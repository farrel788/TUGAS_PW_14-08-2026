<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Logout</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="logout-screen">
        <h2>Anda telah logout</h2>
        <p>Terima kasih, sampai jumpa lagi!</p>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "login.php";
        }, 1200);
    </script>
</body>

</html>