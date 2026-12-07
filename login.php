<?php
session_start();

//jika salah login
if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}

//ambil pesan error (hanya sekali)
$error = $_SESSION["login_error"] ?? '';
unset($_SESSION['login_error']);

$status = $_GET['status'] ??'';
?>
<!doctype html>
<html lang='id'>
    <head>
    <meta charset="UTF-8">
    <title>Page Login</title>
    </head>
    <body>
        <h2>Page Login</h2>
        <form action="proses_login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" id="username"><br><br>

            <label for="password">Password</label>
            <input type="password" name="password" id="password"><br><br>

            <button type="submit">Kirim</button>
        </form>
    </body>
</html>
