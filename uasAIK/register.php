<?php
require_once 'includes/auth.php';
require_once 'includes/function.php'; // Diperbaiki

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } else {
        if (register($username, $email, $password)) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Pendaftaran gagal. Username mungkin sudah digunakan.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="screen welcome-screen active">
    <h2>Daftar Akun Baru</h2>
    <p>Silakan isi formulir pendaftaran</p>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Masukkan password lagi" required>
        </div>
        
        <button type="submit" class="btn">Daftar</button>
    </form>
    
    <p style="margin-top: 20px;">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>