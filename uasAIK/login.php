<?php
require_once 'includes/auth.php';
require_once 'includes/function.php'; // Diperbaiki: function.php -> functions.php

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$logout_success = false;

if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $logout_success = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (login($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

require_once 'includes/header.php';
?>

<div class="screen welcome-screen active">
    <h2>Login</h2>
    <p>Silakan masukkan username dan password Anda</p>
    
    <?php if ($logout_success): ?>
        <div class="alert alert-success">Anda telah berhasil logout</div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
    
    <p style="margin-top: 20px;">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>