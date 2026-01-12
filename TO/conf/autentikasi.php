<?php
session_start();
require_once('config.php'); // Gunakan require_once untuk memastikan file terload

// Tangani data dari form login
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];

// Validasi input
if (empty($username) || empty($password)) {
    header('Location:../index.php?error=empty_fields');
    exit;
}

// Gunakan prepared statement untuk keamanan
$stmt = $koneksi->prepare("SELECT * FROM tb_users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    
    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Set session dengan struktur yang konsisten
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_role'] = $user['role']; // Simpan role di session khusus
        
        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            header('Location:../main.php?module=dashboard');
        } else {
            header('Location:../main.php?module=dashboard');
        }
        exit;
    } else {
        header('Location:../index.php?error=wrong_password');
        exit;
    }
} else {
    header('Location:../index.php?error=user_not_found');
    exit;
}

$stmt->close();
?>