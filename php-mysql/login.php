<?php
session_start();
require "koneksi.php";
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <img src="images/gambar.png" alt="Logo SMK">
        </div>

    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #28a745;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            width: 400px;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h3 class="text-center mb-3">Welcome Back!</h3>
        <?php if (isset($error)): ?>
            <p style="color: red; font-style:italic">username / password salah </p>
            <?php endif; ?>
        <form action="sistem_login.php" method="post">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success w-100" type="submit" >Login</button>
        </form>
    </div>
</body>
</html>